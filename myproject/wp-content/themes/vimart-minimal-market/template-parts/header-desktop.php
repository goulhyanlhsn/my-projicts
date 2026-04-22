<?php
/**
 * The template for displaying header desktop.
 *
 * @package Vimart Minimal Market
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<div class="header-desktop">
	<?php
	$header_promote       = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_header_promote' );
	$enable_header_social = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_enable_header_social' );
	if ( ! empty( $header_promote ) || ! empty( $enable_header_social ) ) { ?>
        <div class="header-top">
            <div class="container">
                <div class="row">
					<?php if ( ! empty( $header_promote ) ) { ?>
                        <div class="header-promote"><?php echo wp_kses_post( $header_promote ); ?></div>
					<?php } ?>
	                <?php if ( ! empty( $enable_header_social ) ) { ?>
					    <?php get_template_part( 'template-parts/social', 'link' ); ?>
	                <?php } ?>
                </div>
            </div>
        </div>
	<?php } ?>
    <div class="header-desktop-wrap">
        <div class="header-middle">
            <div class="container">
                <div class="header-middle-inner">
                    <div class="header-logo">
						<?php if ( has_custom_logo() ) {
							the_custom_logo();
						} elseif ( get_bloginfo( 'name' ) ) { ?>
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( get_bloginfo( 'name' ) ) ?></a>
						<?php } ?>
                    </div>
                    <div class="header-search">
						<?php get_template_part( 'template-parts/header', 'search' ); ?>
                    </div>
					<?php if ( ! wp_is_mobile() ) { ?>
                        <div class="header-control">
                            <div class="meta-woo">
								<?php
								get_template_part( 'template-parts/header', 'user' );
								do_action( 'vimart_minimal_market_header_mini_cart' );
								?>
                            </div>
                        </div>
					<?php } ?>
                </div>
            </div>
        </div>
        <div class="header-desktop-wrap">
            <div class="header-nav">
                <div class="container">
                    <div class="header-nav-inner">
                        <?php
                        if ( has_nav_menu( 'vertical_menu' ) ) :
                            $locations = get_nav_menu_locations();
                            $menu_id = $locations['vertical_menu'];
                            $menu_items = wp_get_nav_menu_items( $menu_id );
                            $count = 0;
                            foreach ( $menu_items as $menu_item ) {
                                if ( $menu_item->menu_item_parent == 0 ) {
                                    $count ++;
                                }
                            }
                            ?>
                            <div class="vertical-wrapper block-nav-category" data-items="10">
                                <div class="block-title" tabindex="0">
                                    <svg width="18" height="15" viewBox="0 0 18 15" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0.43 0.93H17.57C17.69 0.93 17.8 0.88 17.88 0.79C17.97 0.70 18.01 0.59 18.01 0.46C18.01 0.34 17.97 0.22 17.88 0.14C17.8 0.05 17.69 0 17.57 0H0.43C0.31 0 0.2 0.05 0.12 0.14C0.03 0.22 0 0.34 0 0.46C0 0.59 0.03 0.70 0.12 0.79C0.2 0.88 0.31 0.93 0.43 0.93Z"
                                              fill="currentColor"/>
                                        <path d="M17.57 6.96H0.43C0.31 6.96 0.2 7.01 0.12 7.09C0.03 7.18 0 7.3 0 7.42C0 7.55 0.03 7.66 0.12 7.75C0.2 7.84 0.31 7.89 0.43 7.89H17.57C17.69 7.89 17.8 7.84 17.88 7.75C17.97 7.66 18.01 7.55 18.01 7.42C18.01 7.3 17.97 7.18 17.88 7.09C17.8 7.01 17.69 6.96 17.57 6.96Z"
                                              fill="currentColor"/>
                                        <path d="M17.57 14.07H0.43C0.31 14.07 0.2 14.12 0.12 14.21C0.03 14.3 0 14.41 0 14.54C0 14.66 0.03 14.78 0.12 14.86C0.2 14.95 0.31 15 0.43 15H17.57C17.69 15 17.8 14.95 17.88 14.86C17.97 14.78 18.01 14.66 18.01 14.54C18.01 14.41 17.97 14.3 17.88 14.21C17.8 14.12 17.69 14.07 17.57 14.07Z"
                                              fill="currentColor"/>
                                    </svg>
                                    <span class="text-title"><?php echo esc_html__( 'Browse All Categories', 'vimart-minimal-market' ); ?></span>
                                    <svg width="12" height="7" viewBox="0 0 12 7" xmlns="http://www.w3.org/2000/svg"
                                         aria-hidden="true"
                                         focusable="false">
                                        <path d="M0.62 0L0 0.65L6 7L12 0.65L11.38 0L6 5.69L0.62 0Z" fill="white"/>
                                    </svg>
                                </div>
                                <div class="block-content verticalmenu-content">
                                    <?php
                                    wp_nav_menu( array(
                                            'menu'            => 'vertical_menu',
                                            'theme_location'  => 'vertical_menu',
                                            'depth'           => 2,
                                            'container'       => '',
                                            'container_class' => '',
                                            'container_id'    => '',
                                            'menu_class'      => 'vimart-minimal-market-nav vertical-menu',
                                        )
                                    );
                                    if ( $count > 10 ) { ?>
                                        <div class="view-all-category">
                                            <a href="javascript:void(0)"
                                               data-closetext="<?php echo esc_attr__( 'Close', 'vimart-minimal-market' ); ?>"
                                               data-alltext="<?php echo esc_attr__( 'Show All', 'vimart-minimal-market' ) ?>"
                                               class="btn-view-all open-cate"><?php echo esc_html__( 'Show All', 'vimart-minimal-market' ) ?></a>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php endif; ?>
                            <div class="box-header-nav">
                                <?php
                                wp_nav_menu( array(
                                        'menu'            => 'primary',
                                        'theme_location'  => 'primary',
                                        'depth'           => 3,
                                        'container'       => '',
                                        'container_class' => '',
                                        'container_id'    => '',
                                        'menu_class'      => 'vimart-minimal-market-nav main-menu horizontal-menu',
                                    )
                                );
                                ?>
                            </div>
                        <?php
                        get_template_part( 'template-parts/header', 'about' );
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
