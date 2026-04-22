<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package WordPress
 * @subpackage Appliances
 * @since 1.0
 * @version 1.0
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js no-svg">
    <head>
        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="profile" href="//gmpg.org/xfn/11">
		<?php wp_head(); ?>
    </head>
<body <?php body_class(); ?> >
<?php wp_body_open(); ?>
<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#content">
		<?php echo esc_html__( 'Skip to content', 'vimart-minimal-market' ); ?></a>
	<?php
	$class   = array( 'header' );
	$class[] = 'style-01';
	$class[] = 'mobile-style-01';
	?>
    <header id="header" class="<?php echo esc_attr( implode( ' ', $class ) ); ?>">
		<?php
		get_template_part( 'template-parts/header', 'desktop' );
		get_template_part( 'template-parts/header', 'mobile' );
		?>
    </header>
<?php get_template_part( 'template-parts/page', 'banner' );