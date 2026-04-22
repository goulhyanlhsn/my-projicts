<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
if ( ! class_exists( 'Vimart_Minimal_Market_Pluggable_Happy_Helpdesk_Support_Ticket_System' ) ) {
	class Vimart_Minimal_Market_Pluggable_Happy_Helpdesk_Support_Ticket_System {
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
			add_action( 'happy_after_wrap_content_first_step', array( __CLASS__, 'after_wrap_content_first_step' ) );
			// State that initialization completed.
			self::$initialized = true;
		}

		public static function after_wrap_content_first_step() {
			$next_step_link = add_query_arg( [ 'happy_step_form' => 2 ], sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) );
			?>
            <a href="<?php echo esc_url( $next_step_link ); ?>"
               class="happy-button happy-choose-step-btn happy-choose-order-next-step-btn"><?php esc_html_e( 'Next', 'vimart-minimal-market' ); ?></a>
			<?php
		}
	}
}