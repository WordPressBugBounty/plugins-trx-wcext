<?php
namespace TrxWcext\Core\Api\Elementor;

use TrxWcext\Plugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

// Define class for Elementor skins, which extends the base skin class provided by Elementor and adds some common functionality for our widgets' skins.
if ( class_exists('\Elementor\Skin_Base') && ! class_exists('BaseSkin') ) {

	abstract class BaseSkin extends \Elementor\Skin_Base {

		// Use ElementorUtils trait for utility methods related to Elementor.
		use ElementorUtils;
	}
}
