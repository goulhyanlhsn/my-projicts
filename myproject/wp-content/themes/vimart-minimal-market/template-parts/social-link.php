<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$socials     = array(
	'facebook'  => Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_facebook_link' ),
	'instagram' => Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_instagram_link' ),
	'pinterest' => Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_pinterest_link' ),
	'youtube'   => Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_youtube_link' ),
	'linkedin'  => Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_linkedin_link' ),
);
$social_html = '';
foreach ( $socials as $network => $url ) {
	if ( ! empty( $url ) ) {
		$social_html .= sprintf(
			'<a class="%4$s" href="%1$s" target="_blank" rel="noopener noreferrer">
                <img src="%2$s" alt="%3$s" />
            </a>',
			esc_url( $url ),
			esc_url( get_theme_file_uri( "/assets/images/icons/social-{$network}.svg" ) ),
			esc_attr( ucfirst( $network ) ),
			esc_attr( $network )
		);
	}
}
if ( ! empty( $social_html ) ) { ?>
    <div class="social-link"><?php echo wp_kses_post( $social_html ); ?></div>
<?php }