<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
if ( ! class_exists( 'Vimart_Minimal_Market_Pluggable_One_Click_Demo_Import' ) ) {
	class Vimart_Minimal_Market_Pluggable_One_Click_Demo_Import {
		/**
		 * Variable to hold the initialization state.
		 *
		 * @var  boolean
		 */
		protected static $initialized = false;

		public static function initialize() {
			// Do nothing if pluggable functions already initialized.
			if ( self::$initialized ) {
				return;
			}
			add_filter( 'vimart_minimal_market_plugins_ocdi', array(
				__CLASS__,
				'vimart_minimal_market_plugins_ocdi'
			) );
			add_filter( 'ocdi/register_plugins', array( __CLASS__, 'vimart_minimal_market_register_plugins' ) );
			add_filter( 'villco_import_demos', array( __CLASS__, 'vimart_minimal_market_import_demos' ) );
			// State that initialization completed.
			self::$initialized = true;
		}

		public static function vimart_minimal_market_plugins_ocdi() {
			return array(
				array(
					'name'     => 'Elementor Website Builder',
					'slug'     => 'elementor',
					'required' => false,
				),
				array(
					'name'     => 'WooCommerce',
					'slug'     => 'woocommerce',
					'required' => false,
				),
			);
		}

		public static function vimart_minimal_market_import_demos() {
			$demos = [
				[
					'import_file_name' => esc_html__( 'Demo', 'vimart-minimal-market' ),
					'demo_path'        => 'https://raw.githubusercontent.com/developer240292/import/main/VIMart-Minimal-Market/',
					'preview_url'      => esc_url( 'https://mini.new2new.com/' ),
				],
			];

			return $demos;
		}

		public static function vimart_minimal_market_register_plugins() {
			return apply_filters( 'vimart_minimal_market_plugins_ocdi', [] );
		}
	}
}