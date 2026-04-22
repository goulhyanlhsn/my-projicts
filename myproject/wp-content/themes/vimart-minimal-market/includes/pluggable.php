<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
if ( ! class_exists( 'Vimart_Minimal_Market_Pluggable' ) ) {
	class Vimart_Minimal_Market_Pluggable {
		/**
		 * Variable to hold the initialization state.
		 *
		 * @var  boolean
		 */
		protected static $initialized = false;

		/**
		 * Initialize pluggable functions.
		 *
		 * @return  void
		 */
		public static function initialize() {
			// Do nothing if pluggable functions already initialized.
			if ( self::$initialized ) {
				return;
			}
			add_action( 'after_setup_theme', array( __CLASS__, 'vimart_minimal_market_after_setup_theme' ) );
			add_action( 'widgets_init', array( __CLASS__, 'vimart_minimal_market_register_sidebar_widgets' ) );
			Vimart_Minimal_Market_Render::initialize();
			if ( is_admin() || is_customize_preview() ) {
				Vimart_Minimal_Market_Theme_Option::initialize();
			}
			if ( is_admin() ) {
				Vimart_Minimal_Market_Pluggable_One_Click_Demo_Import::initialize();
				Vimart_Minimal_Market_Plugins_Load::initialize();
				Vimart_Minimal_Market_Meta_Box::initialize();
			}
			if ( class_exists( 'WooCommerce' ) ) {
				Vimart_Minimal_Market_Pluggable_WooCommerce::initialize();
			}
			if ( did_action( 'elementor/loaded' ) ) {
				Vimart_Minimal_Market_Pluggable_Elementor::initialize();
			}
			Vimart_Minimal_Market_Pluggable_Happy_Helpdesk_Support_Ticket_System::initialize();
			self::$initialized = true;
		}

		/**
		 * Setup theme.
		 *
		 * @return  void
		 */
		public static function vimart_minimal_market_after_setup_theme() {
			load_theme_textdomain( 'vimart-minimal-market', VIMART_MINIMAL_MARKET_THEME_DIR . '/languages' );

			add_theme_support( 'wp-block-styles' );
			add_theme_support( 'responsive-embeds' );
			add_theme_support( 'align-wide' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'custom-logo' );
			add_theme_support( 'title-tag' );
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'custom-background' );
			add_theme_support( 'customize-selective-refresh-widgets' );

			// WooCommerce
			add_theme_support( 'woocommerce' );
			add_theme_support( 'wc-product-gallery-lightbox' );
			add_theme_support( 'wc-product-gallery-slider' );
			add_theme_support( 'wc-product-gallery-zoom' );

			// HTML5 support
			add_theme_support( 'html5', array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
			) );

			register_nav_menus( array(
				'primary'       => esc_html__( 'Primary Menu', 'vimart-minimal-market' ),
				'vertical_menu' => esc_html__( 'Vertical Menu', 'vimart-minimal-market' ),
			) );
		}

		public static function vimart_minimal_market_register_sidebar_widgets() {
			$common_args = array(
				'before_widget' => '<div id="%1$s" class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2 class="widgettitle">',
				'after_title'   => '</h2>',
			);
			$sidebars    = array(
				array(
					'name'        => esc_html__( 'Widget Blog', 'vimart-minimal-market' ),
					'id'          => 'widget-area',
					'description' => esc_html__( 'Add widgets here to appear in your blog sidebar.', 'vimart-minimal-market' ),
				),
				array(
					'name'        => esc_html__( 'Widget Shop', 'vimart-minimal-market' ),
					'id'          => 'widget-shop',
					'description' => esc_html__( 'Add widgets here to appear in your shop sidebar.', 'vimart-minimal-market' ),
				),
				array(
					'name'        => esc_html__( 'Widget Product', 'vimart-minimal-market' ),
					'id'          => 'widget-product',
					'description' => esc_html__( 'Add widgets here to appear in your single product sidebar.', 'vimart-minimal-market' ),
				),
				array(
					'name'        => esc_html__( 'Widget Footer 1', 'vimart-minimal-market' ),
					'id'          => 'widget-footer-1',
					'description' => esc_html__( 'Add widgets here to appear in your footer.', 'vimart-minimal-market' ),
				),
				array(
					'name'        => esc_html__( 'Widget Footer 2', 'vimart-minimal-market' ),
					'id'          => 'widget-footer-2',
					'description' => esc_html__( 'Add widgets here to appear in your footer.', 'vimart-minimal-market' ),
				),
				array(
					'name'        => esc_html__( 'Widget Footer 3', 'vimart-minimal-market' ),
					'id'          => 'widget-footer-3',
					'description' => esc_html__( 'Add widgets here to appear in your footer.', 'vimart-minimal-market' ),
				),
				array(
					'name'        => esc_html__( 'Widget Footer 4', 'vimart-minimal-market' ),
					'id'          => 'widget-footer-4',
					'description' => esc_html__( 'Add widgets here to appear in your footer.', 'vimart-minimal-market' ),
				),
			);

			foreach ( $sidebars as $sidebar ) {
				register_sidebar( array_merge( $common_args, $sidebar ) );
			}
		}

	}
}
