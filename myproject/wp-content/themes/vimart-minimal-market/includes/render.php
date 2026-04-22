<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
if ( ! class_exists( 'Vimart_Minimal_Market_Render' ) ) {
	class Vimart_Minimal_Market_Render {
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

			add_action( 'wp_enqueue_scripts', array( __CLASS__, 'vimart_minimal_market_scripts' ) );
			add_action( 'wp_enqueue_scripts', array( __CLASS__, 'vimart_minimal_market_inline_css' ), 99 );

			// State that initialization completed.
			self::$initialized = true;
		}

		public static function vimart_minimal_market_fonts_google() {
			$font_families = array(
				'Roboto:wght@100..900',
				'Open+Sans:wght@300..800',
				'Montserrat:wght@100..900',
				'Poppins:wght@300;400;500;600;700',
			);

			$font_families_str = '';
			foreach ( $font_families as $index => $font_family ) {
				$font_families_str .= ( $index === 0 ? 'family=' : '&family=' ) . $font_family;
			}

			$query_args = $font_families_str;

			if ( ! empty( $settings ) ) {
				$query_args .= '&subset=' . implode( ',', $settings );
			}

			$fonts_url = 'https://fonts.googleapis.com/css2?' . $query_args;

			return esc_url_raw( $fonts_url );
		}

		// Enqueue Frontend
		public static function vimart_minimal_market_scripts() {
			wp_dequeue_style( 'woocommerce_prettyPhoto_css' );
			/* Theme stylesheet. */
			wp_enqueue_style( 'vimart-minimal-market-fonts', self::vimart_minimal_market_fonts_google(), array(), null );
			wp_enqueue_style( 'bootstrap-grid', VIMART_MINIMAL_MARKET_THEME_URI . '/assets/css/bootstrap-grid.min.css', array(), '5.2.3' );
			wp_enqueue_style( 'bootstrap-reboot', VIMART_MINIMAL_MARKET_THEME_URI . '/assets/css/bootstrap-reboot.min.css', array(), '5.2.3' );
			wp_enqueue_style( 'swiper-bundle', VIMART_MINIMAL_MARKET_THEME_URI . '/assets/css/swiper-bundle.min.css', array(), '11.0.5' );
			wp_enqueue_style( 'font-awesome', VIMART_MINIMAL_MARKET_THEME_URI . '/assets/css/font-awesome.min.css', array(), '4.7.0' );
			wp_enqueue_style( 'vimart-minimal-market-style', VIMART_MINIMAL_MARKET_THEME_URI . '/assets/css/style.css', array(), VIMART_MINIMAL_MARKET_VERSION, 'all' );
			if ( class_exists( 'HappyHelpDesk\HappyHelpDesk' ) ) {
				wp_enqueue_style( 'vimart-minimal-market-happy-helpdesk-support-ticket-system', VIMART_MINIMAL_MARKET_THEME_URI . '/assets/css/pluggable/happy-helpdesk-support-ticket-system.min.css', array(), VIMART_MINIMAL_MARKET_VERSION, 'all' );
			}
			if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
				wp_enqueue_script( 'comment-reply' );
			}
			if ( ! is_admin() ) {
				wp_dequeue_style( 'woocommerce_admin_styles' );
			}
			wp_enqueue_script( 'swiper-bundle', VIMART_MINIMAL_MARKET_THEME_URI . '/assets/js/swiper-bundle.min.js', array( 'jquery' ), '11.0.5', true );
			wp_enqueue_script( 'vimart-minimal-market-frontend', VIMART_MINIMAL_MARKET_THEME_URI . '/assets/js/frontend.min.js', array( 'jquery' ), VIMART_MINIMAL_MARKET_VERSION, true );
		}

		public static function vimart_minimal_market_inline_css() {
			$css                      = '';
			$elements                 = array( 'body', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' );
			$main_color               = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_main_color', '#F5C000' );
			$header_logo_width        = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_header_logo_width', 150 );
			$header_logo_mobile_width = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_header_logo_mobile_width', 100 );
			$footer_logo_width        = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_footer_logo_width', 150 );
			$footer_logo_mobile_width = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_footer_logo_mobile_width', 100 );
			$enable_shop_fullwidth    = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_enable_shop_fullwidth' );
			$enable_product_fullwidth = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_enable_product_fullwidth' );
			foreach ( $elements as $el ) {
				$font_family = Vimart_Minimal_Market::vimart_minimal_market_get_option( "vimart_minimal_{$el}_font_family", '' );
				$font_size   = Vimart_Minimal_Market::vimart_minimal_market_get_option( "vimart_minimal_{$el}_font_size", '' );
				$line_height = Vimart_Minimal_Market::vimart_minimal_market_get_option( "vimart_minimal_{$el}_line_height", '' );
				$color       = Vimart_Minimal_Market::vimart_minimal_market_get_option( "vimart_minimal_{$el}_color", '' );

				$style = '';

				if ( $font_family ) {
					$style .= "font-family: " . esc_attr( $font_family ) . ", sans-serif;";
				}

				if ( $font_size ) {
					$style .= "font-size: " . esc_attr( $font_size ) . "px;";
				}

				if ( $line_height ) {
					$style .= "line-height: " . esc_attr( $line_height ) . ";";
				}

				if ( $color ) {
					$style .= "color: " . esc_attr( $color ) . ";";
				}

				if ( $style ) {
					$css .= "{$el} { {$style} }";
				}
			}
			$css .= '
			:root {
			    --vimart-minimal-market-main-color: ' . esc_attr( $main_color ) . ';
			}
			';
			if ( ! empty( $header_logo_width ) ) {
				$css .= '
				.header-desktop .header-logo img {
					width: ' . esc_attr( $header_logo_width ) . 'px;
				}
				';
			}
			if ( ! empty( $header_logo_mobile_width ) ) {
				$css .= '
				.header-mobile .header-logo img {
					width: ' . esc_attr( $header_logo_mobile_width ) . 'px;
				}
				';
			}
			if ( ! empty( $footer_logo_width ) ) {
				$css .= '
				.footer .footer-logo img {
					width: ' . esc_attr( $footer_logo_width ) . 'px;
				}
				';
			}
			if ( ! empty( $footer_logo_mobile_width ) ) {
				$css .= '
				@media(max-width:767px) {
					.footer .footer-logo img {
						width: ' . esc_attr( $footer_logo_mobile_width ) . 'px;
					}
				}
				';
			}
			if ( ! empty( $enable_shop_fullwidth ) ) {
				$css .= '
				.woocommerce-page.archive .container {
					max-width: 100%;
				}
				';
			}
			if ( ! empty( $enable_product_fullwidth ) ) {
				$css .= '
				.woocommerce-page.single-product .container {
					max-width: 100%;
				}
				';
			}
			$content = preg_replace( '/\s+/', ' ', $css );
			wp_add_inline_style( 'vimart-minimal-market-style', $content );
		}
	}
}
