<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
$id               = get_the_ID();
$share_image_id   = get_post_thumbnail_id( $id );
$share_image_url  = ! empty( $share_image_id ) ? wp_get_attachment_image_url( $share_image_id, 'full' ) : '';
$share_link_url   = get_permalink( $id );
$share_link_title = urlencode( wp_strip_all_tags( get_the_title() ) );
$share_summary    = urlencode( wp_strip_all_tags( get_the_excerpt() ) );
$facebook         = 'https://www.facebook.com/sharer.php?u=' . $share_link_url;
$twitter          = 'https://x.com/share?url=' . $share_link_url . '&text=' . $share_summary;
$pinterest        = 'https://pinterest.com/pin/create/button/?url=' . $share_link_url . '&description=' . $share_summary . '&media=' . $share_image_url;
?>
<div class="vimart-minimal-market-share-button">
    <a class="facebook"
       href="<?php echo esc_url( $facebook ); ?>"
       title="<?php echo esc_attr__( 'Facebook', 'vimart-minimal-market' ) ?>"
       aria-label="<?php echo esc_attr__( 'Facebook', 'vimart-minimal-market' ) ?>"
       rel="noopener noreferrer"
       onclick='window.open(this.href, "", "menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600");return false;'>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M13.135 6H15V3H13.135C12.0369 3.00132 10.9841 3.43814 10.2076 4.21463C9.43114 4.99111 8.99432 6.04388 8.993 7.142V9H7V12H9V21.938H12V12H14.021L14.613 9H12V6.591C12.0023 6.43481 12.0655 6.28569 12.176 6.17532C12.2866 6.06496 12.4358 6.00207 12.592 6H13.135Z"
                  fill="currentColor"/>
        </svg>
    </a>
    <a class="twitter"
       href="<?php echo esc_url( $twitter ); ?>"
       title="<?php echo esc_attr__( 'Twitter', 'vimart-minimal-market' ) ?>"
       aria-label="<?php echo esc_attr__( 'Twitter', 'vimart-minimal-market' ) ?>"
       rel="noopener noreferrer"
       onclick='window.open(this.href, "", "menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600");return false;'>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_172_602)">
                <mask id="mask0_172_602" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="24"
                      height="24">
                    <path d="M0 0H24V24H0V0Z" fill="white"/>
                </mask>
                <g mask="url(#mask0_172_602)">
                    <path d="M17.75 2.93713H20.8171L14.1171 10.6143L22 21.0628H15.8286L10.9914 14.7271L5.46286 21.0628H2.39286L9.55857 12.8486L2 2.93856H8.32857L12.6943 8.72856L17.75 2.93713ZM16.6714 19.2228H18.3714L7.4 4.68142H5.57714L16.6714 19.2228Z"
                          fill="currentColor"/>
                </g>
            </g>
            <defs>
                <clipPath id="clip0_172_602">
                    <rect width="24" height="24" fill="white"/>
                </clipPath>
            </defs>
        </svg>
    </a>
    <a class="pinterest"
       href="<?php echo esc_url( $pinterest ); ?>"
       title="<?php echo esc_attr__( 'Pinterest', 'vimart-minimal-market' ) ?>"
       aria-label="<?php echo esc_attr__( 'Pinterest', 'vimart-minimal-market' ) ?>"
       rel="noopener noreferrer"
       onclick='window.open(this.href, "", "menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600");return false;'>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8.492 19.191C8.51533 18.8543 8.563 18.5207 8.635 18.19C8.698 17.895 8.889 17.06 9.169 15.85L9.176 15.82L9.563 14.152C9.642 13.812 9.703 13.548 9.744 13.46C9.55097 13.0107 9.45422 12.526 9.46 12.037C9.46 10.7 10.216 9.664 11.196 9.664C11.556 9.658 11.9 9.814 12.138 10.09C12.376 10.366 12.486 10.733 12.44 11.086C12.44 11.539 12.355 11.884 11.987 13.121C11.93 13.3107 11.875 13.5011 11.822 13.692C11.7734 13.8649 11.7291 14.0389 11.689 14.214C11.593 14.6 11.681 15.011 11.926 15.319C12.0448 15.4702 12.1982 15.5906 12.3733 15.6702C12.5483 15.7497 12.74 15.786 12.932 15.776C14.424 15.776 15.532 13.791 15.532 11.228C15.532 9.258 14.242 7.954 12.1 7.954C11.5638 7.93419 11.0293 8.0258 10.5303 8.22306C10.0314 8.42031 9.57871 8.71891 9.201 9.1C8.81526 9.48954 8.51094 9.95197 8.30577 10.4603C8.1006 10.9687 7.9987 11.5128 8.006 12.061C7.98089 12.6518 8.16188 13.2329 8.518 13.705C8.699 13.845 8.768 14.088 8.693 14.295C8.652 14.463 8.553 14.847 8.516 14.975C8.50567 15.0378 8.48087 15.0973 8.44355 15.1489C8.40623 15.2004 8.35743 15.2426 8.301 15.272C8.24621 15.3004 8.18546 15.3154 8.12374 15.3157C8.06203 15.3161 8.00111 15.3018 7.946 15.274C6.786 14.795 6.15 13.496 6.15 11.834C6.15 8.849 8.641 6.25 12.342 6.25C15.477 6.25 17.823 8.579 17.823 11.39C17.823 14.922 15.891 17.494 13.133 17.494C12.7406 17.506 12.3509 17.4255 11.9955 17.2588C11.64 17.0922 11.3288 16.8443 11.087 16.535L11.044 16.712L10.837 17.564L10.835 17.572C10.689 18.172 10.587 18.589 10.547 18.745C10.4403 19.101 10.307 19.4477 10.147 19.785C12.1368 20.2592 14.2327 19.9532 16.0038 18.9299C17.775 17.9066 19.0869 16.2437 19.6699 14.283C20.2528 12.3223 20.0626 10.2127 19.1383 8.38795C18.214 6.56317 16.6258 5.16177 14.7001 4.4718C12.7745 3.78182 10.6577 3.85568 8.78478 4.6782C6.91191 5.50073 5.42525 7.00942 4.63037 8.89419C3.83548 10.779 3.79276 12.8966 4.51099 14.8119C5.22922 16.7272 6.65382 18.2936 8.492 19.191ZM12 22C6.477 22 2 17.523 2 12C2 6.477 6.477 2 12 2C17.523 2 22 6.477 22 12C22 17.523 17.523 22 12 22Z"
                  fill="currentColor"/>
        </svg>
    </a>
	<?php do_action( 'minimal_market_add_share_button' ); ?>
</div>