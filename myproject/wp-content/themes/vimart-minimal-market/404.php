<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link       https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package    WordPress
 * @subpackage Vimart Minimal Market
 * @since      1.0
 * @version    1.0
 */
get_header();
?>
    <div id="content" class="main-container error-404 not-found">
        <div class="container">
            <h1 class="title"><?php esc_html_e( 'Error 404 Not Found', 'vimart-minimal-market' ); ?></h1>
            <p class="subtitle">
				<?php echo esc_html__( 'We\'re sorry but the page you are looking for does not exist. You could return to ', 'vimart-minimal-market' ); ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html__( 'Home page', 'vimart-minimal-market' ); ?></a>
            </p>
			<?php get_template_part( 'searchform' ); ?>
        </div>
    </div>
<?php
get_footer();
