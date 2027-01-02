<?php
/**
 * Fallback template for a Page with slug /blog/ if not assigned as the Posts page
 *
 * @package RH
 */

$paged = max( 1, (int) get_query_var( 'paged' ) );

$blog_query = new WP_Query(
	array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'paged'          => $paged,
		'posts_per_page' => (int) get_option( 'posts_per_page' ),
	)
);

RH_Posts::out_archive_page(
	array(
		'the_query'   => $blog_query,
		'the_title'   => get_the_title() ? get_the_title() : 'Blog',
		'description' => has_excerpt() ? get_the_excerpt() : '',
	)
);
