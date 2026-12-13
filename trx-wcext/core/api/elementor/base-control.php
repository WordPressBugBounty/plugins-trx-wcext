<?php
/**
 * Base Control class
 *
 * @package ThemeREX Woocommerce Extension
 * @since v1.0
 */

namespace TrxWcext\Core\Api\Elementor;

use TrxWcext\Plugin;
use TrxWcext\Core\Api\Elementor\Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Base control
 */
abstract class BaseControl extends Base {

	/**
	 * Control class name
	 * 
	 * @access protected
	 * 
	 * @var string $control_class
	 */
	protected $control_class = '';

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
	 * Constructor.
	 *
	 * Initializing the control base class.
	 */
	public function __construct() {

		parent::__construct();

		// Control class names
		$this->control_class = $this->module_class . 'Control';
	}

	/**
	 * Add hooks
	 *
	 * @hook action 'trx_wcext_action/hooks'
	 *
	 * @access public
	 */
	public function hooks() {

		parent::hooks();

		// Register the control
		if ( defined( 'ELEMENTOR_VERSION' ) && version_compare( ELEMENTOR_VERSION, '3.5.0', '>=' ) ) {
			add_action( 'elementor/controls/register', array( $this, 'register_control' ) );
		} else {
			add_action( 'elementor/controls/controls_registered', array( $this, 'register_control' ) );
		}
		// Enqueue scripts and styles for the Elementor Editor
		add_action( 'elementor/editor/after_enqueue_styles',  array( $this, 'load_styles_editor' ) );
		add_action( 'elementor/editor/after_enqueue_scripts', array( $this, 'load_scripts_editor' ) );
	}

	/**
	 * Get the type of the control
	 *
	 * @return string  The type of the control: control | group
	 
	 */
	abstract public function get_type();
	
	/**
	 * Create and register control
	 * 
	 * @hooked elementor/controls/register
	 * 
	 * @param object $controls_manager  Elementor controls manager
	 */
	public function register_control( $controls_manager) {
		$control_class = "TrxWcext\\Core\\Api\\Elementor\\Controls\\{$this->module_class}\\{$this->control_class}";
		$control_obj   = new $control_class();
		$control_id    = $control_obj->get_type();
		if ( $this->get_type() == 'control' ) {
			// Add a single control
			if ( defined( 'ELEMENTOR_VERSION' ) && version_compare( ELEMENTOR_VERSION, '3.5.0', '>=' ) ) {
				$controls_manager->register( $control_obj );
			} else {
				$controls_manager->register_control( $control_id, $control_obj );
			}
		} else {
			// Add control groups
			$controls_manager->add_group_control( $control_id, $control_obj );
		}

	}

	/**
	 * Enqueue editor styles
	 */
	public function load_styles_editor() {
		if ( $this->assets['css'] ) {
			wp_enqueue_style( 'trx-wcext-elementor-control-' . strtolower( $this->module_slug ), Plugin::instance()->files->get_file_url( TRX_WCEXT_API_ELEMENTOR . 'controls/' . strtolower( $this->module_slug ) . '/assets/css/editor.css' ), array(), null );
		}
	}

	/**
	 * Enqueue editor scripts
	 */
	public function load_scripts_editor() {
		if ( $this->assets['js'] ) {
			wp_enqueue_script( 'trx-wcext-elementor-control-' . strtolower( $this->module_slug ), Plugin::instance()->files->get_file_url( TRX_WCEXT_API_ELEMENTOR . 'controls/' . strtolower( $this->module_slug ) . '/assets/js/editor.js' ), array( 'jquery' ), null, true );
			if ( ! empty( $this->assets['localize'] ) && is_array( $this->assets['localize'] ) ) {
				add_filter( 'trx_wcext_filter/localize_scripts_editor', array( $this, 'localize_scripts_editor' ) );
			}
		}
	}

	/**
	 * Localize editor scripts
	 */
	public function localize_scripts_editor( $vars ) {
		if ( ! empty( $this->assets['localize'] ) && is_array( $this->assets['localize'] ) ) {
			$vars = array_merge( $vars, $this->assets['localize'] );
		}
		return $vars;
	}

}
