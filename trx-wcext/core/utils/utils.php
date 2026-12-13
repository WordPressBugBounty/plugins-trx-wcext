<?php
namespace TrxWcext\Core\Utils;

use TrxWcext\Plugin;

defined( 'ABSPATH' ) || exit;

class Utils {

	protected $post_types = array();
	protected $post_tax   = array();
	protected $tax_terms  = array();
	protected $taxonomies = array();

	/**
	 * Class constructor.
	 */
	public function __construct() {
		add_action( 'trx_wcext_action/hooks', array( $this, 'hooks' ) );
	}

	/**
	 * Add hooks
	 *
	 * @hook action 'trx_wcext_action/hooks'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function hooks() {
		add_filter( 'wp_kses_allowed_html', array( $this, 'kses_allowed_html' ), 11, 2 );
	}

	/**
	 * Check if script debug is enabled.
	 *
	 * @return string  true if script debug is enabled, false otherwise.
	 */
	public function is_script_debug() {
		return defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG;
	}

	/**
	 * Validate an HTML tag against a safe allowed list.
	 *
	 * @param string $tag  The HTML tag to validate.
	 * 
	 * @return string  The validated HTML tag.
	 */
	public function validate_html_tag( $tag ) {
		// Check if Elementor method exists, else we will run custom validation code.
		if ( Plugin::instance()->elementor->exists() && method_exists( '\Elementor\Utils', 'validate_html_tag' ) ) {
			return \Elementor\Utils::validate_html_tag( $tag );
		} else {
			return in_array( strtolower( $tag ), array( 'article', 'aside', 'div', 'footer', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'header', 'main', 'nav', 'p', 'section', 'span' ) )
					 ? $tag
					 : 'div';
		}
	}
	/**
	 * Add the plugin's tags to the list of allowed tags for WP KSES
	 *
	 * The 'trx-wcext-kses-content' context is the single allowlist every escaping
	 * wrapper in this plugin goes through (see Utils::kses()). It has to cover the
	 * markup the widgets actually emit: forms, inline SVG icons, and the data-*
	 * attributes the catalog filters are wired to.
	 *
	 * @param array $tags     Allowed tags
	 * @param string $context Context of the tags
	 *
	 * @return array          Allowed tags list
	 */
	public function kses_allowed_html( $tags, $context ) {
		if ( 'trx-wcext-kses-content' !== $context ) {
			return $tags;
		}

		$global = array(
			'id' => true, 'class' => true, 'style' => true, 'title' => true,
			'dir' => true, 'lang' => true, 'hidden' => true,
			'tabindex' => true,   // WP < 7.1 does not add it to the global set
			'role' => true,
			'data-*' => true,     // wildcard; kses honours it per element only
			'aria-atomic' => true, 'aria-busy' => true, 'aria-controls' => true,
			'aria-current' => true, 'aria-describedby' => true, 'aria-details' => true,
			'aria-disabled' => true, 'aria-expanded' => true, 'aria-haspopup' => true,
			'aria-hidden' => true, 'aria-label' => true, 'aria-labelledby' => true,
			'aria-level' => true, 'aria-live' => true, 'aria-modal' => true,
			'aria-pressed' => true, 'aria-selected' => true,
		);

		$extra = array(
			// Forms
			'form'     => array( 'action' => true, 'method' => true, 'enctype' => true, 'name' => true, 'target' => true, 'novalidate' => true, 'autocomplete' => true ),
			'input'    => array( 'type' => true, 'name' => true, 'value' => true, 'placeholder' => true, 'checked' => true, 'disabled' => true, 'readonly' => true, 'required' => true, 'min' => true, 'max' => true, 'step' => true, 'pattern' => true, 'maxlength' => true, 'minlength' => true, 'size' => true, 'inputmode' => true, 'autocomplete' => true, 'list' => true, 'accept' => true, 'multiple' => true ),
			'select'   => array( 'name' => true, 'multiple' => true, 'size' => true, 'disabled' => true, 'required' => true, 'autocomplete' => true ),
			'option'   => array( 'value' => true, 'selected' => true, 'disabled' => true, 'label' => true ),
			'optgroup' => array( 'label' => true, 'disabled' => true ),
			'button'   => array( 'type' => true, 'name' => true, 'value' => true, 'disabled' => true, 'form' => true ),
			'label'    => array( 'for' => true ),
			'textarea' => array( 'name' => true, 'rows' => true, 'cols' => true, 'placeholder' => true, 'maxlength' => true, 'required' => true, 'readonly' => true, 'disabled' => true, 'wrap' => true ),
			'fieldset' => array( 'disabled' => true, 'name' => true ),
			'legend'   => array(),
			'datalist' => array(),
			'output'   => array( 'for' => true, 'name' => true ),
			'progress' => array( 'value' => true, 'max' => true ),
			'meter'    => array( 'value' => true, 'min' => true, 'max' => true, 'low' => true, 'high' => true, 'optimum' => true ),

			// SVG icons ('viewbox' lowercase on purpose: kses lowercases attribute names before matching)
			'svg'      => array( 'xmlns' => true, 'viewbox' => true, 'width' => true, 'height' => true, 'fill' => true, 'stroke' => true, 'focusable' => true, 'preserveaspectratio' => true, 'xmlns:xlink' => true ),
			'path'     => array( 'd' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'fill-rule' => true, 'clip-rule' => true, 'opacity' => true ),
			'g'        => array( 'fill' => true, 'stroke' => true, 'transform' => true, 'opacity' => true, 'clip-path' => true ),
			'circle'   => array( 'cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
			'ellipse'  => array( 'cx' => true, 'cy' => true, 'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true ),
			'rect'     => array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
			'line'     => array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true ),
			'polyline' => array( 'points' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
			'polygon'  => array( 'points' => true, 'fill' => true, 'stroke' => true ),
			'use'      => array( 'href' => true, 'xlink:href' => true, 'x' => true, 'y' => true ),
			'defs'     => array(), 'symbol' => array( 'viewbox' => true ),
			'desc'     => array(), 'clippath' => array(), 'mask' => array(),

			// Elementor builder content: inline widget CSS and embeds. The <style>
			// element only ever carries Elementor-generated CSS text; kses still
			// strips executable markup around it.
			'style'    => array( 'type' => true, 'media' => true ),
			'iframe'   => array( 'src' => true, 'width' => true, 'height' => true, 'frameborder' => true, 'allow' => true, 'allowfullscreen' => true, 'loading' => true, 'referrerpolicy' => true, 'title' => true, 'name' => true, 'sandbox' => true ),

			// Misc markup the widgets emit
			'template' => array(), 'noscript' => array(), 'picture' => array(),
			'source'   => array( 'srcset' => true, 'sizes' => true, 'type' => true, 'media' => true ),
			'time'     => array( 'datetime' => true ),
			'details'  => array( 'open' => true ), 'summary' => array(),
		);

		// Base: the post allowlist (tables, lists, headings, img with srcset/sizes/loading).
		// Safe to call from inside the wp_kses_allowed_html filter: the context differs, so there is no recursion.
		$tags = array_merge( is_array( $tags ) ? $tags : array(), wp_kses_allowed_html( 'post' ), $extra );

		// Every tag in our context gets the global attribute set (tabindex, data-*, aria-*, role).
		foreach ( $tags as $tag => $attrs ) {
			$tags[ $tag ] = array_merge( is_array( $attrs ) ? $attrs : array(), $global );
		}

		return apply_filters( 'trx_wcext_filter/kses_allowed_html', $tags );
	}

	/**
	 * Escape a HTML layout through the plugin's single kses allowlist
	 *
	 * Every place in the plugin that echoes assembled markup goes through this
	 * one function, so the allowlist is maintained in exactly one place
	 * (Utils::kses_allowed_html(), context 'trx-wcext-kses-content').
	 *
	 * @param string $html  HTML layout to escape
	 *
	 * @return string       Escaped HTML layout
	 */
	public function kses( $html ) {
		return wp_kses( (string) $html, 'trx-wcext-kses-content' );
	}

	/**
	 * Return list of the title tags
	 * 
	 * @trigger trx_wcext_filter/get_list_title_tags
	 *
	 * @param boolean $none_key  If true - add value 'none' in the beginning. Default - 'none'
	 * @param boolean $extended  If true - add tags 'div', 'span' and 'p' in the end of the list
	 *
	 * @return array  List of title tags
	 */
	public function get_list_title_tags( $none_key = 'none', $extended = false ) {
		return apply_filters( 'trx_wcext_filter/get_list_sc_title_tags', array_merge(
			( ! empty( $none_key )
				? array( $none_key => esc_html__( 'Default', 'trx-wcext' ) )
				: array()
			),
			array(
				'h1' => esc_html__( 'Heading 1', 'trx-wcext' ),
				'h2' => esc_html__( 'Heading 2', 'trx-wcext' ),
				'h3' => esc_html__( 'Heading 3', 'trx-wcext' ),
				'h4' => esc_html__( 'Heading 4', 'trx-wcext' ),
				'h5' => esc_html__( 'Heading 5', 'trx-wcext' ),
				'h6' => esc_html__( 'Heading 6', 'trx-wcext' )
			),
			( $extended
				? array(
					'div'  => 'div',
					'span' => 'span',
					'p'    => 'p',
					)
				: array()
			)
		) );
	}

	/**
	 * Sanitizes text strings, but allowing some html tags usefull for styling and manipulating texts.
	 *
	 * @param string $content The content to be sanitized
	 * 
	 * @return string The sanitized string content.
	 */
	public function esc_string( $content ) {
		$allowed_tags = [
			'strong' => array(),
			'em' => array(),
			'b' => array(),
			'i' => array(),
			'u' => array(),
			's' => array(),
			'sub' => array(),
			'sup' => array(),
			'span' => array(),
			'br' => array()
		];
		return wp_kses( $content, $allowed_tags );
	}

	/**
	 * Sanitizes SVG content
	 *
	 * @param string $svg The raw SVG content to be sanitized.
	 * 
	 * @return string The sanitized SVG content, with only allowed tags and attributes.
	 */
	public function esc_svg( $svg ) {
		$default = wp_kses_allowed_html( 'post' );
		$args = array(
			'svg'   => array(
				'class' => true,
				'aria-hidden' => true,
				'aria-labelledby' => true,
				'role' => true,
				'xmlns' => true,
				'width' => true,
				'height' => true,
				// has to be lowercase
				'viewbox' => true,
				'preserveaspectratio' => true
			),
			'g'     => array( 'fill' => true ),
			'title' => array( 'title' => true ),
			'path'  => array(
				'd'               => true,
				'fill'            => true
			)
		);
		$allowed_tags = array_merge( $default, $args );
		return wp_kses( $svg, $allowed_tags );
	}

	/**
	 * Default close-button icon (an "X" cross) used when no icon is supplied.
	 *
	 * An inline SVG so it inherits the popup's icon color/size controls (the style section
	 * targets both the button color and its `svg` fill) and needs no icon-font dependency.
	 *
	 * @return string
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 */
	public function get_default_close_icon_html() {
		return '<svg class="trx-wcext-close-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 18" aria-hidden="true" focusable="false">'
			. '<path d="M0.85 0 18 17.15 17.15 18 0 0.85Z M18 0.85 0.85 18 0 17.15 17.15 0Z"/>'
			. '</svg>';
	}

	/**
	 * Get Post Types.
	 * 
	 * @return array  List of post types.
	 */
	public function get_post_types() {

		if ( ! empty( self::$post_types ) ) {
			return self::$post_types;
		}

		$post_types = get_post_types(
			array(
				'public' => true,
			),
			'objects'
		);

		$list = array();

		foreach ( $post_types as $post_type ) {
			$list[ $post_type->name ] = $post_type->label;
		}

		self::$post_types = $list;

		return $list;
	}

	/**
	 * Get List Posts.
	 * 
	 * @param array $args  Arguments for get_posts function.
	 * 
	 * @return array  List of posts.
	 */
	public function get_list_posts( $args = array() ) {

		$post_list = get_posts( array_merge( array(
				'post_type'      => 'post',
				'orderby'        => 'post_title',
				'order'          => 'ASC',
				'post_status'    => 'publish,draft,private',
				'posts_per_page' => -1,
			),
			$args
		) );

		$posts = array();

		if ( ! empty( $post_list ) && ! is_wp_error( $post_list ) ) {
			foreach ( $post_list as $post ) {
				$posts[ $post->ID ] = $post->post_title;
			}
		}

		return $posts;
	}

	/**
	 * Get List Pages.
	 * 
	 * @param array $args  Arguments for get_posts function.
	 * 
	 * @return array  List of pages.
	 */
	public function get_list_pages( $args = array() ) {
		return $this->get_list_posts( array(
				'post_type' => 'page',
		) );
	}

	/**
	 * Get Taxonomies by post type.
	 *
	 * @param string $post_type  Post type.
	 * 
	 * @return array  List of post taxonomies.
	 */
	public function get_taxonomies( $post_type ) {
		$data       = array();
		$taxonomies = array();

		if ( ! empty( self::$post_tax ) ) {
			if ( isset( self::$post_tax[ $post_type ] ) ) {
				$data = self::$post_tax[ $post_type ];
			}
		}

		if ( empty( $data ) ) {
			$taxonomies = get_object_taxonomies( $post_type, 'objects' );

			foreach ( $taxonomies as $tax_slug => $tax ) {
				if ( ! $tax->public || ! $tax->show_ui ) {
					continue;
				}
				$data[ $tax_slug ] = $tax;
			}
			self::$post_tax[ $post_type ] = $data;
		}

		return apply_filters( 'trx_wcext_filter/post_type_taxonomies', $data, $taxonomies, $post_type );
	}

	/**
	 * Get all available taxonomies
	 * 
	 * @return array  List of taxonomies.
	 */
	public function get_list_taxonomies() {
		if ( ! empty( self::$taxonomies ) ) {
			return self::$taxonomies;
		}

		$list = array();

		$taxonomies = get_taxonomies(
			array(
				'show_in_nav_menus' => true,
			),
			'objects'
		);

		if ( empty( $taxonomies ) ) {
			$list[''] = __( 'No taxonomies found', 'trx-wcext' );
			return $list;
		}

		foreach ( $taxonomies as $taxonomy ) {
			$list[ $taxonomy->name ] = $taxonomy->label;
		}

		self::$taxonomies = $list;

		return $list;
	}

	/**
	 * Get List Terms. By default it gets list of post categories.
	 * 
	 * @param array $args  Arguments for get_terms function.
	 * @param boolean $from_db  If true - get terms directly from db, else - use get_terms function. Default - false.
	 * 
	 * @return array  List of post categories.
	 */
	public function get_list_terms( $args = array(), $from_db = false ) {

		$list = array();

		$args = array_merge(
			array(
				'taxonomy'   => 'category',
				'hide_empty' => true,
			),
			$args
		);

		if ( ! empty( self::$tax_terms ) ) {
			if ( isset( self::$tax_terms[ $args['taxonomy'] ] ) ) {
				$list = self::$tax_terms[ $args['taxonomy'] ];
			}
		}

		if ( empty( $list ) ) {
			if ( $from_db ) {
				$terms = $this->get_terms_from_db( $args['taxonomy'] );
				if ( ! empty( $args['hierarchical'] ) ) {
					$list = $this->get_hierarchical_list( $terms );
				} else {
					if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
						foreach ( $terms as $term ) {
							$list[ $term->term_id ] = $term->name;
						}
					}
				}
			} else {
				$terms = get_terms( $args );
				if ( ! empty( $args['hierarchical'] ) ) {
					$list = $this->get_hierarchical_list( $terms );
				} else {
					if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
						foreach ( $terms as $term ) {
							$list[ $term->term_id ] = $term->name;
						}
					}
				}
			 }
		}

		return $list;
	}

	/**
	 * Return term objects by taxonomy name directly from db
	 *
	 * @param string $tax_types  taxonomy name or array of taxonomies
	 * @param array  $opt        options
	 * 
	 * @return array  		 array of term objects
	 */
	public function get_terms_from_db( $tax_types = 'post_format', $opt = array() ) {
		global $wpdb;
		if ( ! is_array( $tax_types ) ) {
			$tax_types = array( $tax_types );
		}
		if ( ( empty( $opt['meta_query'] ) || ! is_array( $opt['meta_query'] ) ) && ! empty( $opt['meta_key'] ) && ! empty( $opt['meta_value'] ) ) {
			$mq = array(
					'key' => $opt['meta_key'],
					'value' => $opt['meta_value']
				);
			if ( ! empty($opt['meta_type'] ) ) {
				$mq['type'] = $opt['meta_type'];
			}
			if ( ! empty($opt['meta_compare'] ) ) {
				$mq['compare'] = $opt['meta_compare'];
			}
			$opt['meta_query'] = array( $mq );
		}
		$join = $where = '';
		$keys = array();
		if ( ! empty( $opt['meta_query'] ) && is_array( $opt['meta_query'] ) && count( $opt['meta_query'] ) > 0 ) {
			$i = 0;
			foreach ( $opt['meta_query'] as $q ) {
				$i++;
				$join .= " LEFT JOIN {$wpdb->termmeta} AS taxmeta{$i} ON taxmeta{$i}.term_id=terms.term_id";
				$where .= " AND taxmeta{$i}.meta_key='%s' AND taxmeta{$i}.meta_value='%s'";
				$keys[] = $q['key'];
				$keys[] = $q['value'];
			}
		}
		if ( ! empty( $opt['parent'] ) ) {
				$where .= $wpdb->prepare( ' AND parent=%d', $opt['parent'] );
		}
		// phpcs:disable WordPress.DB.PreparedSQL.NotPrepared -- $join/$where contain only literal SQL with %s/%d placeholders built above; all values are passed through $wpdb->prepare() below
		$terms = $wpdb->get_results( $wpdb->prepare("SELECT DISTINCT terms.*, tax.taxonomy, tax.parent, tax.count"
														. " FROM {$wpdb->terms} AS terms"
														. " LEFT JOIN {$wpdb->term_taxonomy} AS tax ON tax.term_id=terms.term_id"
														. (!empty($join) ? $join : '')
														. " WHERE tax.taxonomy IN ('" . join(",", array_fill(0, count($tax_types), '%s')) . "')"
														. (!empty($where) ? $where : '')
														. " ORDER BY terms.name",
													array_merge($tax_types, $keys)),
									OBJECT
									);
		// phpcs:enable WordPress.DB.PreparedSQL.NotPrepared
		for ( $i = 0; $i < count( $terms ); $i++ ) {
			$terms[$i]->link = ! empty( $terms[$i]->count ) && (int)$terms[$i]->count > 0 ? get_term_link( $terms[$i]->term_id ) : '';
		}
		return $terms;
	}

	/**
	 * Return hierarchical list of terms
	 * 
	 * @param array $terms  List of terms
	 * @param int $parent   Parent term ID
	 * @param int $level    Level of current term
	 * @param string $key   Key for the list element: 'id' - term ID, 'slug' - term slug
	 * 
	 * @return array        List of terms
	 */
	public function get_hierarchical_list( $terms, $parent = 0, $level = 0, $key = 'id' ) {
		$list = array();
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				if ( $term->parent == $parent ) {
					$list[ $key=='id' ? $term->term_id : $term->slug ] = ( $level ? str_repeat( '-', $level ) . ' ': '' )
											. $term->name
											. ( ! empty( $term->count )
													? ' (' . intval( $term->count ) . ')'
													: ''
												);
					$list = $this->array_merge( $list, $this->get_hierarchical_list( $terms, $term->term_id, $level + 1, $key ) );
				}
			}
		}
		return $list;
	}

	/**
	 * Get custom excerpt.
	 * 
	 * @param int $limit  excerpt length.
	 * 
	 * @return string  The excerpt.
	 */
	public function custom_excerpt( $limit = '' ) {

		$excerpt = explode( ' ', get_the_excerpt(), $limit );

		if ( count( $excerpt ) >= $limit ) {
			array_pop( $excerpt );
			$excerpt = implode( ' ', $excerpt ) . '...';
		} else {
			$excerpt = implode( ' ', $excerpt );
		}

		$excerpt = preg_replace( '`[[^]]*]`', '', $excerpt );

		return $excerpt;
	}

	/**
	 * Get list of users.
	 *
	 * @return array $user_list  data for all users.
	 */
	public function get_users() {

		$users     = get_users();
		$user_list = array();

		if ( empty( $users ) ) {
			return $user_list;
		}

		foreach ( $users as $user ) {
			$user_list[ $user->ID ] = $user->display_name;
		}

		return $user_list;
	}

	/**
	 * Formats a date meta value according to the specified format.
	 *
	 * @param mixed  $date    The date value to format.
	 * @param string $format  The format to use for formatting the date. Can be 'custom' or a predefined format.
	 * @param string $custom  The custom format to use if $format is set to 'custom'.
	 *
	 * @return string  The formatted date value.
	 */
	public function format_date( $date, $format, $custom ) {
		if ( 'custom' === $format ) {
			$date_format = $custom;
		} else if ( 'default' === $format ) {
			$date_format = get_option( 'date_format' );
		} else {
			$date_format = $format;
		}
		return wp_kses_post( date_i18n( $date_format, $date ) );
	}

	/**
	 * Return list of thumbnail sizes
	 *
	 * @return array  list of thumbnail sizes
	 */
	public function get_list_thumbnail_sizes() {
		$list = array();
		$thumbnails = get_intermediate_image_sizes();
		foreach ( $thumbnails as $thumbnail ) {
			if ( ! empty( $GLOBALS['_wp_additional_image_sizes'][ $thumbnail ] ) ){
				$width = $GLOBALS['_wp_additional_image_sizes'][ $thumbnail ]['width'];
				$height = $GLOBALS['_wp_additional_image_sizes'][ $thumbnail ]['height'];
			} else {
				$width = get_option( $thumbnail . '_size_w', '' );
				$height = get_option( $thumbnail . '_size_h', '' );
			}
			$list[ $thumbnail ] = $thumbnail . ' (' . $width . 'x' . $height . ')';
		}
		$list['full'] = esc_html__( 'Full size', 'trx-wcext' );
		return $list;
	}

	/**
	 * Get Image Data
	 *
	 * Returns image data based on image id.
	 *
	 * @param int    $image_id Image ID.
	 * @param string $image_url Image URL.
	 * @param array  $image_size Image sizes array.
	 *
	 * @return array $data image data.
	 */
	public function get_image_data( $image_id, $image_url, $image_size ) {

		if ( ! $image_id && ! $image_url ) {
			return false;
		}

		$data = array();

		$image_url = esc_url_raw( $image_url );

		if ( ! empty( $image_id ) ) { // Existing attachment.

			$attachment = get_post( $image_id );

			if ( is_object( $attachment ) ) {
				$data['id']  = $image_id;
				$data['url'] = $image_url;

				$data['image']       = wp_get_attachment_image( $attachment->ID, $image_size, true );
				$data['image_size']  = $image_size;
				$data['caption']     = $attachment->post_excerpt;
				$data['title']       = $attachment->post_title;
				$data['description'] = $attachment->post_content;

			}
		} else { // Placeholder image, most likely.

			if ( empty( $image_url ) ) {
				return;
			}

			$data['id']          = false;
			$data['url']         = $image_url;
			$data['image']       = '<img src="' . $image_url . '" alt="" title="" />';
			$data['image_size']  = $image_size;
			$data['caption']     = '';
			$data['title']       = '';
			$data['description'] = '';
		}

		return $data;
	}

	/**
	 * Merge arrays and lists (preserve number indexes)
	 * For example: $a = array("one", "k2"=>"two", "three");
	 *              $b = array("four", "k1"=>"five", "k2"=>"six", "seven");
	 *              $c = array_merge($a, $b);				// ["one", "k2"=>"six", "three", "four", "k1"=>"five", "seven");
	 *              $d = trx_addons_array_merge($a, $b);	// ["four", "k2"=>"six", "seven", "k1"=>"five");
	 * 
	 * @param array $a1  first array (or list) to merge
	 * @param array $a2  second array (or list) to merge
	 * 
	 * @return array     merged array
	 */
	public function array_merge( $a1, $a2 ) {
		for ($i = 1; $i < func_num_args(); $i++){
			$arg = func_get_arg( $i );
			if ( is_array( $arg ) && count( $arg ) > 0 ) {
				foreach( $arg as $k => $v ) {
					$a1[ $k ] = $v;
				}
			}
		}
		return $a1;
	}

	/**
	 * Inserts any number of scalars or arrays at the point in the haystack immediately after the search key ($needle) was found,
	 * or at the end if the needle is not found or not supplied.
	 * Modifies $haystack in place.
	 * 
	 * @param array  &$haystack the associative array to search. This will be modified by the function
	 * @param string $needle    the key to search for
	 * @param mixed  $stuff     one or more arrays or scalars to be inserted into $haystack
	 * 
	 * @return int              the index at which $needle was found
	 */
	public function array_insert_after( &$haystack, $needle, $stuff ) {
		if ( ! is_array( $haystack ) ) {
			return -1;
		}
		$new_array = array();
		for ( $i = 2; $i < func_num_args(); $i++ ) {
			$arg = func_get_arg( $i );
			if ( is_array( $arg ) ) {
				if ( $i == 2 ) {
					$new_array = $arg;
				} else {
					$new_array = $this->array_merge( $new_array, $arg );
				}
			} else {
				$new_array[] = $arg;
			}
		}
		$i = 0;
		if ( is_array( $haystack ) && count( $haystack ) > 0 ) {
			foreach( $haystack as $key => $value ) {
				$i++;
				if ( $key == $needle ) {
					break;
				}
			}
		}
		$haystack = is_int( $needle )
						? array_merge( array_slice( $haystack, 0, $i, true ), $new_array, array_slice( $haystack, $i, null, true ) )
						: $this->array_merge( array_slice( $haystack, 0, $i, true ), $new_array, array_slice( $haystack, $i, null, true ) );
		return $i;
    }

	/**
	 * Inserts any number of scalars or arrays at the point in the haystack immediately before the search key ($needle) was found,
	 * or at the end if the needle is not found or not supplied.
	 * Modifies $haystack in place.
	 * 
	 * @param array  &$haystack the associative array to search. This will be modified by the function
	 * @param string $needle    the key to search for
	 * @param mixed  $stuff     one or more arrays or scalars to be inserted into $haystack
	 * 
	 * @return int              the index at which $needle was found
	 */
	public function array_insert_before( &$haystack, $needle, $stuff ) {
		if ( ! is_array( $haystack ) ) {
			return -1;
		}
		$new_array = array();
		for ( $i = 2; $i < func_num_args(); $i++ ) {
			$arg = func_get_arg( $i );
			if ( is_array( $arg ) ) {
				if ( $i == 2 ) {
					$new_array = $arg;
				} else {
					$new_array = $this->array_merge( $new_array, $arg );
				}
			} else {
				$new_array[] = $arg;
			}
		}
		$i = 0;
		if ( is_array( $haystack ) && count( $haystack ) > 0 ) {
			foreach ( $haystack as $key => $value ) {
				if ( $key == $needle ) {
					break;
				}
				$i++;
			}
		}
		$haystack = is_int( $needle )
						? array_merge( array_slice( $haystack, 0, $i, true ), $new_array, array_slice( $haystack, $i, null, true ) )
						: $this->array_merge( array_slice( $haystack, 0, $i, true ), $new_array, array_slice( $haystack, $i, null, true ) );
		return $i;
	}

}
