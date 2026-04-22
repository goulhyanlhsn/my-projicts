<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Vimart Minimal Market
 */

get_header();

$post_sidebar_layout = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_post_sidebar_layout', 'left' );
$enable_post_shares  = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_enable_post_shares' );

$sidebar_isset = wp_get_sidebars_widgets();
$sidebar_id    = 'widget-area';

if ( empty( $sidebar_isset[ $sidebar_id ] ) ) {
	$post_sidebar_layout = 'full';
}

$main_container_classes = array( 'main-container' );
$main_content_classes   = array( 'main-content', 'col-12' );

if ( $post_sidebar_layout != 'full' ) {
	$main_container_classes [] = $post_sidebar_layout . '-sidebar has-sidebar';
	$main_content_classes []   = 'col-xl-9 col-lg-8';
} else {
	$main_container_classes [] = 'no-sidebar';
}
?>
    <main id="content" class="<?php echo esc_attr( implode( ' ', $main_container_classes ) ); ?>">
        <article <?php post_class( 'post-item post-single' ); ?>>
            <div class="container">
				<?php while ( have_posts() ): the_post(); ?>
                    <div class="row">
                        <div class="<?php echo esc_attr( implode( ' ', $main_content_classes ) ); ?>">
							<?php if ( has_post_thumbnail() ) { ?>
                                <div class="post-thumb">
									<?php the_post_thumbnail( 'full' ); ?>
                                </div>
							<?php } ?>
                            <h1 class="post-title"><?php the_title(); ?></h1>
                            <div class="post-meta">
                                <div class="post-author">
                                    <span><?php echo esc_html__( 'By:', 'vimart-minimal-market' ); ?></span>
                                    <a href="<?php echo get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta( 'user_nicename' ) ); ?>"><?php the_author(); ?></a>
                                </div>
                                <div class="date">
									<?php echo esc_html( get_the_date() ); ?>
                                </div>
                                <div class="post-comment">
									<?php
									$count = get_comments_number();
									$label = ( $count === 1 ) ? esc_html__( 'Comment', 'vimart-minimal-market' ) : esc_html__( 'Comments', 'vimart-minimal-market' );
									printf(
										'%1$s <span>%2$s</span>',
										esc_html( number_format_i18n( $count ) ),
										esc_html( $label )
									);
									?>
                                </div>
                            </div>
							<?php
							$terms = get_the_terms( get_the_ID(), 'category' );
							if ( is_wp_error( $terms ) || empty( $terms ) ) {
								return;
							}
							echo '<div class="categories">';
							$term_links = array();
							foreach ( $terms as $term ) {
								$link = get_term_link( $term );
								if ( ! is_wp_error( $link ) ) {
									$term_links[] = sprintf(
										'<a href="%s">%s</a>',
										esc_url( $link ),
										esc_html( $term->name )
									);
								}
							}
							echo wp_kses_post( implode( ', ', $term_links ) );
							echo '</div>';
							?>
                            <div class="post-content">
								<?php
								/* translators: %s: Name of current post */
								the_content( sprintf(
										esc_html__( 'Continue reading %s', 'vimart-minimal-market' ),
										the_title( '<span class="screen-reader-text">', '</span>', false )
									)
								);
								wp_link_pages( array(
										'before'      => '<div class="post-pagination"><span class="title">' . esc_html__( 'Pages:', 'vimart-minimal-market' ) . '</span>',
										'after'       => '</div>',
										'link_before' => '<span>',
										'link_after'  => '</span>',
									)
								);
								?>
                            </div>
                            <div class="post-footer">
								<?php
								if ( ! empty( $enable_post_shares ) ) {
									get_template_part( 'template-parts/share', 'button' );
								}
								$tags_list = get_the_tag_list( '', '', '' );
								if ( ! empty( $tags_list ) ) {
									echo '<div class="tags"><span>' . esc_html__( 'Tags: ', 'vimart-minimal-market' ) . '</span>' . wp_kses_post( $tags_list ) . '</div>';
								}
								?>
                            </div>
							<?php
							if ( comments_open() || get_comments_number() ) :
								comments_template();
							endif;
							?>
                        </div>
						<?php if ( $post_sidebar_layout != 'full' ) {
							if ( is_active_sidebar( $sidebar_id ) ) : ?>
                                <div class="sidebar col-xl-3 col-lg-4 col-12">
                                    <div id="widget-area" class="widget-area sidebar-blog">
										<?php dynamic_sidebar( $sidebar_id ); ?>
                                    </div>
                                </div>
							<?php endif;
						} ?>
                    </div>
				<?php
				endwhile;
				wp_reset_postdata();
				?>
            </div>
        </article>
    </main>
<?php get_footer();
