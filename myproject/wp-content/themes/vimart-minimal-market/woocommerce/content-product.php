<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Check if the product is a valid WooCommerce product and ensure its visibility before proceeding.
if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
$classes            = array( 'product-item' );
$shop_product_style = 'style-01';
$classes[]          = $shop_product_style;
$classes[]          = 'col-6';
$classes[]          = 'col-sm-6';
$classes[]          = 'col-md-6';
$classes[]          = 'col-lg-4';
$classes[]          = 'col-xl-3';
$classes[]          = 'col-xxl-2';
?>
<li <?php wc_product_class( $classes, $product ); ?>>
    <div class="product-inner">
        <div class="product-thumb">
			<?php
			do_action( 'woocommerce_before_shop_loop_item_title' );
			?>
            <div class="add-to-cart-wrap">
		        <?php
		        /**
		         * woocommerce_after_shop_loop_item hook.
		         *
		         * @removed woocommerce_template_loop_product_link_close - 5
		         * @hooked woocommerce_template_loop_add_to_cart - 10
		         */
		        do_action( 'woocommerce_after_shop_loop_item' );
		        ?>
            </div>
        </div>
        <div class="product-info">
			<?php
			do_action( 'woocommerce_shop_loop_item_title' );
			/**
			 * woocommerce_after_shop_loop_item_title hook.
			 *
			 * @hooked woocommerce_template_loop_rating - 5
			 * @hooked woocommerce_template_loop_price - 10
			 */
			do_action( 'woocommerce_after_shop_loop_item_title' );
			?>
        </div>
    </div>
</li>