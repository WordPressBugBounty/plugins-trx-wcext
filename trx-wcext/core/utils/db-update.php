<?php
namespace TrxWcext\Core\Utils;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bulk updates DB data after the plugin's update
 *
 * @since 1.0
 */
class DbUpdate {

	// Limit the number of records to process in one step while DB update
	var $db_update_limit = 100;
	
	// Timeout to next DB update allowed (in seconds)
	var $db_update_timeout = 600;

	/**
	 * Class constructor.
	 *
	 * Initializing class properties.
	 *
	 * @since 1.0
	 * @access public
	 */
	public function __construct() {
		// The number of records to process in one step while DB update
		$GLOBALS['trx_wcext_db_update_state'] = false;
	}
	
	/**
	 * Get the current DB update state for the specified process
	 * 
	 * @param string $key - the key of the process
	 * 
	 * @return mixed - the current state of the process: false - not started, integer - the number of records processed ( if 0 - the process is finished )
	 */
	function get_state( $key ) {
		global $trx_wcext_db_update_state;
		if ( $trx_wcext_db_update_state === false ) {
			$this->load_state();
		}
		return isset( $trx_wcext_db_update_state[ $key ] ) ? $trx_wcext_db_update_state[ $key ] : false;
	}
	
	/**
	 * Set the current DB update state for the specified process
	 */
	function set_state( $key, $value ) {
		global $trx_wcext_db_update_state;
		if ( ! isset( $trx_wcext_db_update_state[ $key ] ) || $trx_wcext_db_update_state[ $key ] !== $value ) {
			$trx_wcext_db_update_state[ $key ] = $value;
			$this->save_state();
		}
	}
	
	/**
	 * Get the DB update limit
	 * 
	 * @return int - the number of records to process in one step while DB update
	 */
	function get_limit() {
		return apply_filters( 'trx_wcext_filter/db_update_limit', $this->db_update_limit );
	}
	
	/**
	 * Load the current DB update state from DB - its array with separate entries for each update process
	 */
	function load_state() {
		global $trx_wcext_db_update_state;
		if ( $trx_wcext_db_update_state === false ) {
			$trx_wcext_db_update_state = get_option( 'trx_wcext_db_update_state', array() );
			if ( ! is_array( $trx_wcext_db_update_state ) || empty( $trx_wcext_db_update_state['_expired'] ) || $trx_wcext_db_update_state['_expired'] < time() ) {
				$trx_wcext_db_update_state = array();
			}
		}
	}
	
	/**
	 * Save the current DB update state before the current PHP script ends
	 */
	function save_state() {
		global $trx_wcext_db_update_state;
		$trx_wcext_db_update_state['_expired'] = time() + $this->db_update_timeout;
		update_option( 'trx_wcext_db_update_state', $trx_wcext_db_update_state );
	}
}
