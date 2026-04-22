<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$header_contact_title = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_header_contact_title' );
$header_contact_phone = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_header_contact_phone' );

$header_shipping_title = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_header_shipping_title' );
$header_shipping_text  = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_header_shipping_text' );
if ( ( ! empty( $header_contact_title ) && ! empty( $header_contact_phone ) ) || ( ! empty( $header_shipping_title ) && ! empty( $header_shipping_text ) ) ) {
	?>
    <div class="header-about">
        <div class="header-about-wrap">
			<?php if ( ! empty( $header_contact_title ) && ! empty( $header_contact_phone ) ) { ?>
                <div class="header-about-inner">
                    <div class="header-about-image">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M28.3333 18.0083C28.3333 17.4317 28.3333 17.1433 28.42 16.8867C28.6716 16.14 29.3366 15.8517 30.0033 15.5483C30.75 15.2067 31.1233 15.0367 31.495 15.0067C31.915 14.9733 32.3366 15.0633 32.6966 15.265C33.1733 15.5317 33.5066 16.0417 33.8466 16.455C35.4183 18.365 36.205 19.32 36.4916 20.3717C36.725 21.2217 36.725 22.1117 36.4916 22.96C36.0733 24.4967 34.7483 25.7833 33.7666 26.9767C33.265 27.585 33.0133 27.89 32.6966 28.0683C32.3305 28.2714 31.9123 28.3613 31.495 28.3267C31.1233 28.2967 30.75 28.1267 30.0016 27.785C29.335 27.4817 28.6716 27.1933 28.42 26.4467C28.3333 26.19 28.3333 25.9017 28.3333 25.325V18.0083ZM11.6666 18.0083C11.6666 17.2817 11.6466 16.63 11.06 16.12C10.8466 15.935 10.5633 15.8067 9.9983 15.5483C9.24997 15.2083 8.87664 15.0367 8.50497 15.0067C7.3933 14.9167 6.79497 15.6767 6.15497 16.4567C4.58164 18.365 3.79497 19.32 3.50664 20.3733C3.27464 21.2205 3.27464 22.1145 3.50664 22.9617C3.92664 24.4967 5.2533 25.785 6.2333 26.9767C6.85164 27.7267 7.4433 28.4117 8.50497 28.3267C8.87664 28.2967 9.24997 28.1267 9.9983 27.785C10.565 27.5283 10.8466 27.3983 11.06 27.2133C11.6466 26.7033 11.6666 26.0517 11.6666 25.3267V18.0083Z"
                                  stroke="black" stroke-width="2"/>
                            <path d="M8.33325 15C8.33325 9.47667 13.5566 5 19.9999 5C26.4433 5 31.6666 9.47667 31.6666 15"
                                  stroke="black" stroke-width="2" stroke-linecap="square" stroke-linejoin="round"/>
                            <path d="M31.6666 28.3333V29.6667C31.6666 32.6117 28.6833 35 25 35H21.6666" stroke="black"
                                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="header-about-info">
                        <span class="header-about-title"><?php echo esc_html( $header_contact_title ); ?></span>
						<?php
						$header_contact_phone_tel = preg_replace( '/[^0-9+]/', '', $header_contact_phone );
						if ( strpos( $header_contact_phone_tel, '+' ) !== 0 ) {
							$header_contact_phone_tel = '+' . $header_contact_phone_tel;
						}
						echo '<a href="tel:' . esc_attr( $header_contact_phone_tel ) . '" class="header-about-text">' . esc_html( $header_contact_phone ) . '</a>';
						?>
                    </div>
                </div>
			<?php }
			if ( ! empty( $header_shipping_title ) && ! empty( $header_shipping_text ) ) { ?>
                <div class="header-about-inner">
                    <div class="header-about-image">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 15H34M6 25H34M5 20C5 21.9698 5.38799 23.9204 6.14181 25.7403C6.89563 27.5601 8.00052 29.2137 9.3934 30.6066C10.7863 31.9995 12.4399 33.1044 14.2597 33.8582C16.0796 34.612 18.0302 35 20 35C21.9698 35 23.9204 34.612 25.7403 33.8582C27.5601 33.1044 29.2137 31.9995 30.6066 30.6066C31.9995 29.2137 33.1044 27.5601 33.8582 25.7403C34.612 23.9204 35 21.9698 35 20C35 16.0218 33.4196 12.2064 30.6066 9.3934C27.7936 6.58035 23.9782 5 20 5C16.0218 5 12.2064 6.58035 9.3934 9.3934C6.58035 12.2064 5 16.0218 5 20Z"
                                  stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M19.1667 5C16.3589 9.49935 14.8704 14.6964 14.8704 20C14.8704 25.3036 16.3589 30.5006 19.1667 35M20.8334 5C23.6411 9.49935 25.1297 14.6964 25.1297 20C25.1297 25.3036 23.6411 30.5006 20.8334 35"
                                  stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="header-about-info">
                        <span class="header-about-title"><?php echo esc_html( $header_shipping_title ); ?></span>
                        <span class="header-about-text"><?php echo esc_html( $header_shipping_text ); ?></span>
                    </div>
                </div>
			<?php } ?>
        </div>
    </div>
<?php }