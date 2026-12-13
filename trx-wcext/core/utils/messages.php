<?php
namespace TrxWcext\Core\Utils;

use TrxWcext\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Messages subsystem.
 *
 * Handling plugin's messages for admin and frontend mode
 *
 * @since 1.0
 */
class Messages {

	/**
	 * Options key for the admin mode.
	 *
	 * Options key to store message for the next session in the admin mode.
	 *
	 * @since 1.0
	 * @access private
	 *
	 * @var admin_key
	 */
	private $admin_key = 'trx_wcext_admin_message';

	/**
	 * Message for the admin mode.
	 *
	 * Hold a last message in the admin mode
	 *
	 * @since 1.0
	 * @access private
	 *
	 * @var admin_message
	 */
	private $admin_message = array( 'success' => '', 'error' => '' );

	/**
	 * Options key for the frontend mode.
	 *
	 * Options key to store message for the next session in the frontend mode.
	 *
	 * @since 1.0
	 * @access private
	 *
	 * @var frontend_key
	 */
	private $front_key = 'trx_wcext_front_message';

	/**
	 * Message for the frontend mode.
	 *
	 * Hold a last message in the frontend mode
	 *
	 * @since 1.0
	 * @access private
	 *
	 * @var frontend_message
	 */
	private $front_message = array( 'success' => '', 'error' => '' );

	/**
	 * Whether the dialogs labels have already been localized.
	 *
	 * Guards against localizing the 'TRX_WCEXT_DIALOGS' object more than once
	 * when {@see Messages::enqueue_dialogs()} is called from several places.
	 *
	 * @since 1.0
	 * @access private
	 * @static
	 *
	 * @var bool
	 */
	private static $dialogs_localized = false;


	/**
	 * Class constructor.
	 *
	 * Initializing options.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		add_action( 'trx_wcext_action/hooks', array( $this, 'hooks' ) );
		add_action( 'trx_wcext_action/init', array( $this, 'init' ) );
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
		add_action( 'wp_footer', array( $this, 'show_front_message' ) );
	}


	/**
	 * Init messages
	 *
	 * Prepare message from a previous session
	 *
	 * @hook action 'trx_wcext_action/init'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function init() {
		// Admin message
		if ( is_admin() ) {
			if ( ( $msg = get_option( $this->admin_key ) ) != '' ) {
				$this->set_admin_message( $msg );
				update_option( $this->admin_key, '' );
			}

		// Frontend message
		} else {
			if ( ( $msg = get_option( $this->front_key ) ) != '' ) {
				$this->set_front_message( $msg );
				update_option( $this->front_key, '' );
			}
		}
	}


	/**
	 * Set admin message
	 *
	 * Store message to display in the admin mode
	 *
	 * @param (string)         $msg - text of the message
	 * @param (boolean|string) $type - type of the message (success | error)
	 * @param (boolean)        $next_session - show the message on next page load
	 *
	 * @since 1.0
	 * @access public
	 */
	public function set_admin_message( $msg = false, $type = false, $next_session = false ) {
		if ( $next_session ) {
			$store = array( 'error' => '', 'success' => '' );
			if ( ! empty( $type ) && ! empty( $msg ) ) $store[ $type ] = $msg;
			update_option( $this->admin_key, $store );
		} else if ( ! empty( $msg ) ) {
			if ( empty( $type ) ) {
				$this->admin_message = is_array( $msg ) ? $msg : array( 'error' => '', 'success' => $msg );
			} else {
				$this->admin_message[ $type ] = $msg;
			}
		}
	}


	/**
	 * Get admin message
	 *
	 * Return last message in the admin mode
	 *
	 * @param (boolean|string) $type - type of the message (success | error)
	 *
	 * @since 1.0
	 * @access public
	 */
	public function get_admin_message( $type = false ) {
		return empty( $type ) ? $this->admin_message : $this->admin_message[ $type ];
	}


	/**
	 * Set frontend message
	 *
	 * Store message to display in the frontend mode
	 *
	 * @param (string)  $msg - text of the message
	 * @param (boolean) $type - type of the message (success | error)
	 * @param (boolean) $next_session - show the message on next page load
	 *
	 * @since 1.0
	 * @access public
	 */
	public function set_front_message( $msg = false, $type = false, $next_session = false ) {
		if ( $next_session ) {
			$store = array( 'error' => '', 'success' => '' );
			if ( ! empty( $type ) && ! empty( $msg ) ) $store[ $type ] = $msg;
			update_option( $this->front_key, $store );
		} else if ( ! empty( $msg ) ) {
			if ( empty( $type ) ) {
				$this->front_message = is_array( $msg ) ? $msg : array( 'error' => '', 'success' => $msg );
			} else {
				$this->front_message[ $type ] = $msg;
			}
		}
	}


	/**
	 * Get frontend message
	 *
	 * Return last message in the frontend mode
	 *
	 * @param (boolean|string) $type - type of the message (success | error)
	 *
	 * @since 1.0
	 * @access public
	 */
	public function get_front_message( $type = false ) {
		return empty( $type ) ? $this->front_message : $this->front_message[ $type ];
	}


	/**
	 * Show frontend message
	 *
	 * Display message in the frontend mode
	 *
	 * @hook action 'wp_footer'
	 *
	 * @since 1.0
	 * @access public
	 */
	public function show_front_message() {
		$result = $this->get_front_message();
		if ( ! empty( $result['error'] ) ) {
			?><div class="trx_wcext_message_box trx_wcext_message_box_system trx_wcext_message_box_error">
				<h6 class="trx_wcext_message_box_title"><?php esc_html_e( 'Error!', 'trx-wcext' ); ?></h6>
				<div class="trx_wcext_message_box_text"><?php echo wp_kses_data( $result['error'] ); ?></div>
			</div><?php
		} else if ( ! empty( $result['success'] ) ) {
			?><div class="trx_wcext_message_box trx_wcext_message_box_system trx_wcext_message_box_success">
				<h6 class="trx_wcext_message_box_title"><?php esc_html_e( 'Success!', 'trx-wcext' ); ?></h6>
				<div class="trx_wcext_message_box_text"><?php echo wp_kses_data( $result['success'] ); ?></div>
			</div><?php
		}
	}


	/**
	 * Enqueue the reusable modal dialogs (alert / confirm) helper.
	 *
	 * Registers and enqueues 'assets/js/trx-wcext-dialogs.js' (and makes sure the
	 * plugin stylesheet that holds the '.trx_wcext_dialog' styles is loaded) and
	 * localizes the default titles and button captions into the 'TRX_WCEXT_DIALOGS'
	 * object. Safe to call several times - the script is enqueued once by handle and
	 * the labels are localized only on the first call.
	 *
	 * Use it from any context (admin or frontend) that needs the dialogs, e.g.:
	 *   Messages::enqueue_dialogs();                              // depends on jQuery only
	 *   Messages::enqueue_dialogs( array( 'jquery', 'my-handle' ) );
	 * and then call trx_wcext_alert() / trx_wcext_confirm() in JS.
	 *
	 * @param array $deps  Optional. Script dependencies. Defaults to array( 'jquery' ).
	 *
	 * @since 1.0
	 * @access public
	 * @static
	 */
	public static function enqueue_dialogs( $deps = array( 'jquery' ) ) {
		$plugin = Plugin::instance();

		// The dialog styles live in the main plugin stylesheet. On the frontend it is
		// already enqueued (same handle = no-op); in the admin it is pulled in here.
		wp_enqueue_style(
			'trx-wcext',
			$plugin->files->get_file_url( 'assets/css/trx-wcext.css' ),
			array(),
			null
		);

		wp_enqueue_script(
			'trx-wcext-dialogs',
			$plugin->files->get_file_url( 'assets/js/trx-wcext-dialogs.js' ),
			$deps,
			null,
			true
		);

		if ( ! self::$dialogs_localized ) {
			self::$dialogs_localized = true;
			wp_localize_script( 'trx-wcext-dialogs', 'TRX_WCEXT_DIALOGS', array(
				// Default dialog titles (by message type).
				'title_message' => esc_html__( 'Message', 'trx-wcext' ),
				'title_confirm' => esc_html__( 'Confirmation', 'trx-wcext' ),
				'title_error'   => esc_html__( 'Error', 'trx-wcext' ),
				'title_warning' => esc_html__( 'Warning', 'trx-wcext' ),
				'title_success' => esc_html__( 'Success', 'trx-wcext' ),
				// Default button captions.
				'btn_ok'        => esc_html__( 'OK', 'trx-wcext' ),
				'btn_close'     => esc_html__( 'Close', 'trx-wcext' ),
				'btn_yes'       => esc_html__( 'Yes', 'trx-wcext' ),
				'btn_no'        => esc_html__( 'No', 'trx-wcext' ),
				'btn_cancel'    => esc_html__( 'Cancel', 'trx-wcext' ),
			) );
		}
	}

}
