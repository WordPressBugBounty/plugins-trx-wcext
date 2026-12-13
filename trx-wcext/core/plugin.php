<?php
namespace TrxWcext;

use TrxWcext\Core\Base;
use TrxWcext\Core\Utils\Files;
use TrxWcext\Core\Utils\DbUpdate;
use TrxWcext\Core\Utils\Html;
use TrxWcext\Core\Utils\Messages;
use TrxWcext\Core\Utils\Utils;
use TrxWcext\Core\Api\Elementor\Helper as ElementorHelper;
use TrxWcext\Core\Api\Woocommerce\Helper as WoocommerceHelper;
use TrxWcext\Core\Options\Options;
use TrxWcext\Core\Modules\Manager as ModulesManager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once TRX_WCEXT_DIR . 'core/base.php';

/**
 * Main plugin class.
 *
 * The main plugin handler class is responsible for initializing plugin functionality.
 * The class registers and all the components required to run the plugin.
 *
 * @since 1.0
 */
class Plugin extends Base {

	/**
	 * Holds the object with file system utilities.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @var files
	 */
	public $files;

	/**
	 * Holds the object with database update utilities.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @var dbUpdate
	 */
	public $dbUpdate;

	/**
	 * Holds the options object
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @var options
	 */
	public $options = null;

	/**
	 * Holds the object of the messages subsystem.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @var messages
	 */
	public $messages;

	/**
	 * Holds the object with HTML and CSS utilities.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @var html
	 */
	public $html;

	/**
	 * Holds the object with utilities.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @var utils
	 */
	public $utils;

	/**
	 * Holds the object with Elementor API.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @var elementor
	 */
	public $elementor;

	/**
	 * Holds the object with Woocommerce API.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @var woocommerce
	 */
	public $woocommerce;

	/**
	 * Holds the object of the modules manager.
	 *
	 * @since 1.0
	 * @access public
	 *
	 * @var manager
	 */
	public $manager;

	/**
	 * Holds singleton instance.
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 *
	 * @var instances
	 */
	private static $instance = null;

	/**
	 * Return a plugin instance. Ensures only one instance of the class is loaded or can be loaded.
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 *
	 * @return Instance of the class.
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}


	/**
	 * Initializing plugin.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {

		// Register class autoloader
		$this->register_autoloader();

		// Create plugin's components
		$this->create_components();

		// Load modules and controls after theme setup, when all plugins are loaded and Elementor and Woocommerce are initialized
		add_action( 'after_setup_theme', array( $this, 'load' ), 1 );

		// Add hooks
		add_action( 'after_setup_theme', array( $this, 'hooks' ), 2 );

		// Load plugin options
		add_action( 'after_setup_theme', array( $this, 'load_options' ), 4 );

		// Init plugin's components
		add_action( 'init', array( $this, 'init' ) );

		// Show an admin notice if the required plugins (Elementor and/or WooCommerce) are not active
		add_action( 'admin_notices', array( $this, 'admin_notice_dependencies' ) );
	}

	/**
	 * Create plugin's components.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function create_components() {
		$this->files = new Files();
		$this->dbUpdate = new DbUpdate();
		$this->options = new Options();
		$this->messages = new Messages();
		$this->html = new Html();
		$this->utils = new Utils();
		$this->elementor = new ElementorHelper();
		$this->woocommerce = new WoocommerceHelper();
		$this->manager = new ModulesManager();
	}

	/**
	 * Load Plugin modules and controls.
	 *
	 * @hook action 'after_setup_theme', 1
	 *
	 * @since 1.0
	 * @access public
	 */
	public function load() {

		// Check if Elementor and Woocommerce are active and initialized. If not, do not load the plugin's functionality
		if ( ! $this->elementor->exists() || ! $this->woocommerce->exists() ) {
			return;
		}

		// Fire an action 'trx_wcext_action/load' to load all modules
		do_action( 'trx_wcext_action/load' );
	}

	/**
	 * Add hooks
	 *
	 * @hook action 'after_setup_theme', 2
	 *
	 * @since 1.0
	 * @access public
	 */
	public function hooks() {

		// Check if Elementor and Woocommerce are active and initialized. If not, do not load the plugin's functionality
		if ( ! $this->elementor->exists() || ! $this->woocommerce->exists() ) {
			return;
		}

		// Fire an action 'trx_wcext_action/hooks' to add hooks for all modules
		do_action( 'trx_wcext_action/hooks' );
	}

	/**
	 * Load Plugin options.
	 *
	 * @hook action 'after_setup_theme', 4
	 *
	 * @since 1.0
	 * @access public
	 */
	public function load_options() {

		// Check if Elementor and Woocommerce are active and initialized. If not, do not load the plugin's functionality
		if ( ! $this->elementor->exists() || ! $this->woocommerce->exists() ) {
			return;
		}

		// Fire an action 'trx_wcext_action/load_options' to load all modules
		do_action( 'trx_wcext_action/load_options' );
	}

	/**
	 * Initialize Plugin.
	 *
	 * @hook action 'init'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function init() {

		// Check if Elementor and Woocommerce are active and initialized. If not, do not initialize the plugin's functionality
		if ( ! $this->elementor->exists() || ! $this->woocommerce->exists() ) {
			return;
		}

		// Load frontend scripts and styles for the modules. 
		// If Elementor is in preview mode, load scripts on 'wp_enqueue_scripts' to make them work in the preview.
		// Must be added here (in the init method) to ensure that the object 'elementorFrontend' is created and the method 'is_preview_mode' is available.
		add_action( 'trx_wcext_action/load_scripts', array( $this, 'load_scripts' ), 10, 1 );
		if ( $this->elementor->is_preview_mode() ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'load_scripts' ) );
		}
		// Localize scripts after all modules inited to allow adds filter hooks
		add_action( 'wp_footer', array( $this, 'localize_scripts_front' ) );

		// Fire an action 'trx_wcext_action/init' to init all modules
		do_action( 'trx_wcext_action/init' );
	}


	/**
	 * Show an admin notice if the required plugins (Elementor and/or WooCommerce) are not active.
	 *
	 * The plugin's functionality is impossible without these plugins, so notify the administrator
	 * and offer a quick link to the plugins page to install/activate them.
	 *
	 * @hook action 'admin_notices'
	 *
	 * @since 2.1
	 * @access public
	 */
	public function admin_notice_dependencies() {

		// Only show the notice to users who can manage plugins
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		// Collect the names of the required plugins that are not active
		$missing = array();
		if ( ! $this->elementor->exists() ) {
			$missing[] = '<b>"Elementor"</b>';
		}
		if ( ! $this->woocommerce->exists() ) {
			$missing[] = '<b>"WooCommerce"</b>';
		}

		// All required plugins are active - no notice needed
		if ( empty( $missing ) ) {
			return;
		}

		?><div class="notice notice-error">
			<div style="display:flex;align-items:center;gap:20px;padding:10px 0;">
				<img src="<?php echo esc_url( TRX_WCEXT_URL . 'trx-wcext.png' ); ?>" alt="" style="flex:0 0 auto;width:52px;height:auto;">
				<div>
					<p style="margin:0 0 10px;font-weight:bold;"><?php esc_html_e( 'Plugins Required', 'trx-wcext' ); ?></p>
					<p style="margin:0 0 10px;"><?php
						printf(
							esc_html(
								/* translators: %1$s: this plugin name, %2$s: list of the required plugins */
								_n(
									'The "%1$s" plugin requires the %2$s plugin to be installed and activated. Without it the plugin cannot work.',
									'The "%1$s" plugin requires the %2$s plugins to be installed and activated. Without them the plugin cannot work.',
									count( $missing ),
									'trx-wcext'
								)
							),
							esc_html__( 'ThemeREX eCommerce Extensions for Elementor', 'trx-wcext' ),
							wp_kses_data( implode( ' & ', $missing ) )
						);
					?></p>
					<a class="button button-primary" href="<?php echo esc_url( admin_url( 'plugins.php' ) ); ?>"><?php esc_html_e( 'Go to Plugins', 'trx-wcext' ); ?></a>
				</div>
			</div>
		</div><?php
	}


	/**
	 * Load an frontend mode scripts and styles.
	 *
	 * @hook 'wp_enqueue_scripts'
	 * 
	 * @param string $module  Optional. The module name to load scripts for. If empty, loads all scripts.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function load_scripts( $module = '' ) {
		static $loaded = false;
		if ( $loaded ) return;
		$loaded = true;

		// Register style and script files for the modules. The modules will enqueue them when needed.
		$base_url = Plugin::instance()->files->get_file_url( 'assets/' );
		wp_register_style(  'trx-wcext-product-filters', $base_url . 'css/product-filters.css', array(), null );
		wp_register_script( 'trx-wcext-product-filters', $base_url . 'js/product-filters.js',   array( 'jquery' ), null, true );

		// Font with icons must be loaded before main stylesheet
		wp_enqueue_style(  'trx-wcext-icons', $this->files->get_file_url( 'assets/css/font-icons/css/trx-wcext-icons.css' ), array(), null );
		wp_enqueue_style(  'trx-wcext', $this->files->get_file_url( 'assets/css/trx-wcext.css' ), array(), null );
		wp_enqueue_script( 'trx-wcext-utils',   $this->files->get_file_url( 'assets/js/trx-wcext-utils.js' ), array( 'jquery' ), null, true );
		wp_enqueue_script( 'trx-wcext',   $this->files->get_file_url( 'assets/js/trx-wcext.js' ), array( 'jquery' ), null, true );

		// Reusable modal dialogs (alert / confirm) helper, available to all frontend modules.
		Messages::enqueue_dialogs( array( 'jquery', 'trx-wcext-utils' ) );
	}

	/**
	 * Localize frontend scripts. Fires on wp_footer, after all modules output sent.
	 *
	 * @hook action 'wp_footer'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function localize_scripts_front() {
		wp_localize_script( 'trx-wcext-utils', 'TRX_WCEXT_STORAGE', apply_filters( 'trx_wcext_filter/localize_scripts_front', array(
			// AJAX parameters
			'ajax_url'	=> esc_url( admin_url( 'admin-ajax.php' ) ),
			'ajax_nonce'=> esc_attr( wp_create_nonce( admin_url( 'admin-ajax.php' ) ) ),
			// REST API url
			'rest_url'  => esc_url( get_rest_url() ),
			// User logged in
			'user_logged_in' => is_user_logged_in(),
			// Site base url
			'site_url'	=> esc_url( get_home_url() ),
			// URL for the image placeholder
			'elementor_placeholder_image' => Plugin::instance()->elementor->exists() ? \Elementor\Utils::get_placeholder_image_src() : '',
		) ) );
	}

	/**
	 * Register autoloader.
	 *
	 * Autoloader loads all the classes needed to run the plugin.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function register_autoloader() {
		require_once TRX_WCEXT_DIR . '/core/autoloader.php';
		Autoloader::run();
	}
}

Plugin::instance();
