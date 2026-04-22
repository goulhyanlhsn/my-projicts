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

$blog_sidebar_layout = Vimart_Minimal_Market::vimart_minimal_market_get_option( 'vimart_minimal_market_blog_sidebar_layout', 'left' );

$sidebar_isset = wp_get_sidebars_widgets();
$sidebar_id    = 'widget-area';

if ( empty( $sidebar_isset[ $sidebar_id ] ) ) {
	$blog_sidebar_layout = 'full';
}

$main_container_classes = array( 'main-container' );
$main_content_classes   = array( 'main-content', 'col-12' );

if ( $blog_sidebar_layout != 'full' ) {
	$main_container_classes[] = $blog_sidebar_layout . '-sidebar has-sidebar';
	$main_content_classes[]   = 'col-xl-9 col-lg-8';
} else {
	$main_container_classes[] = 'no-sidebar';
}
?>

    <main id="content" class="<?php echo esc_attr( implode( ' ', $main_container_classes ) ); ?>">
        <div class="container">
            <div class="row">
                <div class="<?php echo esc_attr( implode( ' ', $main_content_classes ) ); ?>">
					<?php if ( have_posts() ) : ?>
						<?php do_action( 'minimal_market_before_blog_content' ); ?>
                        <div class="blog-standard content-post">
							<?php while ( have_posts() ) : the_post(); ?>
                                <article <?php post_class( 'post-item' ); ?>>
                                    <div class="post-standard post-inner">
										<?php if ( has_post_thumbnail() ) { ?>
                                            <div class="post-thumb">
												<?php the_post_thumbnail( 'full' ); ?>
                                            </div>
										<?php } ?>
                                        <div class="post-info">
                                            <h2 class="post-title"><a
                                                        href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                            <div class="post-meta">
                                                <div class="post-author">
                                                    <span><?php echo esc_html__( 'By:', 'vimart-minimal-market' ); ?></span>
                                                    <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta( 'user_nicename' ) ) ); ?>"><?php the_author(); ?></a>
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
                                        </div>
                                        <div class="post-content">
											<?php echo esc_html( wp_trim_words( apply_filters( 'the_excerpt', get_the_excerpt() ), 50, '...' ) ); ?>
                                        </div>
                                        <a href="<?php the_permalink(); ?>"
                                           class="readmore"><?php echo esc_html__( 'Read more', 'vimart-minimal-market' ); ?>
                                        </a>
                                    </div>
                                </article>
							<?php endwhile;
							wp_reset_postdata(); ?>
                        </div>
						<?php
						global $wp_query;
						$max = $wp_query->max_num_pages;
						// Don't print empty markup if there's only one page.
						if ( $max >= 2 ) {
							echo wp_kses_post( get_the_posts_pagination(
								array(
									'screen_reader_text' => '&nbsp;',
									'before_page_number' => '',
									'prev_text'          => '<span class="fa fa-angle-left"></span>',
									'next_text'          => '<span class="fa fa-angle-right"></span>',
								)
							) );
						}
						?>
					<?php else :
						get_template_part( 'content', 'none' );
					endif; ?>
                </div>
				<?php if ( $blog_sidebar_layout != 'full' ) {
					if ( is_active_sidebar( $sidebar_id ) ) : ?>
                        <div class="sidebar col-xl-3 col-lg-4 col-12">
                            <div id="widget-area" class="widget-area sidebar-blog">
								<?php dynamic_sidebar( $sidebar_id ); ?>
                            </div>
                        </div>
					<?php endif;
				} ?>
            </div>
        </div>
    </main>
<?php get_footer();
