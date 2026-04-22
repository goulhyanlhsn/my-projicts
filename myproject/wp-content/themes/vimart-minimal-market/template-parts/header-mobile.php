<?php
/**
 * The template for displaying header mobile.
 *
 * @package Vimart Minimal Market
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<div class="header-mobile-wrap">
    <div class="header-position">
        <div class="container">
            <div class="header-mobile">
                <div class="header-mobile-left">
                    <div class="header-logo">
						<?php if ( has_custom_logo() ) {
							the_custom_logo();
						} elseif ( get_bloginfo( 'name' ) ) { ?>
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ) ?></a>
						<?php } ?>
                    </div>
                </div>
                <div class="header-mobile-right">
					<?php get_template_part( 'template-parts/header', 'search-dropdown' ); ?>
                    <div class="meta-woo">
						<?php
						get_template_part( 'template-parts/header', 'user' );
						do_action( 'vimart_minimal_market_header_mini_cart' );
						?>
                    </div>
                    <div class="block-menu-bar">
                        <a class="menu-bar mobile-menu-toggle" href="#">
                            <svg width="30" height="30" viewBox="0 0 30 30" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <rect x="4" y="6" width="23" height="1.22222" rx="0.611111"
                                      fill="currentColor"/>
                                <rect x="4" y="14.8887" width="23" height="1.22222" rx="0.611111"
                                      fill="currentColor"/>
                                <rect x="4" y="23.7778" width="23" height="1.22222" rx="0.611111"
                                      fill="currentColor"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="header-mobile-menu">
    <div class="mobile-menu-overlay mobile-menu-toggle"></div>
    <div class="mobile-sidebar-content">
        <div class="sidebar-content">
            <div class="tab-mobile-menu">
                <a href="#" class="main-menu-tab active">
                    <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="4" y="6" width="23" height="1.22222" rx="0.611111" fill="currentColor"></rect>
                        <rect x="4" y="14.8887" width="23" height="1.22222" rx="0.611111"
                              fill="currentColor"></rect>
                        <rect x="4" y="23.7778" width="23" height="1.22222" rx="0.611111"
                              fill="currentColor"></rect>
                    </svg>
                </a>
				<?php if ( has_nav_menu( 'vertical_menu' ) ) { ?>
                    <a href="#"
                       class="vertical-menu-tab"><?php echo esc_html__( 'Browse All Categories', 'vimart-minimal-market' ); ?></a>
				<?php } ?>
                <a class="mobile-menu-close mobile-menu-toggle" href="#">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 1L17 17M1 17L17 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
            <div class="mobile-menu-wrapper active" id="main-menu-tab">
                <h6 class="mobile-menu-title">
                    <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0.654297 0L7 6L0.654297 12L0 11.3818L5.69141 6L0 0.619141L0.654297 0Z"
                              fill="currentColor"/>
                    </svg>
                    <span></span></h6>
                <div class="mobile-menu-inner" id="main-mobile-menu"></div>
            </div>
            <div class="mobile-menu-wrapper" id="vertical-menu-tab">
                <h6 class="mobile-menu-title">
                    <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0.654297 0L7 6L0.654297 12L0 11.3818L5.69141 6L0 0.619141L0.654297 0Z"
                              fill="currentColor"/>
                    </svg>
                    <span></span></h6>
                <div class="mobile-menu-inner" id="vertical-mobile-menu"></div>
            </div>
			<?php
			$header_promote       = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_header_promote' );
			$enable_header_social = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_enable_header_social' );
			if ( ! empty( $header_promote ) || ! empty( $enable_header_social ) ) { ?>
                <div class="header-group-button">
					<?php get_template_part( 'template-parts/header', 'about' ); ?>
                    <div class="header-top-bar"><?php if ( ! empty( $header_promote ) ) { ?>
                            <div class="header-promote"><?php echo wp_kses_post( $header_promote ); ?></div><?php } ?><?php if ( ! empty( $enable_header_social ) ) {
							get_template_part( 'template-parts/social', 'link' );
						} ?>
                    </div>
                </div>
			<?php } ?>
        </div>
    </div>
</div>
