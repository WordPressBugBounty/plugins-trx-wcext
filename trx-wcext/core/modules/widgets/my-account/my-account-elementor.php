<?php
namespace TrxWcext\Core\Modules\Widgets\MyAccount;

use TrxWcext\Core\Modules\BaseElementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class MyAccountElementor extends BaseElementor {

	/**
	 * Widget type of the My Account widget (see MyAccountElementorWidget::get_name()).
	 */
	const WIDGET_TYPE = 'trx-wcext-my-account';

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

		// Priority 20: after WooCommerce has done its own account redirects (login, logout, etc.)
		add_action( 'template_redirect', array( $this, 'redirect_from_hidden_tab' ), 20 );
	}

	/**
	 * Redirect from a tab that is hidden in the widget settings to the first visible one.
	 *
	 * The "Dashboard" tab corresponds to the base My Account URL, so hiding it (as well as
	 * any other tab) leaves the content of a tab that is not present in the navigation on
	 * the screen. To keep the navigation and the content in sync, such a request is
	 * redirected to the first tab that is still visible.
	 *
	 * Only the endpoints that have their own menu item are checked: the secondary ones
	 * (view-order, add-payment-method, lost-password, etc.) are always left untouched.
	 *
	 * @hook action 'template_redirect', 20
	 *
	 * @since 1.0
	 * @access public
	 */
	public function redirect_from_hidden_tab() {

		if ( is_admin() || wp_doing_ajax() || ! is_user_logged_in() ) {
			return;
		}

		if ( ! function_exists( 'is_account_page' ) || ! is_account_page() || ! function_exists( 'is_wc_endpoint_url' ) ) {
			return;
		}

		// No redirects while the page is being built in Elementor.
		if ( $this->is_edit_mode() || $this->is_preview_mode() ) {
			return;
		}

		$widget = $this->get_account_widget_instance();
		if ( ! $widget || ! method_exists( $widget, 'filter_account_menu_items' ) ) {
			return;
		}

		// The full menu (WooCommerce endpoints + the tabs added by the Wishlist / Compare
		// modules), i.e. the same list the widget receives while rendering the navigation.
		$items = wc_get_account_menu_items();
		if ( empty( $items ) ) {
			return;
		}

		$current = '';
		foreach ( array_keys( $items ) as $key ) {
			if ( 'dashboard' !== $key && is_wc_endpoint_url( $key ) ) {
				$current = $key;
				break;
			}
		}

		if ( '' === $current ) {
			// Some other endpoint is requested (view-order, add-payment-method, etc.) - skip it,
			// only the base My Account URL is treated as the "Dashboard" tab.
			if ( is_wc_endpoint_url() ) {
				return;
			}
			$current = 'dashboard';
		}

		// Apply the widget settings (titles, order, hidden tabs) to the menu.
		$visible = $widget->filter_account_menu_items( $items );

		if ( ! is_array( $visible ) || isset( $visible[ $current ] ) ) {
			return;
		}

		// The first visible tab, except "Log out" - redirecting to it would log the user out.
		$target = '';
		foreach ( array_keys( $visible ) as $key ) {
			if ( 'customer-logout' !== $key ) {
				$target = $key;
				break;
			}
		}

		if ( '' === $target ) {
			return;
		}

		$url = wc_get_account_endpoint_url( $target );
		if ( empty( $url ) ) {
			return;
		}

		wp_safe_redirect( $url );
		exit;
	}

	/**
	 * Get the My Account widget instance that renders the current account page.
	 *
	 * The page content is taken either from the woo-template selected for the My Account
	 * page in the plugin options, or from the My Account page itself when it's built with
	 * Elementor. The instance is created from the stored element data, so
	 * `get_settings_for_display()` returns the settings with all the control defaults.
	 *
	 * @return \Elementor\Element_Base|null
	 *
	 * @since 1.0
	 * @access private
	 */
	private function get_account_widget_instance() {

		if ( ! class_exists( '\\Elementor\\Plugin' ) ) {
			return null;
		}

		$post_ids = array();

		// A woo-template configured for the My Account page (if any).
		$template_id = (int) apply_filters( 'trx_wcext_filter/woocommerce_singleton_template_id', 0 );
		if ( $template_id > 0 ) {
			$post_ids[] = $template_id;
		}

		// The My Account page itself, when the widget is placed on it directly.
		if ( function_exists( 'wc_get_page_id' ) ) {
			$page_id = (int) wc_get_page_id( 'myaccount' );
			if ( $page_id > 0 ) {
				$post_ids[] = $page_id;
			}
		}

		foreach ( array_unique( $post_ids ) as $post_id ) {
			$document = \Elementor\Plugin::instance()->documents->get( $post_id );
			if ( ! $document || ! $document->is_built_with_elementor() ) {
				continue;
			}
			$widget_data = $this->find_widget_recursive( $document->get_elements_data(), self::WIDGET_TYPE );
			if ( ! empty( $widget_data ) ) {
				return \Elementor\Plugin::instance()->elements_manager->create_element_instance( $widget_data );
			}
		}

		return null;
	}

	/**
	 * Find the first widget of the specified type in the Elementor elements tree.
	 *
	 * @param array  $elements     Elementor elements data.
	 * @param string $widget_type  Widget type to search for.
	 *
	 * @return array|false  Element data or false if not found.
	 *
	 * @since 1.0
	 * @access private
	 */
	private function find_widget_recursive( $elements, $widget_type ) {

		if ( ! is_array( $elements ) ) {
			return false;
		}

		foreach ( $elements as $element ) {
			if ( ! empty( $element['widgetType'] ) && $widget_type === $element['widgetType'] ) {
				return $element;
			}
			if ( ! empty( $element['elements'] ) ) {
				$found = $this->find_widget_recursive( $element['elements'], $widget_type );
				if ( ! empty( $found ) ) {
					return $found;
				}
			}
		}

		return false;
	}
}
