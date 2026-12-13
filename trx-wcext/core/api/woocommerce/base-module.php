<?php
namespace TrxWcext\Core\Api\Woocommerce;

use TrxWcext\Plugin;


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

abstract class BaseModule extends Base {

	/**
	 * Assets to load. Set true to load css/js files from the module folder 'assets' subfolder
	 * 
	 * @access protected
	 * 
	 * @var array $assets
	 */
	protected $assets = array(
		'css' => false,
		'js'  => false,
		'localize' => array(),
	);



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
		if ( Plugin::instance()->elementor->is_preview_mode() ) {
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
				wp_enqueue_style( 'trx-wcext-woocommerce-' . $this->module_slug, Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/' . $this->module_slug . '/assets/css/' . $this->module_slug . '.css' ), array(), null );
			}
			if ( $this->assets['js'] ) {
				wp_enqueue_script( 'trx-wcext-woocommerce-' . $this->module_slug . '-' . $this->builder, Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/' . $this->module_slug . '/assets/js/' . $this->module_slug . '.js' ), array('jquery'), null, true );
				if ( ! empty( $this->assets['localize'] ) && is_array( $this->assets['localize'] ) ) {
					add_filter( 'trx_wcext_filter/localize_scripts_front', array( $this, 'localize_scripts_front' ) );
				}
			}
			if ( ! empty( $this->assets['lib']['css'] ) && is_array( $this->assets['lib']['css'] ) ) {
				foreach ( $this->assets['lib']['css'] as $handle => $params ) {
					if ( empty( $params['src'] ) ) {
						wp_enqueue_style( $handle );
					} else {
						wp_enqueue_style( $handle, Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/' . $this->module_slug . ( substr( $params['src'], 0, 3 ) == '../' ? '/' : '/assets/css/' ) . '.css' ), array(), null );
					}
				}
			}
			if ( ! empty( $this->assets['lib']['js'] ) && is_array( $this->assets['lib']['js'] ) ) {
				foreach ( $this->assets['lib']['js'] as $handle => $params ) {
					if ( empty( $params['src'] ) ) {
						wp_enqueue_script( $handle );
					} else {
						wp_enqueue_script( $handle, Plugin::instance()->files->get_file_url( TRX_WCEXT_API_WOOCOMMERCE . 'modules/' . $this->module_slug . ( substr( $params['src'], 0, 3 ) == '../' ? '/' : '/assets/js/' ) . $params['src'] . '.js' ), array('jquery'), null, true );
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

}
