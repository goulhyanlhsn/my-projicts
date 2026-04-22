<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
if ( ! is_front_page() && ! is_singular( 'product' ) ) {
	echo '<div class="vimart-minimal-market-breadcrumb">';
	echo '<div class="container">';
	$args = array(
		'container'     => 'div',
		'before'        => '',
		'after'         => '',
		'show_on_front' => true,
		'network'       => false,
		'show_title'    => true,
		'show_browse'   => false,
		'post_taxonomy' => array(),
		'labels'        => array(),
		'echo'          => true,
	);
	do_action( 'vimart_minimal_market_breadcrumb', $args );
	echo '</div>';
	echo '</div>';
}

