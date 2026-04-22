<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Vimart Minimal Market
 * @since 1.0
 * @version 1.0
 */

$footer_logo          = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_footer_logo' );
$footer_slogan        = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_footer_slogan' );
$enable_footer_social = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_enable_footer_social' );
$footer_copyright     = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_footer_copyright' );
$footer_payment       = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_footer_payment' );
?>
<footer class="footer">
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="footer-info col-12 col-sm-12 col-md-12 col-lg-12 col-xl-15 col-xxl-15">
                    <a class="footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php if ( ! empty( $footer_logo ) ) { ?>
                            <img alt="<?php echo esc_attr__( 'Home', 'vimart-minimal-market' ); ?>"
                                 src="<?php echo esc_url( $footer_logo ) ?>"/>
						<?php } else {
							echo esc_html( get_bloginfo( 'name' ) );
						} ?>
                    </a>
					<?php if ( ! empty( $footer_slogan ) ) { ?>
                        <div class="footer-slogan"><?php echo esc_html( $footer_slogan ); ?></div>
					<?php } ?>
					<?php if ( ! empty( $enable_footer_social ) ) { ?>
						<?php get_template_part( 'template-parts/social', 'link' ) ?>
					<?php } ?>
                </div>
				<?php
				$footer_sidebars = array(
					'widget-footer-1',
					'widget-footer-2',
					'widget-footer-3',
					'widget-footer-4',
				);
				foreach ( $footer_sidebars as $sidebar_id ) {
					if ( is_active_sidebar( $sidebar_id ) ) { ?>
                        <div class="footer-sidebar col-12 col-sm-6 col-md-6 col-lg-3 col-xl-15 col-xxl-15">
							<?php dynamic_sidebar( $sidebar_id ); ?>
                        </div>
					<?php }
				}
				?>
            </div>
        </div>
    </div>
	<?php if ( ! empty( $footer_copyright ) || ! empty( $footer_payment ) ) { ?>
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
					<?php if ( ! empty( $footer_copyright ) ) { ?>
                        <div class="footer-copyright col-lg-8">
							<?php
							$footer_copyright = str_replace(
								array( '{current_year}', '{site_title}' ),
								array( date( 'Y' ), get_bloginfo( 'name' ) ),
								$footer_copyright
							);
							echo wp_kses_post( $footer_copyright );
							?>
                        </div>
					<?php } ?>
					<?php if ( ! empty( $footer_payment ) ) { ?>
                        <div class="footer-payment col-lg-4">
                            <img alt="<?php echo esc_attr__( 'Payment methods', 'vimart-minimal-market' ); ?>"
                                 src="<?php echo esc_url( $footer_payment ) ?>"/>
                        </div>
					<?php } ?>
                </div>
            </div>
        </div>
	<?php } ?>
</footer>
</div><!-- #page -->
<?php wp_footer(); ?>
</body>
</html>
