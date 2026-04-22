<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! class_exists( 'Vimart_Minimal_Market_Pluggable_Elementor' ) ) {
	class Vimart_Minimal_Market_Pluggable_Elementor {

		protected static $prefix = 'Vimart_Minimal_Market_';
		protected static $initialized = false;

		public static function initialize() {
			// Do nothing if pluggable functions already initialized.
			if ( self::$initialized ) {
				return;
			}
			add_action( 'elementor/elements/categories_registered', array( __CLASS__, 'vimart_minimal_market_categories_registered' ) );
			add_action( 'elementor/widgets/register', array( __CLASS__, 'vimart_minimal_market_register_widgets' ) );
			// State that initialization completed.
			self::$initialized = true;
		}

		public static function vimart_minimal_market_register_widgets() {
			if ( class_exists( 'WooCommerce' ) ) {
				\Elementor\Plugin::instance()->widgets_manager->register( new Vimart_Minimal_Market_Elementor_Category() );
			}
		}

		public static function vimart_minimal_market_categories_registered( $elements_manager ) {
			$elements_manager->add_category(
				'vimart_minimal_market',
				[
					'title' => esc_html__( 'Vimart Minimal Market', 'vimart-minimal-market' ),
				]
			);
		}
	}
}