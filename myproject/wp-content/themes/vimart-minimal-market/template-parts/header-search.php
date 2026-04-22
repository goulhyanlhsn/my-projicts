<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
?>
<div class="block-search">
    <form method="get" action="<?php echo esc_url( home_url( '/' ) ) ?>"
          class="form-search block-search-form">
		<?php if ( class_exists( 'WooCommerce' ) ):
			$placeholder = __( 'Search for products', 'vimart-minimal-market' );
			?>
            <input type="hidden" name="post_type" value="product"/>
            <input type="hidden" name="taxonomy" value="product_cat">
		<?php else:
			$placeholder = __( 'Search...', 'vimart-minimal-market' );
			?>
            <input type="hidden" name="post_type" value="post"/>
		<?php endif; ?>
        <div class="form-content search-box results-search">
            <div class="inner">
                <input aria-label="" autocomplete="off" type="text" class="searchfield txt-livesearch input" name="s"
                       value="<?php echo esc_attr( get_search_query() ); ?>"
                       placeholder="<?php echo esc_attr( $placeholder ); ?>">
            </div>
        </div>
        <button type="submit" class="btn-submit">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M17.5 17.5L13.8809 13.8808M13.8809 13.8808C14.5 13.2618 14.991 12.5268 15.3261 11.718C15.6611 10.9091 15.8336 10.0422 15.8336 9.16666C15.8336 8.29116 15.6611 7.42423 15.3261 6.61537C14.991 5.80652 14.5 5.07157 13.8809 4.4525C13.2618 3.83342 12.5269 3.34235 11.718 3.00731C10.9091 2.67227 10.0422 2.49982 9.16672 2.49982C8.29121 2.49982 7.42429 2.67227 6.61543 3.00731C5.80657 3.34235 5.07162 3.83342 4.45255 4.4525C3.20227 5.70277 2.49988 7.39851 2.49988 9.16666C2.49988 10.9348 3.20227 12.6306 4.45255 13.8808C5.70282 15.1311 7.39856 15.8335 9.16672 15.8335C10.9349 15.8335 12.6306 15.1311 13.8809 13.8808Z"
                      stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </form>
    <div class="close-dropdown" data-vimart-minimal-market="vimart-minimal-market-dropdown">
        <a href="#">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4 5L19 20M4 20L19 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
        </a>
    </div>
</div>