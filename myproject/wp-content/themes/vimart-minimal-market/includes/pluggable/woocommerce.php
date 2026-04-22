<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
if ( ! class_exists( 'Vimart_Minimal_Market_Pluggable_WooCommerce' ) ) {
	class Vimart_Minimal_Market_Pluggable_WooCommerce {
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
			add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
			add_filter( 'woocommerce_show_page_title', '__return_false' );
			//HOOK MINI CART
			add_filter( 'woocommerce_add_to_cart_fragments', array(
				__CLASS__,
				'vimart_minimal_market_cart_link_fragment'
			) );
			add_action( 'vimart_minimal_market_header_mini_cart', array(
				__CLASS__,
				'vimart_minimal_market_header_mini_cart'
			) );
			//WRAPPER CONTENT
			remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
			remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );
			remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
			remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
			add_action( 'woocommerce_before_main_content', array(
				__CLASS__,
				'vimart_minimal_market_before_main_content'
			), 10 );
			add_action( 'woocommerce_before_main_content', array(
				__CLASS__,
				'vimart_minimal_market_before_loop_content'
			), 50 );
			add_action( 'woocommerce_after_main_content', array(
				__CLASS__,
				'vimart_minimal_market_after_loop_content'
			), 50 );
			add_action( 'woocommerce_sidebar', array( __CLASS__, 'vimart_minimal_market_sidebar' ), 10 );
			add_action( 'woocommerce_sidebar', array( __CLASS__, 'vimart_minimal_market_after_main_content' ), 100 );
			add_action( 'woocommerce_before_main_content', 'woocommerce_product_archive_description', 60 );
			//SHOP SINGLE
			add_action( 'woocommerce_before_single_product_summary', array(
				__CLASS__,
				'vimart_minimal_market_before_main_content_left'
			), 5 );
			add_action( 'woocommerce_before_single_product_summary', array(
				__CLASS__,
				'vimart_minimal_market_after_main_content_left'
			), 50 );
			add_action( 'woocommerce_after_single_product_summary', array(
				__CLASS__,
				'vimart_minimal_market_after_single_product_summary_1'
			), 5 );
			add_action( 'woocommerce_after_single_product_summary', array(
				__CLASS__,
				'vimart_minimal_market_after_single_product_summary_2'
			), 10 );
			add_action( 'woocommerce_product_meta_end', array(
				__CLASS__,
				'vimart_minimal_market_single_product_share_button'
			), 1 );
			add_filter( 'woocommerce_single_product_image_thumbnail_html', array(
				__CLASS__,
				'vimart_minimal_market_single_product_image_thumbnail_html'
			), 10, 2 );
			//SHOP CONTROL
			add_action( 'init', array( __CLASS__, 'vimart_minimal_market_product_per_page_request' ) );
			add_action( 'vimart_minimal_market_control_before_content', array(
				__CLASS__,
				'vimart_minimal_market_shop_filter_button'
			), 10 );
			add_action( 'vimart_minimal_market_control_before_content', array(
				__CLASS__,
				'vimart_minimal_market_product_per_page_tmp'
			), 15 );
			add_action( 'vimart_minimal_market_control_before_content', 'woocommerce_catalog_ordering', 20 );
			add_action( 'vimart_minimal_market_control_after_content', array(
				__CLASS__,
				'vimart_minimal_market_custom_pagination'
			), 10 );
			remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
			remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
			remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination', 10 );
			add_action( 'woocommerce_before_shop_loop', array(
				__CLASS__,
				'vimart_minimal_market_shop_categories'
			), 15 );
			add_action( 'woocommerce_before_shop_loop', array(
				__CLASS__,
				'vimart_minimal_market_before_shop_control'
			), 20 );
			add_action( 'woocommerce_after_shop_loop', array(
				__CLASS__,
				'vimart_minimal_market_after_shop_control'
			), 50 );
			//CUSTOM PRODUCT POST PER PAGE
			add_filter( 'loop_shop_per_page', array( __CLASS__, 'vimart_minimal_market_loop_shop_per_page' ), 20 );
			//CUSTOM PRODUCT NAME
			remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
			add_action( 'woocommerce_shop_loop_item_title', array(
				__CLASS__,
				'vimart_minimal_market_template_loop_product_title'
			), 30 );
			//PRODUCT THUMBNAIL
			remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
			add_action( 'woocommerce_before_shop_loop_item_title', array(
				__CLASS__,
				'vimart_minimal_market_template_loop_product_thumbnail'
			), 10 );
			//CUSTOM FLASH
			add_action( 'vimart_minimal_market_group_flash_content', 'woocommerce_show_product_loop_sale_flash', 5 );
			add_action( 'vimart_minimal_market_group_flash_content', array(
				__CLASS__,
				'vimart_minimal_market_custom_new_flash'
			), 10 );
			add_filter( 'woocommerce_sale_flash', array( __CLASS__, 'vimart_minimal_market_custom_sale_flash' ) );
			remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
			remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
			add_action( 'woocommerce_before_shop_loop_item_title', array(
				__CLASS__,
				'vimart_minimal_market_group_flash'
			), 10 );
			//BREADCRUMB
			add_action( 'woocommerce_single_product_summary', array(
				__CLASS__,
				'vimart_minimal_market_breadcrumb'
			), 1 );
			remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
			//CHECKOUT
			add_action( 'woocommerce_checkout_before_order_review_heading', array(
				__CLASS__,
				'vimart_minimal_market_checkout_before_order_review_heading'
			), 5 );
			add_action( 'woocommerce_checkout_after_order_review', array(
				__CLASS__,
				'vimart_minimal_market_checkout_after_order_review'
			), 5 );
			//REVERSE PRICE
			add_filter( 'woocommerce_get_price_html', array(
				__CLASS__,
				'vimart_minimal_market_reverse_price_html'
			), 100, 2 );
			//RATTING
			add_filter( 'woocommerce_product_get_rating_html', array(
				__CLASS__,
				'vimart_minimal_market_get_star_rating_html'
			), 10, 3 );
			// State that initialization completed.
			self::$initialized = true;
		}

		public static function vimart_minimal_market_header_mini_cart() {
			?>
            <div class="block-minicart block-woo">
                <div class="shopcart-dropdown block-cart-link">
                    <a class="block-link link-dropdown" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
                        <span class="block-icon">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"><path
                                        d="M4.74247 18.7125C5.41372 22.0713 5.74997 23.75 6.85872 24.8312C7.06455 25.0312 7.28538 25.2121 7.52122 25.3737C8.79997 26.25 10.5125 26.25 13.9375 26.25H16.0662C19.49 26.25 21.2012 26.25 22.4787 25.375C22.7162 25.2117 22.9371 25.0304 23.1412 24.8312C24.2512 23.75 24.5875 22.0712 25.2587 18.7137C26.2225 13.8937 26.705 11.4838 25.595 9.77625C25.3939 9.4667 25.1591 9.18037 24.895 8.9225C23.4375 7.5 20.9812 7.5 16.0662 7.5H13.9375C9.01997 7.5 6.56247 7.5 5.10497 8.9225C4.84127 9.18044 4.60693 9.46676 4.40622 9.77625C3.29622 11.4838 3.77872 13.8937 4.74372 18.7137L4.74247 18.7125Z"
                                        stroke="currentColor" stroke-width="1.5"/><path
                                        d="M18.75 13.75C19.4404 13.75 20 13.1904 20 12.5C20 11.8096 19.4404 11.25 18.75 11.25C18.0596 11.25 17.5 11.8096 17.5 12.5C17.5 13.1904 18.0596 13.75 18.75 13.75Z"
                                        fill="currentColor"/><path
                                        d="M11.25 13.75C11.9404 13.75 12.5 13.1904 12.5 12.5C12.5 11.8096 11.9404 11.25 11.25 11.25C10.5596 11.25 10 11.8096 10 12.5C10 13.1904 10.5596 13.75 11.25 13.75Z"
                                        fill="currentColor"/><path
                                        d="M11.25 7.5V6.25C11.25 5.25544 11.6451 4.30161 12.3483 3.59835C13.0516 2.89509 14.0054 2.5 15 2.5C15.9946 2.5 16.9484 2.89509 17.6517 3.59835C18.3549 4.30161 18.75 5.25544 18.75 6.25V7.5"
                                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            <span class="count"><?php echo wp_kses_post( WC()->cart->get_cart_contents_count() ); ?></span>
                        </span>
                        <span class="block-text"><?php echo esc_html__( 'Cart', 'vimart-minimal-market' ); ?></span>
                    </a>
                </div>
            </div>
			<?php
		}

		public static function vimart_minimal_market_cart_link_fragment( $fragments ) {
			ob_start();
			$count = WC()->cart->get_cart_contents_count();

			$fragments['.block-cart-link .count'] = '<span class="count">' . esc_html( $count ) . '</span>';

			return $fragments;
		}

		//WRAPPER CONTENT
		public static function vimart_minimal_market_before_main_content() {
			$sidebar_layout         = 'full';
			$sidebar_isset          = wp_get_sidebars_widgets();
			$sidebar_id             = 'widget-shop';
			$main_container_classes = array( 'main-container' );
			if ( is_product() ) {
				$sidebar_layout = 'left';
				$sidebar_id     = 'widget-product';
			} else {
				$main_container_classes[] = 'shop-page vimart-minimal-market-dropdown';
			}
			if ( empty( $sidebar_isset[ $sidebar_id ] ) ) {
				$sidebar_layout = 'full';
			}
			if ( $sidebar_layout == 'full' ) {
				$main_container_classes[] = 'no-sidebar';
			} else {
				$main_container_classes[] = $sidebar_layout . '-sidebar';
			}
			$main_container_classes = apply_filters( 'minimal_market_class_before_main_content_product', $main_container_classes, $sidebar_layout );
			echo '<div id="content" class="' . esc_attr( implode( ' ', $main_container_classes ) ) . '">';
			echo '<div class="container">';
			echo '<div class="row">';
		}

		public static function vimart_minimal_market_before_loop_content() {
			$sidebar_layout = 'full';
			$sidebar_isset  = wp_get_sidebars_widgets();
			$sidebar_id     = 'widget-shop';
			if ( is_product() ) {
				$sidebar_layout = 'left';
				$sidebar_id     = 'widget-product';
			}
			if ( empty( $sidebar_isset[ $sidebar_id ] ) ) {
				$sidebar_layout = 'full';
			}
			$main_content_classes = array( 'main-content', 'col-12' );
			if ( $sidebar_layout != 'full' ) {
				$main_content_classes[] = 'col-xl-9 col-lg-8 has-sidebar';
			}
			$main_content_classes = apply_filters( 'minimal_market_class_archive_content', $main_content_classes, $sidebar_layout );
			echo '<div class="' . esc_attr( implode( ' ', $main_content_classes ) ) . '">';
		}

		public static function vimart_minimal_market_after_loop_content() {
			echo '</div>';
		}

		public static function vimart_minimal_market_sidebar() {
			$sidebar_layout = 'full';
			$sidebar_isset  = wp_get_sidebars_widgets();
			$sidebar_id     = 'widget-shop';
			if ( is_product() ) {
				$sidebar_layout = 'left';
				$sidebar_id     = 'widget-product';
			}
			if ( empty( $sidebar_isset[ $sidebar_id ] ) ) {
				$sidebar_layout = 'full';
			}
			$sidebar_classes = array( 'sidebar', 'col-xl-3', 'col-lg-4', 'col-12' );
			$sidebar_classes = apply_filters( 'minimal_market_class_sidebar_content_product', $sidebar_classes, $sidebar_layout, $sidebar_id );
			if ( $sidebar_layout != "full" ): ?>
                <div class="<?php echo esc_attr( implode( ' ', $sidebar_classes ) ); ?>">
					<?php if ( is_active_sidebar( $sidebar_id ) ) : ?>
                        <div id="widget-area" class="widget-area shop-sidebar">
							<?php dynamic_sidebar( $sidebar_id ); ?>
                        </div>
					<?php endif; ?>
                </div>
			<?php endif;
		}

		public static function vimart_minimal_market_after_main_content() {
			echo '</div></div></div>';
		}

		//SHOP SINGLE
		public static function vimart_minimal_market_breadcrumb() {
			$args = array(
				'delimiter' => '<span class="breadcrumb-sep"></span>',
			);
			woocommerce_breadcrumb( $args );
		}

		public static function vimart_minimal_market_before_main_content_left() {
			global $product;
			$classes        = 'no-gallery ';
			$attachment_ids = $product->get_gallery_image_ids();
			if ( $attachment_ids && has_post_thumbnail() ) {
				$classes = 'has-gallery ';
			}
			$classes .= 'vertical_thumbnail';
			echo '<div class="main-contain-summary"><div class="contain-left ' . esc_attr( $classes ) . '"><div class="single-left">';
		}

		public static function vimart_minimal_market_after_main_content_left() {
			echo '</div>';
		}

		public static function vimart_minimal_market_after_single_product_summary_1() {
			echo '</div>';
		}

		public static function vimart_minimal_market_after_single_product_summary_2() {
			echo '</div>';
		}

		public static function vimart_minimal_market_single_product_share_button() {
			$enable_product_shares = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_enable_product_shares' );
			if ( ! empty( $enable_product_shares ) ) {
				?>
                <div class="product-share-button vimart-minimal-market-dropdown">
                    <span class="social-label"><?php echo esc_html__( 'Share:', 'vimart-minimal-market' ) ?></span>
					<?php get_template_part( 'template-parts/share', 'button' ); ?>
                </div>
			<?php }
		}

		public static function vimart_minimal_market_single_product_image_thumbnail_html( $html, $post_thumbnail_id ) {
			global $product;

			if ( $post_thumbnail_id ) {
				if ( empty( wp_get_attachment_url( $post_thumbnail_id ) ) ) {
					$post_thumbnail_id = get_option( 'woocommerce_placeholder_image', 0 );
				}
				$html = wc_get_gallery_image_html( $post_thumbnail_id, true );
			} else {
				$wrapper_classname = $product->is_type( 'variable' ) && ! empty( $product->get_available_variations( 'image' ) )
					? 'woocommerce-product-gallery__image woocommerce-product-gallery__image--placeholder'
					: 'woocommerce-product-gallery__image--placeholder';

				$html = sprintf( '<div class="%s">', esc_attr( $wrapper_classname ) );
				$html .= sprintf(
					'<img src="%s" alt="%s" class="wp-post-image" />',
					esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ),
					esc_html__( 'Awaiting product image', 'vimart-minimal-market' )
				);
				$html .= '</div>';
			}

			return $html;
		}

		//SHOP CONTROL
		public static function vimart_minimal_market_shop_filter_button() {
			$sidebar_isset = wp_get_sidebars_widgets();
			$sidebar_id    = 'widget-shop';
			?>
			<?php if ( ! empty( $sidebar_isset[ $sidebar_id ] ) && is_active_sidebar( $sidebar_id ) ) { ?>
                <div class="vimart-minimal-market-filter-button-wrap"
                     data-vimart-minimal-market="vimart-minimal-market-dropdown">
                    <a class="vimart-minimal-market-filter-button" href="#">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.7082 9.99999H7.41234M3.77817 9.99999H2.2915M3.77817 9.99999C3.77817 9.51818 3.96957 9.0561 4.31026 8.71541C4.65095 8.37472 5.11303 8.18332 5.59484 8.18332C6.07665 8.18332 6.53872 8.37472 6.87942 8.71541C7.22011 9.0561 7.4115 9.51818 7.4115 9.99999C7.4115 10.4818 7.22011 10.9439 6.87942 11.2846C6.53872 11.6253 6.07665 11.8167 5.59484 11.8167C5.11303 11.8167 4.65095 11.6253 4.31026 11.2846C3.96957 10.9439 3.77817 10.4818 3.77817 9.99999ZM17.7082 15.5058H12.9182M12.9182 15.5058C12.9182 15.9877 12.7263 16.4503 12.3855 16.7911C12.0448 17.1319 11.5826 17.3233 11.1007 17.3233C10.6189 17.3233 10.1568 17.1311 9.81609 16.7904C9.4754 16.4497 9.284 15.9876 9.284 15.5058M12.9182 15.5058C12.9182 15.0239 12.7263 14.5621 12.3855 14.2214C12.0448 13.8806 11.5826 13.6892 11.1007 13.6892C10.6189 13.6892 10.1568 13.8806 9.81609 14.2212C9.4754 14.5619 9.284 15.024 9.284 15.5058M9.284 15.5058H2.2915M17.7082 4.49416H15.1207M11.4865 4.49416H2.2915M11.4865 4.49416C11.4865 4.01235 11.6779 3.55027 12.0186 3.20958C12.3593 2.86889 12.8214 2.67749 13.3032 2.67749C13.5417 2.67749 13.778 2.72448 13.9984 2.81578C14.2188 2.90707 14.4191 3.04089 14.5877 3.20958C14.7564 3.37827 14.8903 3.57854 14.9816 3.79895C15.0728 4.01936 15.1198 4.25559 15.1198 4.49416C15.1198 4.73272 15.0728 4.96896 14.9816 5.18937C14.8903 5.40977 14.7564 5.61004 14.5877 5.77873C14.4191 5.94743 14.2188 6.08124 13.9984 6.17254C13.778 6.26383 13.5417 6.31082 13.3032 6.31082C12.8214 6.31082 12.3593 6.11943 12.0186 5.77873C11.6779 5.43804 11.4865 4.97597 11.4865 4.49416Z"
                                  stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"/>
                        </svg>
						<?php echo esc_html__( 'Filter', 'vimart-minimal-market' ) ?>
                    </a>
                </div>
                <div class="shop-sidebar-filter">
                    <div class="filter-heading"><h2>Filter</h2>
                        <div data-vimart-minimal-market="vimart-minimal-market-dropdown">
                            <a href="#">
                                <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7 7L23 23M7 23L23 7" stroke="currentColor" stroke-width="1.5"
                                          stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
					<?php dynamic_sidebar( $sidebar_id ); ?>
                </div>
			<?php } ?>
			<?php
		}

		public static function vimart_minimal_market_product_per_page_request() {
			if ( ! isset( $_POST['perpage_action_form'], $_POST['product_per_page_filter'], $_POST['vimart_minimal_market_perpage_nonce'] ) ) {
				return;
			}
			if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['vimart_minimal_market_perpage_nonce'] ) ), 'vimart_minimal_market_product_per_page' ) ) {
				return;
			}
			$allowed  = array( 12, 18, 24, 30, 36 );
			$per_page = absint( wp_unslash( $_POST['product_per_page_filter'] ) );
			if ( ! in_array( $per_page, $allowed, true ) ) {
				return;
			}
			$redirect = wp_validate_redirect(
				esc_url_raw( wp_unslash( $_POST['perpage_action_form'] ) ),
				home_url( '/' )
			);
			wp_safe_redirect( add_query_arg( 'product_per_page', $per_page, $redirect ) );
			exit;
		}

		public static function vimart_minimal_market_product_per_page_tmp() {
			$perpage                 = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_product_per_page', '12' );
			$parts                   = parse_url( home_url() );
			$current_url             = "{$parts['scheme']}://{$parts['host']}" . add_query_arg( null, null );
			$product_per_page_option = array( 12, 18, 24, 30, 36 );
			?>
            <form class="per-page-form" method="POST" action="#">
				<?php wp_nonce_field( 'vimart_minimal_market_product_per_page', 'vimart_minimal_market_perpage_nonce' ); ?>
                <label>
                    <span class="per-page-title"><?php echo esc_html__( 'Showing:', 'vimart-minimal-market' ); ?></span>
                    <select name="product_per_page_filter" class="option-perpage" onchange="this.form.submit();">
                        <option value="<?php echo esc_attr( $perpage ); ?>" <?php echo esc_attr( 'selected' ); ?>>
							<?php echo esc_html( zeroise( $perpage, 2 ) ); ?>
                        </option>
						<?php foreach ( $product_per_page_option as $value ) :
							if ( $value != $perpage ) { ?>
                                <option value="<?php echo esc_attr( $value ); ?>">
									<?php echo esc_html( zeroise( $value, 2 ) ); ?>
                                </option>
							<?php }
						endforeach; ?>
                    </select>
                </label>
                <label>
                    <input type="hidden" name="perpage_action_form" value="<?php echo esc_attr( $current_url ); ?>">
                </label>
            </form>
			<?php
		}

		public static function vimart_minimal_market_custom_pagination() {
			global $wp_query;
			if ( $wp_query->max_num_pages > 1 ) {
				?>
                <nav class="woocommerce-pagination">
					<?php
					echo wp_kses_post(
						paginate_links( apply_filters( 'woocommerce_pagination_args', array(
							'base'      => esc_url_raw( str_replace( 999999999, '%#%', remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) ) ) ),
							'format'    => '',
							'add_args'  => false,
							'current'   => max( 1, get_query_var( 'paged' ) ),
							'total'     => $wp_query->max_num_pages,
							'prev_text' => esc_html__( 'Previous', 'vimart-minimal-market' ),
							'next_text' => esc_html__( 'Next', 'vimart-minimal-market' ),
							'type'      => 'plain',
							'end_size'  => 3,
							'mid_size'  => 3,
						) ) )
					);
					?>
                </nav>
			<?php }
		}

		public static function vimart_minimal_market_shop_categories() {
			$args = array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
			);
			if ( is_product_category() ) {
				$term           = get_queried_object();
				$args['parent'] = $term->term_id;
			} else {
				$args['parent'] = 0;
			}
			$categories = get_terms( $args );
			if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) { ?>
                <div class="shop-categories-slide swiper">
                    <div class="swiper-wrapper">
						<?php foreach ( $categories as $cat ) { ?>
                            <div class="swiper-slide">
                                <div class="vimart-minimal-market-category">
                                    <a class="category-overlay"
                                       href="<?php echo esc_url( get_term_link( $cat ) ); ?>"></a>
                                    <div class="category-thumb-wrap">
										<?php
										$thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
										if ( ! empty( wp_get_attachment_image( $thumbnail_id, 'full' ) ) ) {
											echo wp_get_attachment_image( $thumbnail_id, 'full' );
										} else { ?>
                                            <img src="<?php echo esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ); ?>"
                                                 alt="<?php echo esc_attr__( 'placeholder', 'vimart-minimal-market' ); ?>">
										<?php } ?>
                                    </div>
                                    <h3 class="category-title"><?php echo esc_html( $cat->name ); ?></h3>
                                </div>
                            </div>
						<?php } ?>
                    </div>
                </div>
			<?php }
			?>

			<?php
		}

		public static function vimart_minimal_market_before_shop_control() {
			?>
            <div class="shop-control shop-before-control"><?php do_action( 'vimart_minimal_market_control_before_content' ); ?></div>
			<?php
		}

		public static function vimart_minimal_market_after_shop_control() {
			?>
            <div class="shop-control shop-after-control"><?php do_action( 'vimart_minimal_market_control_after_content' ); ?></div>
			<?php
		}

		//CUSTOM PRODUCT POST PER PAGE
		public static function vimart_minimal_market_loop_shop_per_page() {
			$allowed = array( 12, 18, 24, 30, 36 );
			$default = absint( Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_product_per_page', 12 ) );
			if ( ! in_array( $default, $allowed, true ) ) {
				$default = 12;
			}
			if ( isset( $_GET['product_per_page'] ) ) {
				$requested = absint( wp_unslash( $_GET['product_per_page'] ) );
				if ( in_array( $requested, $allowed, true ) ) {
					return $requested;
				}
			}

			return $default;
		}

		//CUSTOM PRODUCT NAME
		public static function vimart_minimal_market_template_loop_product_title() {
			$title_class = array( 'product-name product_title' );
			?>
            <h3 class="<?php echo esc_attr( implode( ' ', $title_class ) ); ?>">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>
			<?php
		}

		//PRODUCT THUMBNAIL
		public static function vimart_minimal_market_template_loop_product_thumbnail() {
			global $product;
			$image_id  = $product->get_image_id();
			$image_url = wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' );
			if ( empty( $image_url ) ) {
				$image_url = wc_placeholder_img_src( 'woocommerce_thumbnail' );
			}
			?>
            <a class="thumb-link" href="<?php the_permalink(); ?>">
				<?php echo '<img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $product->get_name() ) . '">'; ?>
            </a>
			<?php
		}

		//CUSTOM FLASH
		public static function vimart_minimal_market_custom_new_flash() {
			global $post, $product;
			if ( $product->is_in_stock() ) {
				$postdate      = get_the_time( 'Y-m-d' );
				$postdatestamp = strtotime( $postdate );
				$newness       = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_product_newness', 7 );
				if ( ( time() - ( 60 * 60 * 24 * $newness ) ) < $postdatestamp ) :
					echo apply_filters( 'woocommerce_new_flash', '<span class="onnew"><span class="text">' . esc_html__( 'New', 'vimart-minimal-market' ) . '</span></span>', $post, $product );
				endif;
			}
		}

		public static function vimart_minimal_market_custom_sale_flash() {
			global $product;
			$percent = '';
			if ( $product->is_on_sale() && $product->is_in_stock() ) {
				if ( $product->is_type( 'variable' ) ) {
					$available_variations = $product->get_available_variations();
					$maximumper           = 0;
					$minimumper           = 0;
					$percentage           = 0;
					for ( $i = 0; $i < count( $available_variations ); ++ $i ) {
						$variation_id      = $available_variations[ $i ]['variation_id'];
						$variable_product1 = new WC_Product_Variation( $variation_id );
						$regular_price     = $variable_product1->get_regular_price();
						$sales_price       = $variable_product1->get_sale_price();
						if ( $regular_price > 0 && $sales_price > 0 ) {
							$percentage = round( ( ( ( $regular_price - $sales_price ) / $regular_price ) * 100 ), 0 );
						}
						if ( $minimumper == 0 ) {
							$minimumper = $percentage;
						}
						if ( $percentage > $maximumper ) {
							$maximumper = $percentage;
						}
						if ( $percentage < $minimumper ) {
							$minimumper = $percentage;
						}
					}
					if ( $minimumper == $maximumper ) {
						$percent .= $minimumper . '%';
					} else {
						$percent .= '(' . $minimumper . '-' . $maximumper . ')%';
					}
				} else {
					if ( $product->get_regular_price() > 0 && $product->get_sale_price() > 0 ) {
						$percentage = round( ( ( ( $product->get_regular_price() - $product->get_sale_price() ) / $product->get_regular_price() ) * 100 ), 0 );
						$percent    .= $percentage . '%';
					}
				}
			}
			if ( $percent != '' ) {
				return '<span class="onsale"><span class="number">' . esc_html( $percent ) . '&nbsp;' . esc_html__( 'Off', 'vimart-minimal-market' ) . '</span></span>';
			}

			return '';
		}

		public static function vimart_minimal_market_group_flash() {
			?>
            <div class="flash">
				<?php do_action( 'vimart_minimal_market_group_flash_content' ); ?>
            </div>
			<?php
		}

		//CHECKOUT
		public static function vimart_minimal_market_checkout_before_order_review_heading() {
			echo '<div class="vimart-minimal-market-order-review">';
		}

		public static function vimart_minimal_market_checkout_after_order_review() {
			echo '</div>';
		}

		//REVERSE PRICE
		public static function vimart_minimal_market_reverse_price_html( $price, $product ) {
			if ( $product->is_on_sale() && ! $product->is_type( 'grouped' ) ) {
				$regular_price = wc_price( $product->get_regular_price() );
				$sale_price    = wc_price( $product->get_sale_price() );

				if ( $product->is_type( 'variable' ) ) {
					$regular_price = wc_price( $product->get_variation_regular_price( 'min' ) );
					$sale_price    = wc_price( $product->get_variation_sale_price( 'min' ) );
				}
				$price = '<ins>' . wp_kses_post( $sale_price ) . '</ins> <del>' . wp_kses_post( $regular_price ) . '</del>';
			}

			return $price;
		}

		//RATTING
		public static function vimart_minimal_market_get_star_rating_html( $html, $rating ) {
			global $product;
			if ( $product && method_exists( $product, 'get_review_count' ) ) {
				$review_count = $product->get_review_count();
				$review_count = zeroise( $review_count, 1 );
				if ( $review_count > 0 ) {
					return '<div class="rating-wrapper">' . wp_kses_post( $html ) . '</div>';
				}
			}

			return '';
		}
	}
}
