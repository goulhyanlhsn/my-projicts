<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$myaccount_link = wp_login_url();
$current_user   = wp_get_current_user();
if ( class_exists( 'WooCommerce' ) ) {
	$myaccount_link = get_permalink( get_option( 'woocommerce_myaccount_page_id' ) );
}
$user_classes = array( 'menu-item', 'block-user', 'block-woo' );
?>
<div class="<?php echo esc_attr( implode( ' ', $user_classes ) ); ?>">
    <a class="block-link" href="<?php echo esc_url( $myaccount_link ); ?>"
       aria-label="<?php echo esc_attr__( 'User', 'vimart-minimal-market' ); ?>">
        <span class="block-icon">
            <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M15 12.5C17.7614 12.5 20 10.2614 20 7.5C20 4.73858 17.7614 2.5 15 2.5C12.2386 2.5 10 4.73858 10 7.5C10 10.2614 12.2386 12.5 15 12.5Z"
                  stroke="currentColor" stroke-width="1.5"/>
            <path d="M25 21.875C25 24.9812 25 27.5 15 27.5C5 27.5 5 24.9812 5 21.875C5 18.7688 9.4775 16.25 15 16.25C20.5225 16.25 25 18.7688 25 21.875Z"
                  stroke="currentColor" stroke-width="1.5"/>
            </svg>
        </span>
        <span class="block-text"><?php echo is_user_logged_in() ? sprintf( esc_html__( 'Hi %s', 'vimart-minimal-market' ), esc_html( $current_user->display_name ) ) : esc_html__( 'Sign Up/Sign In', 'vimart-minimal-market' ); ?> </span>
    </a>
</div>