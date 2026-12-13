<?php
namespace TrxWcext\Core\Modules;

use TrxWcext\Plugin;
use TrxWcext\Core\Modules\Base;


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

abstract class BaseElementor extends Base {

	// Use ElementorUtils trait for utility methods related to Elementor.
	use \TrxWcext\Core\Api\Elementor\ElementorUtils;

	/**
	 * Builder support
	 * 
	 * @access protected
	 * 
	 * @var string $builder
	 */
	protected $builder = 'elementor';

	/**
	 * Base class of the widgets in the module
	 *
	 * @access protected
	 *
	 * @var widget_class
	 */
	protected $widget_class = '';

	/**
	 * Widgets to register for Elementor in the module. Must be without the module class name, only the suffix:
	 * - if the module has no widgets - override with an empty array or false
	 * - if the module has one widget - leave this property as is ( default value ) or set to array( 'Widget' )
	 *   and place class CartElementorWidget in the module folder in file {module-slug}-elementor-widget.php
	 * - if the module has more then one widget - set to array of widget class name suffixes, e.g. array( 'WidgetModern', 'WidgetLegacy' )
	 *   and place classes CartElementorWidgetModern and CartElementorWidgetLegacy in the module folder in files
	 *   {module-slug}-elementor-widget-modern.php and {module-slug}-elementor-widget-legacy.php
	 *
	 * @access protected
	 *
	 * @var array $widgets
	 */
	protected $widgets = array( 'Widget' );

	/**
	 * Assets to load. Set true to load css/js files from the module folder 'assets' subfolder
	 * 
	 * @access protected
	 * 
	 * @var array $assets
	 */
	protected $assets = array(
		'css' => true,
		'js'  => true,
		'localize' => array(),
	);

	/**
	 * Editor assets to load. Set true to load css/js files from the module folder 'assets' subfolder
	 * 
	 * @access protected
	 * 
	 * @var array $editor_assets
	 */
	protected $editor_assets = array(
		'css' => false,
		'js'  => false,
	);

	/**
	 * Class constructor.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {

		parent::__construct();

		$this->widget_class = $this->module_class;

		// Remove the suffix 'Elementor' from the module class name and a suffix '-elementor' from the module slug
		$this->module_class = preg_replace( '/Elementor$/', '', $this->module_class );
		$this->module_slug  = preg_replace( '/-elementor$/', '', $this->module_slug );

		add_action( 'trx_wcext_action/load', array( $this, 'load' ), 3 );	// Priority 3 is used to allow module adds own handler for this action with priority > 3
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

		parent::hooks();

		// Register widgets for Elementor
		if ( defined( 'ELEMENTOR_VERSION' ) && version_compare( ELEMENTOR_VERSION, '3.5.0', '>=' ) ) {
			add_action( 'elementor/widgets/register', array( $this, 'register' ) );
		} else {
			add_action( 'elementor/widgets/widgets_registered', array( $this, 'register' ) );
		}
	}


	/**
	 * Initialize the module
	 *
	 * @hook action 'trx_wcext_action/init'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function init() {

		parent::init();

		// Load frontend scripts and styles for the modules. 
		// If Elementor is in preview mode, load scripts on 'wp_enqueue_scripts' to make them work in the preview.
		// Must be added here (in the init method) to ensure that the object 'elementorFrontend' is created and the method 'is_preview_mode' is available.
		add_action( 'trx_wcext_action/load_scripts', array( $this, 'load_scripts' ), 10, 2 );
		if ( $this->is_preview_mode() ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'load_scripts' ) );
		}
	}


	/**
	 * Load scripts and styles
	 *
	 * Enqueue module-specific scripts and styles
	 *
	 * @hook action 'wp_enqueue_scripts'
	 * @hook action 'trx_wcext_action/load_scripts'
	 * 
	 * @param string $module  Module name to load scripts for
	 * @param string $type    Type of scripts to load
	 *
	 * @since 1.0
	 * @access public
	 */
	public function load_scripts( $module = '', $type = 'all' ) {
		if ( current_action() == 'wp_enqueue_scripts' || $module == $this->module_slug ) {
			if ( $this->assets['css'] ) {
				wp_enqueue_style( 'trx-wcext-' . $this->module_slug . '-' . $this->builder, Plugin::instance()->files->get_file_url( TRX_WCEXT_MODULES . 'widgets/' . $this->module_slug . '/assets/css/' . $this->module_slug . '-' . $this->builder . '.css' ), array(), null );
			}
			if ( $this->assets['js'] ) {
				wp_enqueue_script( 'trx-wcext-' . $this->module_slug . '-' . $this->builder, Plugin::instance()->files->get_file_url( TRX_WCEXT_MODULES . 'widgets/' . $this->module_slug . '/assets/js/' . $this->module_slug . '-' . $this->builder . '.js' ), array('jquery'), null, true );
				if ( ! empty( $this->assets['localize'] ) && is_array( $this->assets['localize'] ) ) {
					add_filter( 'trx_wcext_filter/localize_scripts_front', array( $this, 'localize_scripts_front' ) );
				}
			}
			if ( ! empty( $this->assets['lib']['css'] ) && is_array( $this->assets['lib']['css'] ) ) {
				foreach ( $this->assets['lib']['css'] as $handle => $params ) {
					if ( empty( $params['src'] ) ) {
						wp_enqueue_style( $handle );
					} else {
						wp_enqueue_style(
							$handle, 
							substr( $params['src'], 0, 4 ) == 'http'
								? $params['src']
								: Plugin::instance()->files->get_file_url( TRX_WCEXT_MODULES . 'widgets/' . $this->module_slug . ( substr( $params['src'], 0, 3 ) == '../' ? '/' : '/assets/css/' ) . $params['src'] . ( substr( $params['src'], -4 ) != '.css' ? '.css' : '' ) ),
							array(),
							null
						);
					}
				}
			}
			if ( ! empty( $this->assets['lib']['js'] ) && is_array( $this->assets['lib']['js'] ) ) {
				foreach ( $this->assets['lib']['js'] as $handle => $params ) {
					if ( empty( $params['src'] ) ) {
						wp_enqueue_script( $handle );
					} else {
						wp_enqueue_script(
							$handle,
							substr( $params['src'], 0, 4 ) == 'http'
								? $params['src']
								: Plugin::instance()->files->get_file_url( TRX_WCEXT_MODULES . 'widgets/' . $this->module_slug . ( substr( $params['src'], 0, 3 ) == '../' ? '/' : '/assets/js/' ) . $params['src'] . ( substr( $params['src'], -3 ) != '.js' ? '.js' : '' ) ),
							array('jquery'),
							null,
							true
						);
					}
				}
			}
		}
	}


	/**
	 * Localize scripts
	 *
	 * Add module-specific data to be localized to JavaScript
	 *
	 * @hook filter 'trx_wcext_filter/localize_scripts_front'
	 * 
	 * @param string $module  Module name to load scripts for
	 * @param string $type    Type of scripts to load
	 *
	 * @since 1.0
	 * @access public
	 */
	public function localize_scripts_front( $vars ) {
		if ( ! empty( $this->assets['localize'] ) && is_array( $this->assets['localize'] ) ) {
			$vars = array_merge( $vars, $this->assets['localize'] );
		}
		return $vars;
	}

	/**
	 * Register a widget(s) for Elementor
	 *
	 * @hook action 'elementor/widgets/register'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function register() {
		if ( is_array( $this->widgets ) && count( $this->widgets ) > 0 ) {
			foreach ( $this->widgets as $widget ) {
				$widget_class = __NAMESPACE__ . '\\Widgets\\' . $this->module_class . '\\' . $this->widget_class . $widget;
				if ( class_exists( $widget_class ) ) {
					$this->register_widget( new $widget_class() );
				}
			}
		}
	}

	/**
	 * Register a widget for Elementor
	 *
	 * @hook action 'elementor/widgets/register'
	 *
	 * @since 1.0
	 * @access protected
	 */
	protected function register_widget( $widget ) {
		if ( method_exists( \Elementor\Plugin::instance()->widgets_manager, 'register' ) ) {
			\Elementor\Plugin::instance()->widgets_manager->register( $widget );
		} else {
			\Elementor\Plugin::instance()->widgets_manager->register_widget_type( $widget );
		}
	}

}
