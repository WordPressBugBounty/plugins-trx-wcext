<?php
namespace TrxWcext\Core\Modules;

use TrxWcext\Plugin;


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

abstract class Base {

	/**
	 * Slug of the module
	 *
	 * @access protected
	 *
	 * @var module_slug
	 */
	protected $module_slug = '';

	/**
	 * Class of the module
	 *
	 * @access protected
	 *
	 * @var module_class
	 */
	protected $module_class = '';

	/**
	 * Components of the module
	 * 
	 * @access protected
	 * 
	 * @var components
	 */
	private $components = array();

	/**
	 * Class constructor.
	 *
	 * Initializing module.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		// Get the module class and slug from the class name
		$class = explode( '\\', get_class( $this ) );
		$this->module_class = end( $class );
		$this->module_slug  = strtolower(
				preg_replace(
					[ '/([a-z])([A-Z])/', '/_/', '/\\\/' ],
					[ '$1-$2', '-', DIRECTORY_SEPARATOR ],
					$this->module_class
				)
			);
		// Load assets and init the module
		add_action( 'trx_wcext_action/load',  array( $this, 'load' ), 2 );	// Priority 2 is used to allow module adds own handler for this action with priority > 2
		add_action( 'trx_wcext_action/hooks', array( $this, 'hooks' ) );
		add_action( 'trx_wcext_action/init',  array( $this, 'init' ) );
	}

	/**
	 * Load modules
	 *
	 * Create instance of modules
	 *
	 * @hook action 'trx_wcext_action/load', 2
	 *
	 * @since 1.0
	 * @access public
	 */
	public function load() {
	}


	/**
	 * Add hooks
	 *
	 * Register hooks for actions and filters
	 *
	 * @hook action 'trx_wcext_action/hooks'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function hooks() {
	}


	/**
	 * Init module
	 *
	 * Do init actions of the module
	 *
	 * @hook action 'trx_wcext_action/init'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function init() {
	}


	/**
	 * Get option.
	 *
	 * Return option value by name ( a shorthand for Plugin->options->get_option() ).
	 *
	 * @since 1.0
	 * @access protected
	 */
	protected function get_option( $name, $defa = '', $strict_mode = true ) {
		return Plugin::instance()->options->get_option( $name, $defa, $strict_mode );
	}


	/**
	 * Check if option name exists
	 *
	 * Return true if an option with specified name exists.
	 * ( a shorthand for Plugin->options->check_option() ).
	 *
	 * @since 1.0
	 * @access protected
	 */
	protected function check_option( $name ) {
		return Plugin::instance()->options->check_option( $name );
	}


	/**
	 * Add inline CSS to the page.
	 *
	 * Add inline CSS to the footer of the page ( a shorthand for Plugin->html->add_inline_css() ).
	 *
	 * @since 1.0
	 * @access protected
	 */
	protected function add_inline_css( $css, $suffix='' ) {
		return Plugin::instance()->html->add_inline_css( $css, $suffix );
	}

	/**
	 * Add new component to the current module.
	 *
	 * @param string $id       Component ID.
	 * @param mixed  $instance An instance of the component.
	 * 
	 * @access public
	 */
	public function add_component( $id, $instance ) {
		$this->components[ $id ] = $instance;
	}

	/**
	 * Retrieve the module components.
	 * 
	 * @return array  An array of the module components.
	 * 
	 * @access public
	 */
	public function get_components() {
		return $this->components;
	}

	/**
	 * Retrieve the module component.
	 *
	 * @param string $id Component ID.
	 *
	 * @return mixed An instance of the component, or `false` if the component doesn't exist.
	 * 
	 * @access public
	 */
	public function get_component( $id ) {
		if ( isset( $this->components[ $id ] ) ) {
			return $this->components[ $id ];
		}
		return false;
	}

}
