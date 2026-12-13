<?php
namespace TrxWcext\Core\Api\Woocommerce\Modules\WooTemplate;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Prebuilt template library.
 *
 * Both the picker list and the import data are supplied by external handlers — third-party
 * plugins and other modules of this plugin — through dedicated filters; nothing is read from
 * a bundled `templates/` folder.
 *
 * {@see self::get_for_type()} collects the available templates for the "Add New" popup picker
 * via the `trx_wcext_filter/woo_templates_list` filter;
 * {@see self::import_into_post()} resolves a chosen template's Elementor data via the
 * `trx_wcext_filter/woo_template_content` filter and imports it into a freshly created
 * woo-template post, sideloading its media into the media library and rewriting every media
 * URL/ID so the new post never points back at the export's origin site.
 *
 * @since 1.0
 */
class TemplateLibrary {

	/**
	 * Attachment meta key storing the original export URL a media file was imported from.
	 * Used to de-duplicate imports across templates and across separate imports: the same
	 * source URL is imported once and reused, while identical file names living under
	 * different URLs stay distinct.
	 */
	const META_SOURCE_URL = '_trx_wcext_wt_source_url';

	/**
	 * File extensions treated as media when scanning the Elementor data for references.
	 */
	const MEDIA_EXTENSIONS = array(
		'jpg', 'jpeg', 'jpe', 'png', 'gif', 'bmp', 'tiff', 'tif', 'ico', 'webp', 'avif', 'svg',
		'mp4', 'm4v', 'webm', 'ogv', 'mp3', 'wav', 'm4a', 'ogg', 'pdf',
	);

	/**
	 * List the prebuilt templates available for a Type.
	 *
	 * The list is built entirely by the `trx_wcext_filter/woo_templates_list` filter: this
	 * method starts from an empty array and lets third-party plugins (and other modules of
	 * this plugin) contribute the templates available for the requested type. Nothing is read
	 * from the bundled `<plugin>/templates/<slug>/` folder.
	 *
	 * @param string $type_slug Type slug.
	 * @return array<int, array{id:string,name:string,preview_url:string}>
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function get_for_type( $type_slug ) {
		$type_slug = sanitize_key( $type_slug );

		/**
		 * Filter the prebuilt template list for a type.
		 *
		 * Lets third-party plugins (and other modules of this plugin) add their own templates
		 * to the "Add New" popup picker. Each entry must be an array with `id`, `name` and
		 * `preview_url` keys; the `id` is later passed back to {@see self::import_into_post()}
		 * and resolved via the `trx_wcext_filter/woo_template_content` filter.
		 *
		 * @param array  $result    List of template descriptors (empty by default).
		 * @param string $type_slug Requested type slug.
		 */
		$result = apply_filters( 'trx_wcext_filter/woo_templates_list', array(), $type_slug );

		return is_array( $result ) ? $result : array();
	}

	/**
	 * Import a prebuilt template's Elementor data into a post.
	 *
	 * The template content is resolved through the `trx_wcext_filter/woo_template_content`
	 * filter (third-party plugins and other modules return the JSON of their own template by
	 * id); when no handler provides content the import is aborted. Every media reference inside
	 * the content is then imported into the media library (see {@see self::import_media()}) and
	 * its URL/ID rewritten, after which element IDs are regenerated and the layout is
	 * persisted as Elementor builder data on the post.
	 *
	 * @param int    $post_id     Target post ID.
	 * @param string $type_slug   Type slug.
	 * @param string $template_id Template id.
	 * @param string $import_mode Optional V4 Global Classes / Variables mode chosen in the popup
	 *                            (`match_site` | `keep_create` | `keep_flatten`); '' = default.
	 * @param bool|null $import_page_settings Whether to apply the template's page settings. The
	 *                            popup exposes this as a dedicated checkbox; null (the default for
	 *                            programmatic callers) falls back to the legacy behaviour of
	 *                            importing them whenever the styles are not matched to the site.
	 * @return bool  True on success.
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function import_into_post( $post_id, $type_slug, $template_id, $import_mode = '', $import_page_settings = null ) {
		$post_id     = (int) $post_id;
		$type_slug   = sanitize_key( $type_slug );
		$template_id = sanitize_file_name( (string) $template_id );

		if ( $post_id <= 0 || '' === $type_slug || '' === $template_id ) {
			return false;
		}

		/**
		 * Filter the raw template content.
		 *
		 * Third-party plugins (and other modules of this plugin) provide the JSON of their own
		 * template by id. The value may be a JSON string or an already-decoded array in the
		 * standard Elementor export shape (`array( 'content' => array( ... ) )`); returning null
		 * (the default) means no template matched the id and the import is aborted.
		 *
		 * @param null   $content     Default null — no template.
		 * @param string $template_id Requested template id.
		 * @param string $type_slug   Requested type slug.
		 */
		$external = apply_filters( 'trx_wcext_filter/woo_template_content', null, $template_id, $type_slug );

		if ( null === $external ) {
			return false;
		}

		$data = is_array( $external ) ? $external : json_decode( (string) $external, true );

		// No bundled media folder — referenced files are sourced from their original URLs.
		$images_dir = '';

		if ( ! is_array( $data ) || empty( $data['content'] ) || ! is_array( $data['content'] ) ) {
			return false;
		}

		if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\\Elementor\\Plugin' ) ) {
			return false;
		}

		// Sideload every referenced media file and rewrite its URL/ID in place. A per-import
		// cache keeps each unique source file from being imported more than once.
		$cache   = array();
		$content = self::process_media( $data['content'], $images_dir, $post_id, $cache );

		$page_settings = ! empty( $data['page_settings'] ) && is_array( $data['page_settings'] )
			? self::replace_template_slug_in_page_settings( self::process_media( $data['page_settings'], $images_dir, $post_id, $cache ) )
			: array();

		// Media can also live inside the V4 Global Classes / Variables (e.g. a class with a
		// background image), so rewrite those sub-trees before Elementor's pipeline persists
		// them to the kit.
		if ( ! empty( $data['global_classes'] ) && is_array( $data['global_classes'] ) ) {
			$data['global_classes'] = self::process_media( $data['global_classes'], $images_dir, $post_id, $cache );
		}
		if ( ! empty( $data['global_variables'] ) && is_array( $data['global_variables'] ) ) {
			$data['global_variables'] = self::process_media( $data['global_variables'], $images_dir, $post_id, $cache );
		}

		// Atomic (V4) templates ship their own Global Classes / Global Variables in the
		// export's `global_classes` / `global_variables` keys. Import them through Elementor's
		// own pipeline — the server-side equivalent of the editor's "keep site / add from
		// template" dialog: classes & variables missing on this site are added to the active
		// kit (matched by label, so existing ones are kept), and the content's references are
		// remapped to the resolved IDs.
		$content = self::import_global_styles( $content, $data, $type_slug, $template_id, $import_mode );

		// Regenerate element IDs so a re-import (or two posts from the same template)
		// never share IDs.
		$db = isset( \Elementor\Plugin::$instance->db ) ? \Elementor\Plugin::$instance->db : null;
		if ( $db && method_exists( $db, 'iterate_data' ) ) {
			$content = $db->iterate_data( $content, function ( $element ) {
				if ( class_exists( '\\Elementor\\Utils' ) && method_exists( '\\Elementor\\Utils', 'generate_random_string' ) ) {
					$element['id'] = \Elementor\Utils::generate_random_string();
				}
				return $element;
			} );
		}

		// Elementor stores its data as slashed JSON.
		update_metadata( 'post', $post_id, '_elementor_data', wp_slash( wp_json_encode( $content ) ) );
		update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $post_id, '_elementor_template_type', 'wp-page' );
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			update_post_meta( $post_id, '_elementor_version', ELEMENTOR_VERSION );
		}
		// Decide whether the template's page settings should be applied. The popup exposes this
		// as a dedicated checkbox; when no explicit choice is passed (programmatic callers), fall
		// back to the legacy behaviour of importing them unless the styles match the site.
		if ( null === $import_page_settings ) {
			$import_page_settings = ( 'match_site' !== $import_mode );
		}

		/**
		 * Filter whether the template's page settings are imported onto the new post.
		 *
		 * @param bool   $import_page_settings Whether to apply the template's page settings.
		 * @param string $type_slug            Type slug (folder).
		 * @param string $template_id          Template id.
		 */
		$import_page_settings = (bool) apply_filters( 'trx_wcext_filter/woo_template_import_page_settings', $import_page_settings, $type_slug, $template_id );

		if ( $import_page_settings && ! empty( $page_settings ) ) {
			update_post_meta( $post_id, '_elementor_page_settings', $page_settings );
			do_action( 'trx_wcext_action/woo_template_import_page_settings', $post_id, $page_settings );
		}

		// Regenerate the per-post Elementor CSS file when the API is available.
		if ( class_exists( '\\Elementor\\Core\\Files\\CSS\\Post' ) ) {
			try {
				$css = \Elementor\Core\Files\CSS\Post::create( $post_id );
				$css->update();
			} catch ( \Throwable $e ) {
				// Non-fatal — Elementor will rebuild the CSS on first view.
			}
		}

		return true;
	}

	/**
	 * Import the Atomic (V4) Global Classes / Global Variables shipped with a template.
	 *
	 * Newer Elementor (V4 "Atomic" editor) stores CSS classes and CSS variables used by a
	 * layout in the export's top-level `global_classes` / `global_variables`. In the editor,
	 * importing such a template opens a dialog asking whether to keep the site's existing
	 * design tokens or add/replace them from the template. There is no UI here, so we run
	 * Elementor's own server-side import pipeline (the `elementor/template_library/import/
	 * process_content` filter — implemented by Elementor's Global Classes and Variables
	 * modules) which:
	 *  - merges the incoming classes/variables into the active kit (in the default
	 *    "match_site" mode, items whose label already exists are kept as-is and only the
	 *    genuinely new ones are added — non-destructive), and
	 *  - rewrites the IDs referenced inside the content to the resolved ones.
	 *
	 * When those modules are inactive (e.g. a V3-only template or an older Elementor) the
	 * filter has no listeners and the content is returned unchanged.
	 *
	 * @param array  $content     Elementor content tree.
	 * @param array  $data        Full decoded export (carries `global_classes` / `global_variables`).
	 * @param string $type_slug   Type slug (for the mode filter context).
	 * @param string $template_id Template id (for the mode filter context).
	 * @param string $import_mode Mode chosen in the popup; '' falls back to `match_site`.
	 * @return array  The content with design-token references remapped.
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function import_global_styles( $content, $data, $type_slug, $template_id, $import_mode = '' ) {
		if ( empty( $data['global_classes'] ) && empty( $data['global_variables'] ) ) {
			return $content;
		}
		if ( ! has_filter( 'elementor/template_library/import/process_content' ) ) {
			return $content;
		}

		// Validate the popup's choice against Elementor's known modes; default to match_site.
		$allowed     = array( 'match_site', 'keep_create', 'keep_flatten' );
		$import_mode = in_array( $import_mode, $allowed, true ) ? $import_mode : 'match_site';

		/**
		 * Filter the import mode used for a template's Global Classes / Variables.
		 *
		 * One of Elementor's import modes: `match_site` (keep existing, add the rest),
		 * `keep_create` (add everything as new) or `keep_flatten` (inline the values into the
		 * elements instead of registering globals). The incoming value is the popup choice
		 * (or `match_site` when none was made), so programmatic callers can still override it.
		 *
		 * @param string $import_mode Import mode.
		 * @param string $type_slug   Template type slug.
		 * @param string $template_id Template id.
		 */
		$import_mode = apply_filters( 'trx_wcext_filter/woo_template_import_mode', $import_mode, $type_slug, $template_id );

		$result = apply_filters(
			'elementor/template_library/import/process_content',
			array( 'content' => $content ),
			$import_mode,
			$data,
			null
		);

		if ( ! is_array( $result ) || empty( $result['content'] ) || ! is_array( $result['content'] ) ) {
			return $content;
		}

		// New global classes/variables were written to the active kit — drop Elementor's CSS
		// cache so the kit stylesheet is rebuilt with them on the next view.
		if ( ( ! empty( $result['updated_global_classes'] ) || ! empty( $result['updated_global_variables'] ) )
			&& isset( \Elementor\Plugin::$instance->files_manager )
			&& method_exists( \Elementor\Plugin::$instance->files_manager, 'clear_cache' ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}

		return $result['content'];
	}

	/**
	 * Walk an Elementor data tree and rewrite every media reference.
	 *
	 * Handles both data formats:
	 * - **V3 (classic)** — a flat node `{ url:'<string>', id:<int> }` (image controls, gallery
	 *   items, SVG icon `value`, etc.).
	 * - **V4 (Atomic)** — an `image-src` prop `{ "$$type":"image-src", value:{ id:{...,value:N},
	 *   url:{ "$$type":"url", value:'<string>' } } }`, where the URL and attachment id live in
	 *   separate nested wrapper nodes.
	 *
	 * In either case the referenced file is imported via {@see self::import_media()} and the
	 * node's URL (and attachment id, when present) repointed at the new attachment; files that
	 * cannot be sourced fall back to the Elementor placeholder image. URLs already pointing at
	 * this site are left untouched, which also makes the rewrite idempotent.
	 *
	 * @param mixed  $node       Data node (array tree or scalar).
	 * @param string $images_dir Absolute path to the layout's bundled media folder ('' if none).
	 * @param int    $post_id    Post the attachments are attached to.
	 * @param array  $cache      Per-import cache, keyed by source URL. Passed by reference.
	 * @return mixed  The node with media references rewritten.
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function process_media( $node, $images_dir, $post_id, &$cache ) {
		if ( ! is_array( $node ) ) {
			return $node;
		}

		$type = isset( $node['$$type'] ) ? $node['$$type'] : '';

		// V4 Atomic image: rewrite the id/url wrapper pair, then stop — its `value` only holds
		// those two and must not be re-scanned (the inner `url` node would look standalone).
		if ( 'image-src' === $type && isset( $node['value'] ) && is_array( $node['value'] ) ) {
			$node['value'] = self::rewrite_atomic_image_src( $node['value'], $images_dir, $post_id, $cache );
			return $node;
		}

		// V3 flat media reference.
		if ( isset( $node['url'] ) && is_string( $node['url'] ) && self::is_media_url( $node['url'] ) && ! self::is_local_url( $node['url'] ) ) {
			$filename = self::url_basename( $node['url'] );
			if ( '' !== $filename ) {
				$media = self::import_media( $filename, $node['url'], $images_dir, $post_id, $cache );
				if ( null !== $media ) {
					$node['url'] = $media['url'];
					if ( array_key_exists( 'id', $node ) ) {
						$node['id'] = $media['id'];
					}
				} else {
					$placeholder = self::placeholder_url();
					if ( '' !== $placeholder ) {
						$node['url'] = $placeholder;
					}
					if ( array_key_exists( 'id', $node ) ) {
						$node['id'] = '';
					}
				}
			}
		}

		// V4 Atomic bare URL prop (e.g. a background image) carrying a media URL on its own.
		if ( 'url' === $type && isset( $node['value'] ) && is_string( $node['value'] ) && self::is_media_url( $node['value'] ) && ! self::is_local_url( $node['value'] ) ) {
			$filename = self::url_basename( $node['value'] );
			if ( '' !== $filename ) {
				$media = self::import_media( $filename, $node['value'], $images_dir, $post_id, $cache );
				if ( null !== $media ) {
					$node['value'] = $media['url'];
				} else {
					$placeholder = self::placeholder_url();
					if ( '' !== $placeholder ) {
						$node['value'] = $placeholder;
					}
				}
			}
		}

		// Recurse into children.
		foreach ( $node as $key => $value ) {
			if ( is_array( $value ) ) {
				$node[ $key ] = self::process_media( $value, $images_dir, $post_id, $cache );
			}
		}

		return $node;
	}

	/**
	 * Rewrite the id/url wrapper pair of a V4 Atomic `image-src` value.
	 *
	 * @param array  $src_value  The `image-src` node's `value` (`{ id:{...}, url:{...} }`).
	 * @param string $images_dir Absolute path to the layout's bundled media folder ('' if none).
	 * @param int    $post_id    Post the attachment is attached to.
	 * @param array  $cache      Per-import cache, keyed by source URL. Passed by reference.
	 * @return array  The rewritten value.
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function rewrite_atomic_image_src( $src_value, $images_dir, $post_id, &$cache ) {
		if ( ! isset( $src_value['url']['value'] ) || ! is_string( $src_value['url']['value'] ) ) {
			return $src_value;
		}

		$original_url = $src_value['url']['value'];
		if ( ! self::is_media_url( $original_url ) || self::is_local_url( $original_url ) ) {
			return $src_value;
		}

		$filename = self::url_basename( $original_url );
		if ( '' === $filename ) {
			return $src_value;
		}

		$media = self::import_media( $filename, $original_url, $images_dir, $post_id, $cache );
		if ( null !== $media ) {
			// An `image-src` prop is valid only when exactly one of `id` / `url` is set:
			// Elementor's Image_Src_Prop_Type::validate_value() enforces `id XOR url`. The export
			// ships BOTH (the url is added by Elementor's export transformer purely for
			// portability), so the now-internal, sideloaded image must keep only the fresh
			// attachment id and drop the url — exactly what Elementor's own
			// Image_Src_Import_Transformer does (`url => null`). Leaving both populated makes
			// Elementor reject the page on save with "Settings validation failed. image: invalid_value".
			$src_value['id'] = array(
				'$$type' => 'image-attachment-id',
				'value'  => $media['id'],
			);
			$src_value['url'] = null;
		} else {
			// Could not source the file — fall back to the placeholder as an external url and drop
			// the id, so the prop stays valid (url set, id empty).
			$placeholder = self::placeholder_url();
			if ( '' !== $placeholder ) {
				$src_value['url']['value'] = $placeholder;
			}
			$src_value['id'] = null;
		}

		return $src_value;
	}

	/**
	 * Whether a URL points at the current site (and therefore needs no import).
	 *
	 * @param string $url URL to test.
	 * @return bool
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function is_local_url( $url ) {
		$host = wp_parse_url( $url, PHP_URL_HOST );
		if ( ! $host ) {
			// Relative/host-less URL — already local.
			return true;
		}
		static $home_host = null;
		if ( null === $home_host ) {
			$home_host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
		}
		return strtolower( $host ) === strtolower( $home_host );
	}

	/**
	 * Source a single media file and import it into the media library.
	 *
	 * Imports are de-duplicated by the **full source URL** (not the file name): a URL already
	 * imported — earlier in this import, or by any previous import (looked up via the
	 * {@see self::META_SOURCE_URL} attachment meta) — is reused, while identical file names
	 * under different URLs stay distinct attachments.
	 *
	 * Resolution order for a not-yet-imported URL (per requirement):
	 * 1. the layout's bundled `images/<filename>` file;
	 * 2. a download from the original export URL;
	 * 3. failure → caller substitutes the Elementor placeholder.
	 *
	 * @param string $filename     Source file name (basename used in the export).
	 * @param string $original_url Original media URL from the export.
	 * @param string $images_dir   Absolute path to the layout's bundled media folder ('' if none).
	 * @param int    $post_id      Post the attachment is attached to.
	 * @param array  $cache        Per-import cache, keyed by source URL. Passed by reference.
	 * @return array{id:int,url:string}|null  Attachment data, or null when the file could not be sourced.
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function import_media( $filename, $original_url, $images_dir, $post_id, &$cache ) {
		// De-dup within this import (and any earlier one in the same request) by full URL.
		if ( array_key_exists( $original_url, $cache ) ) {
			return $cache[ $original_url ] ? $cache[ $original_url ] : null;
		}

		// De-dup across separate imports: reuse an attachment already imported from this URL.
		$existing = self::find_imported_attachment( $original_url );
		if ( null !== $existing ) {
			$cache[ $original_url ] = $existing;
			return $existing;
		}

		$result = null;

		// 1. Local bundled copy.
		if ( '' !== $images_dir ) {
			$local = trailingslashit( $images_dir ) . $filename;
			if ( is_readable( $local ) ) {
				if ( ! function_exists( 'wp_tempnam' ) ) {
					require_once ABSPATH . 'wp-admin/includes/file.php';
				}
				$tmp = wp_tempnam( $filename );
				if ( $tmp && @copy( $local, $tmp ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
					$result = self::sideload_tmp( $tmp, $filename, $post_id );
				} elseif ( $tmp && file_exists( $tmp ) ) {
					wp_delete_file( $tmp );
				}
			}
		}

		// 2. Download from the original URL.
		if ( null === $result && is_string( $original_url ) && preg_match( '#^https?://#i', $original_url ) ) {
			if ( ! function_exists( 'download_url' ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
			}
			$tmp = download_url( $original_url );
			if ( ! is_wp_error( $tmp ) ) {
				$result = self::sideload_tmp( $tmp, $filename, $post_id );
			}
		}

		// Tag the new attachment with its source URL so later imports can reuse it.
		if ( $result && '' !== (string) $original_url ) {
			update_post_meta( $result['id'], self::META_SOURCE_URL, $original_url );
		}

		$cache[ $original_url ] = $result ? $result : false;

		return $result;
	}

	/**
	 * Find an attachment previously imported from a given source URL.
	 *
	 * @param string $original_url Original media URL from the export.
	 * @return array{id:int,url:string}|null  Attachment data, or null when none exists.
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function find_imported_attachment( $original_url ) {
		if ( '' === (string) $original_url ) {
			return null;
		}

		$ids = get_posts( array(
			'post_type'              => 'attachment',
			'post_status'            => 'inherit',
			'posts_per_page'         => 1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'meta_key'               => self::META_SOURCE_URL, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'             => $original_url,          // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		) );

		if ( empty( $ids ) ) {
			return null;
		}

		$id  = (int) $ids[0];
		$url = wp_get_attachment_url( $id );
		if ( ! $url ) {
			return null;
		}

		return array(
			'id'  => $id,
			'url' => $url,
		);
	}

	/**
	 * Move a temp file into the media library as an attachment.
	 *
	 * Always consumes the temp file (it is moved on success, removed on failure). SVG is
	 * allowed through an explicit mimes whitelist plus a scoped filetype filter, since the
	 * bundled/imported files are trusted admin input.
	 *
	 * @param string $tmp_file Absolute path to the temp file.
	 * @param string $filename Desired attachment file name.
	 * @param int    $post_id  Post the attachment is attached to.
	 * @return array{id:int,url:string}|null  Attachment data, or null on failure.
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function sideload_tmp( $tmp_file, $filename, $post_id ) {
		if ( ! $tmp_file || ! file_exists( $tmp_file ) ) {
			return null;
		}

		if ( ! function_exists( 'wp_handle_sideload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}
		if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
		}
		if ( ! function_exists( 'media_handle_sideload' ) ) {
			require_once ABSPATH . 'wp-admin/includes/media.php';
		}

		$filename = sanitize_file_name( $filename );

		// Force SVG through WP's filetype sniffing (trusted admin import).
		$svg_filter = function ( $data, $file, $check_filename ) use ( $filename ) {
			$name = $check_filename ? $check_filename : $filename;
			if ( preg_match( '/\.svg$/i', (string) $name ) ) {
				$data['ext']             = 'svg';
				$data['type']            = 'image/svg+xml';
				$data['proper_filename'] = $name;
			}
			return $data;
		};
		add_filter( 'wp_check_filetype_and_ext', $svg_filter, 10, 3 );

		$overrides  = array(
			'test_form' => false,
			'test_size' => false,
			'mimes'     => self::allowed_mimes(),
		);
		$file_array = array(
			'name'     => $filename,
			'tmp_name' => $tmp_file,
		);
		$sideloaded = wp_handle_sideload( $file_array, $overrides );

		remove_filter( 'wp_check_filetype_and_ext', $svg_filter, 10 );

		if ( empty( $sideloaded ) || ! empty( $sideloaded['error'] ) || empty( $sideloaded['file'] ) ) {
			if ( file_exists( $tmp_file ) ) {
				wp_delete_file( $tmp_file );
			}
			return null;
		}

		$attachment = array(
			'post_mime_type' => $sideloaded['type'],
			'post_title'     => preg_replace( '/\.[^.]+$/', '', basename( $filename ) ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		);

		$attach_id = wp_insert_attachment( $attachment, $sideloaded['file'], $post_id, true );
		if ( is_wp_error( $attach_id ) || ! $attach_id ) {
			return null;
		}

		$meta = wp_generate_attachment_metadata( $attach_id, $sideloaded['file'] );
		if ( ! is_wp_error( $meta ) && ! empty( $meta ) ) {
			wp_update_attachment_metadata( $attach_id, $meta );
		}

		$url = wp_get_attachment_url( $attach_id );
		if ( ! $url ) {
			return null;
		}

		return array(
			'id'  => (int) $attach_id,
			'url' => $url,
		);
	}

	/**
	 * Whether a URL points at a media file (by extension).
	 *
	 * @param string $url URL to test.
	 * @return bool
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function is_media_url( $url ) {
		$path = wp_parse_url( $url, PHP_URL_PATH );
		if ( ! is_string( $path ) || '' === $path ) {
			return false;
		}
		$ext = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
		return '' !== $ext && in_array( $ext, self::MEDIA_EXTENSIONS, true );
	}

	/**
	 * Extract the (sanitized) file name from a media URL.
	 *
	 * @param string $url Media URL.
	 * @return string
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function url_basename( $url ) {
		$path = wp_parse_url( $url, PHP_URL_PATH );
		if ( ! is_string( $path ) || '' === $path ) {
			return '';
		}
		return sanitize_file_name( rawurldecode( basename( $path ) ) );
	}

	/**
	 * The Elementor placeholder image URL (cached per request), or '' when unavailable.
	 *
	 * @return string
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function placeholder_url() {
		static $url = null;
		if ( null === $url ) {
			$url = '';
			if ( class_exists( '\\Elementor\\Utils' ) && method_exists( '\\Elementor\\Utils', 'get_placeholder_image_src' ) ) {
				$url = (string) \Elementor\Utils::get_placeholder_image_src();
			}
		}
		return $url;
	}

	/**
	 * Allowed mime types for media sideloaded during a template import.
	 *
	 * @return array<string, string>
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	private static function allowed_mimes() {
		return array(
			'jpg|jpeg|jpe' => 'image/jpeg',
			'gif'          => 'image/gif',
			'png'          => 'image/png',
			'bmp'          => 'image/bmp',
			'tiff|tif'     => 'image/tiff',
			'ico'          => 'image/x-icon',
			'webp'         => 'image/webp',
			'avif'         => 'image/avif',
			'svg'          => 'image/svg+xml',
			'mp4|m4v'      => 'video/mp4',
			'webm'         => 'video/webm',
			'ogv'          => 'video/ogg',
			'mp3'          => 'audio/mpeg',
			'm4a'          => 'audio/mpeg',
			'wav'          => 'audio/wav',
			'ogg'          => 'audio/ogg',
			'pdf'          => 'application/pdf',
		);
	}

	/**
	 * Rename the page settings keys to the current theme slug
	 * 
	 * @param array $settings  Page settings
	 * 
	 * @return array  Modified page settings
	 */
	private static function replace_template_slug_in_page_settings( $settings ) {
		if ( ! is_array( $settings ) ) {
			return $settings;
		}
		$new_settings = array();
		$old_theme_slug = apply_filters( 'trx_wcext_filter/woo_templates_replace_theme_slug', 'elementra' );
		$new_theme_slug = get_template();
		foreach ( $settings as $key => $value ) {
			if ( strpos( $key, $old_theme_slug . '_options_' ) === 0 ) {
				$new_key = str_replace( $old_theme_slug . '_options_', $new_theme_slug . '_options_', $key );
				$new_settings[ $new_key ] = $value;
			} else {
				$new_settings[ $key ] = $value;
			}
		}
		return $new_settings;
	}

}
