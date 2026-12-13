<?php
namespace TrxWcext\Core\Api\Elementor;

use TrxWcext\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Helper {

	/**
	 * Controls
	 *
	 * Holds objects of the controls.
	 *
	 * @var controls
	 */
	private $controls = array();

	/**
	 * List of Elementor templates
	 */
	private $list_templates = null;


	/**
	 * Class constructor.
	 *
	 * Initializing module.
	 *
	 * @access public
	 */
	public function __construct() {
		// Load assets and init the module
		add_action( 'trx_wcext_action/load', array( $this, 'load_controls' ), 3 );	// Priority 3 is used to allow controls adds own handler for this action with priority > 3
		add_action( 'trx_wcext_action/hooks', array( $this, 'hooks' ) );
	}

	/**
	 * Add hooks
	 *
	 * @hook action 'trx_wcext_action/hooks'
	 *
	 * @access public
	 */
	public function hooks() {
		add_action( 'elementor/editor/after_enqueue_styles',  array( $this, 'load_styles_editor' ) );
		add_action( 'elementor/editor/after_enqueue_scripts', array( $this, 'load_scripts_editor' ) );
		add_action( 'elementor/editor/after_enqueue_scripts', array( $this, 'localize_scripts_editor' ), 9999 );
		add_action( 'elementor/preview/enqueue_scripts',      array( $this, 'load_scripts_preview' ) );
		add_action( 'elementor/elements/categories_registered', array( $this, 'add_category_for_widgets' ), 12 );	// After TrxAddons categories
		// First time actions (if not set earlier)
		add_action( 'admin_init', array( $this, 'first_time_actions' ), 1 );
	}

	/**
	 * Load scripts inside the Elementor editor preview
	 *
	 * The editor renders widgets over AJAX, where 'wp_footer' never runs, so a widget
	 * that needs to re-run an init in the editor cannot use the plugin's inline-HTML
	 * holder. This bundle carries those inits instead of an inline <script> printed
	 * from PHP (which wordpress.org rejects on sight).
	 *
	 * @hooked 'elementor/preview/enqueue_scripts'
	 *
	 * @access public
	 */
	public function load_scripts_preview() {
		wp_enqueue_script(
			'trx-wcext-editor',
			Plugin::instance()->files->get_file_url( 'assets/js/trx-wcext-editor.js' ),
			array( 'jquery' ),
			null,
			true
		);
	}

	/**
	 * Check if plugin Elementor is active
	 *
	 * @return bool  true if a plugin Elementor is installed and activated
	 */
	public function exists( $pro = false ) {
		return class_exists('Elementor\Plugin') && ( ! $pro || class_exists('ElementorPro\Plugin') );
	}

	/**
	 * First time actions
	 * 
	 * @hooked 'admin_init', 1
	 */
	public function first_time_actions() {
		if ( $this->exists() && ! get_option( 'trx_wcext_setup_elementor_options', false ) ) {
			// Set components specific values to the Elementor's options
			do_action( 'trx_wcext_action/setup_elementor_options' );
			// Set flag to prevent change Elementor's options again
			update_option( 'trx_wcext_setup_elementor_options', 1 );
		}
	}

	/**
	 * Add category for widgets
	 * 
	 * @hooked 'elementor/elements/categories_registered'
	 * 
	 * @param object $mgr  Elementor elements manager
	 */
	public function add_category_for_widgets( $mgr = null ) {

		static $added = false;

		if ( ! $added ) {

			if ( $mgr == null ) {
				$mgr = \Elementor\Plugin::instance()->elements_manager;
			}
			
			// Add a custom category for ThemeREX Layouts shortcodes
			$mgr->add_category( 'trx-wcext-widgets', array(
				'title' => __( 'ThemeREX Woo Templates', 'trx-wcext' ),
				'icon' => '	eicon-woocommerce', //default icon
				'active' => false,
			) );

			$added = true;
		}
	}


	/**
	 * Load controls
	 *
	 * Create instance of controls
	 *
	 * @hook action 'trx_wcext_action/load', 4
	 */
	public function load_controls() {
		foreach( $this->get_list_controls() as $slug => $data ) {
			$class_name = join( '', array_map( 'ucwords', explode( '-', $slug ) ) );
			$class_path = "TrxWcext\\Core\\Api\\Elementor\\Controls\\{$class_name}\\{$class_name}";
			$this->controls[ $slug ] = new $class_path();
		}
	}


	/**
	 * Available controls
	 *
	 * Return a list of available controls for Elementor
	 *
	 * @return (array) list
	 */
	public function get_list_controls() {
		return array(
					'query' => __('Query', 'trx-wcext'),
					'transition' => __('Transition', 'trx-wcext'),
				);
	}

	/**
	 * Check if Elementor is in the preview mode
	 *
	 * @return bool  true if Elementor is in the preview mode
	 */
	public function is_preview_mode() {
		static $is_preview = -1;
		if ( $is_preview === -1 ) {
			$is_preview = $this->exists() 
							&& (\Elementor\Plugin::instance()->preview->is_preview_mode()
								|| Plugin::instance()->html->get_value_gp( 'elementor-preview' ) > 0
								|| ( Plugin::instance()->html->get_value_gp( 'post' ) > 0
									&& Plugin::instance()->html->get_value_gp( 'action' ) == 'elementor'
									)
								|| ( is_admin()
									&& in_array( Plugin::instance()->html->get_value_gp( 'action' ), array( 'elementor', 'elementor_ajax', 'wp_ajax_elementor_ajax' ) )
									)
								);
		}
		return $is_preview;
	}


	/**
	 * Check if Elementor is in the edit mode
	 *
	 * @return bool  true if Elementor is in the edit mode
	 */
	public function is_edit_mode() {
		static $is_edit_mode = -1;
		if ( $is_edit_mode === -1 ) {
			$is_edit_mode = $this->exists()
								&& ( \Elementor\Plugin::instance()->editor->is_edit_mode()
									|| ( Plugin::instance()->html->get_value_gp( 'post' ) > 0
										&& Plugin::instance()->html->get_value_gp( 'action' ) == 'elementor'
										)
									|| ( is_admin()
										&& in_array( Plugin::instance()->html->get_value_gp( 'action' ), array( 'elementor', 'elementor_ajax', 'wp_ajax_elementor_ajax' ) )
										)
									);
		}
		return $is_edit_mode;
	}


	/**
	 * Check if the post is built with Elementor
	 *
	 * @param int $post_id  post ID
	 * 
	 * @return bool  true if the post is built with Elementor
	 */
	public function is_built_with_elementor( $post_id ) {
		// Elementor\DB::is_built_with_elementor` is soft deprecated since 3.2.0
		// Use `Plugin::$instance->documents->get( $post_id )->is_built_with_elementor()` instead
		// return Plugin::instance()->elementor->exists() && \Elementor\Plugin::instance()->db->is_built_with_elementor( $post_id );
		$rez = false;
		if ( $this->exists() && ! empty( $post_id ) ) {
			$document = \Elementor\Plugin::instance()->documents->get( $post_id );
			if ( is_object( $document ) ) {
				$rez = $document->is_built_with_elementor();
			}
		}
		return $rez;
	}
	
	/**
	 * Check if the Elementor has custom breakpoints
	 *
	 * @return bool  true if the Elementor has custom breakpoints
	 */
	public function has_custom_breakpoints() {
		return $this->exists()
				&& ! empty( \Elementor\Plugin::instance()->breakpoints )
				&& is_object( \Elementor\Plugin::instance()->breakpoints )
				&& method_exists( \Elementor\Plugin::instance()->breakpoints, 'has_custom_breakpoints' )
				&& \Elementor\Plugin::instance()->breakpoints->has_custom_breakpoints();
	}
	
	/**
	 * Return Elementor's breakpoints as array
	 *
	 * @return array   List of breakpoints
	 */
	public function get_breakpoints() {
		static $bp_list = array();
		if ( count( $bp_list ) == 0
			&& $this->exists()
			&& ! empty( \Elementor\Plugin::instance()->breakpoints )
			&& is_object( \Elementor\Plugin::instance()->breakpoints )
			&& method_exists( \Elementor\Plugin::instance()->breakpoints, 'get_breakpoints_config' )
		) {
			$bp_elm = \Elementor\Plugin::instance()->breakpoints->get_breakpoints_config();
			if ( is_array( $bp_elm ) ) {
				foreach ( $bp_elm as $bp_name => $bp_data ) {
					if ( empty( $bp_data['is_enabled'] ) ) {
						continue;
					}
					if ( $bp_name == 'widescreen' && ! isset( $bp_list['desktop'] ) ) {
						$bp_list['desktop'] = $bp_data['value'] - 1;
					}
					$bp_list[ $bp_name ] = $bp_data['direction'] == 'max' ? $bp_data['value'] : 999999;
				}
			}
			if ( ! isset( $bp_list['desktop'] ) ) {
				$bp_list['desktop'] = ! empty( $bp_list['widescreen'] ) ? $bp_list['widescreen'] - 1 : 999999;
			}
			// Sort breakpoint on a reverse order (from 'widescreen' to 'mobile' )
			arsort( $bp_list );
		}
		if ( count( $bp_list ) == 0 ) {
			$bp_list = array(
				'desktop' => 999999,
				'tablet' => 1279,
				'mobile' => 767
			);
		}
		return $bp_list;
	}
	
	/**
	 * Check if the Elementor experiment is active
	 *
	 * @param string $experiment  Experiment name
	 * 
	 * @return bool  true if the experiment is active
	 */
	public function is_experiment_active( $experiment, $opt_default = '' ) {
		return \Elementor\Plugin::instance()->experiments->is_feature_active( $experiment );
	}

	/**
	 * Check whether the "Optimized Gutenberg Loading" settings is enabled.
	 *
	 * The 'elementor_optimized_gutenberg_loading' option can be enabled/disabled from the Elementor settings.
	 * For BC, when the option has not been saved in the database, the default '1' value is returned.
	 * 
	 * @return bool  true if the "Optimized Gutenberg Loading" settings is enabled
	 */
	public function is_optimized_gutenberg_loading_enabled() {
		return (bool)get_option( 'elementor_optimized_gutenberg_loading', '1' );
	}

	/**
	 * Enqueue editor styles
	 */
	public function load_styles_editor() {
		wp_enqueue_style( 'trx-wcext-elementor-editor', Plugin::instance()->files->get_file_url( TRX_WCEXT_API_ELEMENTOR . 'assets/css/editor.css' ), array(), null );
	}

	/**
	 * Enqueue editor scripts
	 */
	public function load_scripts_editor() {
		//wp_enqueue_script( 'trx-wcext-elementor-editor', Plugin::instance()->files->get_file_url( TRX_WCEXT_API_ELEMENTOR . 'assets/js/editor.js' ), array( 'jquery' ), null, true );
	}

	/**
	 * Localize editor scripts
	 * 
	 * @hooked 'elementor/editor/after_enqueue_scripts', 9999
	 * 
	 * @trigger filter 'trx_wcext_filter/localize_scripts_editor'
	 */
	public function localize_scripts_editor() {
		$vars = apply_filters( 'trx_wcext_filter/localize_scripts_editor', array() );
		if ( ! empty( $vars ) ) {
			wp_localize_script( 'elementor-editor', 'TRX_WCEXT_STORAGE_ELEMENTOR', $vars );
		}
	}

	/**
	 * Show Elementor template by ID
	 *
	 * @param int $template_id  Template ID
	 * @param bool $inline_css  Load inline CSS?
	 */
	public function show_template( $template_id, $inline_css = false ) {
		// The rendered template's stylesheet is enqueued with 'elementor-frontend'
		// as a dependency. When this method is called before Elementor's own
		// 'wp_enqueue_scripts' hook fires (e.g. during an Elementor editor
		// reload), that handle is not yet registered and WordPress emits a
		// _doing_it_wrong() notice. Register a stub up-front; Elementor's real
		// registration will overwrite it when its hook runs.
		if ( ! wp_style_is( 'elementor-frontend', 'registered' ) ) {
			wp_register_style( 'elementor-frontend', false );
		}
		if ( ! wp_script_is( 'elementor-frontend', 'registered' ) ) {
			wp_register_script( 'elementor-frontend', false );
		}

		if ( $this->exists( 'pro' ) ) {
			$template_html = do_shortcode( '[elementor-template id="' . (int) $template_id . '"]' );
		} else {
			$template_html = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $template_id, $inline_css );
		}
		echo wp_kses( $template_html, 'trx-wcext-kses-content' );
	}

	/**
	 * Render an Elementor post for an AJAX (admin-ajax) response, with every stylesheet it
	 * needs inlined into the returned markup.
	 *
	 * Why this exists: the usual render call `get_builder_content_for_display( $id, true )`
	 * inlines only the legacy V3 per-post CSS (`elementor-post-{id}`). Elementor's V4 "Atomic"
	 * styles are different — they are not inlined but enqueued as files by
	 * {@see \Elementor\Modules\AtomicWidgets\Styles\Atomic_Styles_Manager}, which listens on
	 * `elementor/post/render` (to collect the post) and `elementor/frontend/after_enqueue_post_styles`
	 * (to enqueue the base + per-post local + global classes/variables files). During a normal
	 * page request that whole lifecycle runs, so the atomic styles reach <head>. An admin-ajax
	 * request never runs it, so a payload built only from `get_builder_content_for_display()`
	 * loses all V4 styling.
	 *
	 * This helper reproduces just enough of the lifecycle inside the AJAX request: it primes the
	 * atomic manager, renders the HTML with inlined V3 CSS, forces the atomic enqueue, then
	 * captures every newly-enqueued (and not-yet-printed) stylesheet — atomic files plus any core
	 * block-library styles — as <link>/<style> markup prepended to the HTML.
	 *
	 * Returns an empty string for posts Elementor cannot render (e.g. classic/Gutenberg posts),
	 * so the caller can keep its own non-Elementor fallback.
	 *
	 * @param int $post_id  Post ID to render.
	 *
	 * @return string  Styles + HTML markup, or '' when the post is not an Elementor document.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function render_post_for_ajax( $post_id ) {
		$post_id = (int) $post_id;
		if ( $post_id <= 0 || ! class_exists( '\\Elementor\\Plugin' ) ) {
			return '';
		}

		$elementor = \Elementor\Plugin::instance();
		if ( ! isset( $elementor->frontend ) || ! method_exists( $elementor->frontend, 'get_builder_content_for_display' ) ) {
			return '';
		}

		// Only handle posts actually built with Elementor; let the caller fall back otherwise.
		$document = $elementor->documents->get( $post_id );
		if ( ! $document || ! $document->is_built_with_elementor() ) {
			return '';
		}

		// 1. V4: register the post with the Atomic Styles Manager (its 'elementor/post/render' listener).
		do_action( 'elementor/post/render', $post_id );

		// 2. HTML + inlined V3 per-post CSS.
		$html = $elementor->frontend->get_builder_content_for_display( $post_id, true );
		if ( '' === trim( (string) $html ) ) {
			return '';
		}

		// 3. V4: force the atomic enqueue normally bound to 'after_enqueue_post_styles' (enqueues
		//    base + per-post local + global classes/variables file <link>s into the styles queue).
		do_action( 'elementor/frontend/after_enqueue_post_styles' );

		// 4. Capture the enqueued-but-not-yet-printed stylesheets into the payload.
		$styles = $this->capture_pending_styles();

		return $styles . $html;
	}

	/**
	 * Print every registered, enqueued, not-yet-"done" stylesheet into a string.
	 *
	 * Used by {@see self::render_post_for_ajax()} to inline the Elementor / atomic / core-block
	 * stylesheets that were just enqueued for the rendered post. `wp_print_styles()` outputs the
	 * <link>/<style> tags and marks each handle "done", so calling this again for a second popup
	 * in the same payload will not emit duplicate tags.
	 *
	 * @return string  Style markup, possibly empty.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function capture_pending_styles() {
		$wp_styles = wp_styles();
		if ( ! $wp_styles || empty( $wp_styles->queue ) ) {
			return '';
		}

		// Only handles that are enqueued and not yet printed; skip already-"done" ones so
		// repeated calls within one request don't duplicate output.
		$handles = array();
		foreach ( $wp_styles->queue as $handle ) {
			if ( ! in_array( $handle, $wp_styles->done, true ) ) {
				$handles[] = $handle;
			}
		}
		if ( empty( $handles ) ) {
			return '';
		}

		ob_start();
		wp_print_styles( $handles );
		return (string) ob_get_clean();
	}

	/**
	 * Get Elementor Template HTML Content
	 *
	 * @param string|int $title   Template Title||id.
	 * @param bool       $id      indicates if $title is the template title or id.
	 *
	 * @return $template_content string HTML Markup of the selected template.
	 */
	public function get_template_content( $title, $id = false ) {

		$custom_temp = apply_filters( 'trx_wcext_filter/elementor_template_id', false );

		if ( $custom_temp ) {
			$id = $title = $custom_temp;
		}

		if ( ! $id ) {
			$id = self::get_id_by_title( $title );

			$id = apply_filters( 'wpml_object_id', $id, 'elementor_library', true );
		} else {
			$id = $title;
		}

		$template_content = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $id, true );

		return $template_content;
	}

	/**
	 * Get ID By Title
	 *
	 * Get Elementor Template ID by title
	 *
	 * @param string $title  template title.
	 *
	 * @return string $template_id  template ID.
	 */
	public function get_id_by_title( $title ) {

		if ( empty( $title ) ) {
			return 0;
		}

		$args = array(
			'post_type'        => 'elementor_library',
			'post_status'      => 'publish',
			'posts_per_page'   => 1,
			'title'            => $title,
			//'suppress_filters' => true,
		);

		$query = new \WP_Query( $args );

		$post_id = '';

		if ( $query->have_posts() ) {
			$post_id = $query->post->ID;

			// while ( $query->have_posts() ) {
			// 	$query->the_post();
			// 	$post_id = get_the_ID();
			// }

			wp_reset_postdata();
		}

		return $post_id;
	}

	/**
	 * Get a list of Elementor Templates
	 *
	 * Returns an array of Elementor templates. The array keys are the template titles, and the values are also the template titles.
	 * The list is cached in the $e_temps_list property to avoid multiple database queries.  
	 *
	 * @return array  Elementor Templates
	 */
	public function get_list_templates() {

		if ( null === $this->list_templates ) {
			$this->list_templates = get_posts(
				array(
					'post_type' => 'elementor_library',
					'showposts' => 9999,
				)
			);
		}

		$list = array();
		$pagelist = $this->list_templates;

		if ( ! empty( $pagelist ) && ! is_wp_error( $pagelist ) ) {
			foreach ( $pagelist as $post ) {
				$list[ $post->post_title ] = $post->post_title;
			}
		}

		return $list;
	}

	/**
	 * Return responsive breakpoints for slider, based on the widget settings
	 * 
	 * @param array $settings  Widget settings
	 * @param string $per_view_param   A name of slidesPerView parameter in the widget settings
	 * @param string $per_group_param  A name of slidesPerGroup parameter in the widget settings
	 * @param string $space_param      A name of spaceBetween parameter in the widget settings
	 * 
	 * @return array  A 'breakpoints' parameter for the slider
	 */
	public function get_slider_breakpoints( $settings, $per_view_param, $per_group_param, $space_param ) {
		$slides_breakpoints = array();
		$slides_show   = 4;
		$slides_scroll = 1;
		$slides_space  = 10;
		foreach( $this->get_breakpoints() as $suffix => $width ) {
			if ( $width < 999999 ) {
				$slides_breakpoints[ $width + 1 ] = array(
					'slidesPerView'  => $slides_show,
					'slidesPerGroup' => $slides_scroll,
					'spaceBetween'   => $slides_space,
				);
			}
			$suffix = 'desktop' == $suffix ? '' : '_' . $suffix;
			if ( ! empty( $per_view_param ) ) {
				if ( isset( $settings[ $per_view_param . $suffix ]['size'] ) ) {
					if ( ! empty( $settings[ $per_view_param . $suffix ]['size'] ) ) {
						$slides_show = absint( $settings[ $per_view_param . $suffix ]['size'] );
					}
				} else {
					if ( ! empty( $settings[ $per_view_param . $suffix ] ) ) {
						$slides_show = absint( $settings[ $per_view_param . $suffix ] );
					}
				}
			}
			if ( ! empty( $per_group_param ) ) {
				if ( isset( $settings[ $per_group_param . $suffix ]['size'] ) ) {
					if ( ! empty( $settings[ $per_group_param . $suffix ]['size'] ) ) {
						$slides_scroll = absint( $settings[ $per_group_param . $suffix ]['size'] );
					}
				} else {
					if ( ! empty( $settings[ $per_group_param . $suffix ] ) ) {
						$slides_scroll = absint( $settings[ $per_group_param . $suffix ] );
					}
				}
			}
			if ( ! empty( $space_param ) ) {
				if ( isset( $settings[ $space_param . $suffix ]['size'] ) ) {
					if ( '' !== $settings[ $space_param . $suffix ]['size'] ) {
						$slides_space = absint( $settings[ $space_param . $suffix ]['size'] );
					}
				} else if ( isset( $settings[ $space_param . $suffix ] ) && ! is_array( $settings[ $space_param . $suffix ] ) ) {
					if ( '' !== $settings[ $space_param . $suffix ] ) {
						$slides_space = absint( $settings[ $space_param . $suffix ] );
					}
				}
			}
		}
		$slides_breakpoints[ 1 ] = array(
			'slidesPerView'  => $slides_show,
			'slidesPerGroup' => $slides_scroll,
			'spaceBetween'   => $slides_space,
		);
		return $slides_breakpoints;
	}

}
