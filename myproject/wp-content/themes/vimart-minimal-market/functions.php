<?php
/**
 * Theme functions and definitions
 *
 * @package Vimart Minimal Market
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'VIMART_MINIMAL_MARKET_VERSION', '1.4.1' );
define( 'VIMART_MINIMAL_MARKET_THEME_DIR', get_template_directory() );
define( 'VIMART_MINIMAL_MARKET_THEME_URI', trailingslashit( get_template_directory_uri() ) );

if ( ! isset( $content_width ) ) {
	$content_width = 900;
}

if ( ! class_exists( 'Vimart_Minimal_Market' ) ) {
	class Vimart_Minimal_Market {

		protected static $prefix = 'Vimart_Minimal_Market_';

		public function __construct() {
			self::initialize();
		}

		public static function initialize() {
			spl_autoload_register( array( __CLASS__, 'vimart_minimal_market_autoload' ) );
			add_filter( 'comment_form_fields', array( __CLASS__, 'vimart_minimal_market_move_comment_field_to_bottom' ) );
			Vimart_Minimal_Market_Pluggable::initialize();
		}

		/**
		 * Method to autoload class declaration file.
		 *
		 * @param string $class_name Name of class to load declaration file for.
		 *
		 * @return  mixed
		 */

		public static function vimart_minimal_market_autoload( $class_name ) {
			// Verify class prefix.
			if ( 0 !== strpos( $class_name, self::$prefix ) ) {
				return false;
			}
			// Generate file path from class name.
			$base = get_template_directory() . '/includes/';
			$path = strtolower( str_replace( '_', '/', substr( $class_name, strlen( self::$prefix ) ) ) );
			// Check if class file exists.
			$standard    = $path . '.php';
			$alternative = $path . '/' . current( array_slice( explode( '/', str_replace( '\\', '/', $path ) ), - 1 ) ) . '.php';
			while ( true ) {
				// Check if file exists in standard path.
				if ( file_exists( $base . $standard ) ) {
					$exists = $standard;
					break;
				}
				// Check if file exists in alternative path.
				if ( file_exists( $base . $alternative ) ) {
					$exists = $alternative;
					break;
				}
				// If there is no more alternative file, quit the loop.
				if ( false === strrpos( $standard, '/' ) || 0 === strrpos( $standard, '/' ) ) {
					break;
				}
				// Generate more alternative files.
				$standard    = preg_replace( '#/([^/]+)$#', '-\\1', $standard );
				$alternative = implode( '/', array_slice( explode( '/', str_replace( '\\', '/', $standard ) ), 0, - 1 ) ) . '/' . substr( current( array_slice( explode( '/', str_replace( '\\', '/', $standard ) ), - 1 ) ), 0, - 4 ) . '/' . current( array_slice( explode( '/', str_replace( '\\', '/', $standard ) ), - 1 ) );
			}
			// Include class declaration file if exists.
			if ( isset( $exists ) ) {
				include_once $base . $exists;
			}

			return false;
		}

		public static function vimart_minimal_market_get_option( $key, $default = '' ) {
			$value = ! empty( get_theme_mod( $key ) ) ? get_theme_mod( $key ) : $default;

			return apply_filters( 'vimart_minimal_market_get_option', $value, $key );
		}

		public static function vimart_minimal_market_move_comment_field_to_bottom( $fields ) {
			return $fields;
		}

		public static function vimart_minimal_market_callback_comment( $comment, $args, $depth ) {
			if ( 'div' == $args['style'] ) {
				$tag       = 'div ';
				$add_below = 'comment';
			} else {
				$tag       = 'li ';
				$add_below = 'div-comment';
			}
			?>
            <<?php echo esc_attr( $tag ); ?><?php comment_class( empty( $args['has_children'] ) ? '' : 'parent' ) ?> id="comment-<?php echo get_comment_ID(); ?>">
            <div class="comment_container">
                <div class="comment-avatar">
					<?php
					$width = apply_filters( 'vimart_minimal_market_avatar_width', 120 );
					echo get_avatar( $comment, $width );
					?>
                </div>
                <div class="comment-text commentmetadata">
                    <strong class="comment-author vcard">
						<?php printf( wp_kses_post( '%s', 'vimart-minimal-market' ), get_comment_author_link() ); ?>
                    </strong>
					<?php if ( '0' == $comment->comment_approved ) : ?>
                        <em class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting moderation.', 'vimart-minimal-market' ); ?></em>
                        <br/>
					<?php endif; ?>
                    <a href="<?php echo esc_url( htmlspecialchars( get_comment_link( get_comment_ID() ) ) ); ?>"
                       class="comment-date">
						<?php echo '<time datetime="' . get_comment_date( 'c' ) . '">' . get_comment_date() . '</time>'; ?>
                    </a>
					<?php edit_comment_link( __( 'Edit', 'vimart-minimal-market' ), '  ', '' ); ?>
					<?php comment_reply_link( array_merge( $args, array(
						'add_below' => $add_below,
						'depth'     => $depth,
						'max_depth' => $args['max_depth']
					) ) ); ?>
					<?php echo ( 'div' != $args['style'] ) ? '<div id="div-comment-' . get_comment_ID() . '" class="comment-content">' : '' ?>
					<?php comment_text(); ?>
					<?php echo 'div' != $args['style'] ? '</div>' : ''; ?>
                </div>
            </div>
			<?php
		}
	}
}

get_template_part( 'libraries/breadcrumbs' );
get_template_part( 'libraries/class-tgm-plugin-activation' );

new Vimart_Minimal_Market();


