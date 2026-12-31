<?php
/**
 * Single blog post template controller
 *
 * @package RH
 */

setup_postdata( get_post() );

$post_obj    = get_post();
$date_values = RH_Helpers::get_date_values( $post_obj->post_date );

$updated_display_date = '';
$updated_machine_date = '';
if ( get_the_modified_date( 'Y-m-d', $post_obj ) !== get_the_date( 'Y-m-d', $post_obj ) ) {
	$updated_values       = RH_Helpers::get_date_values( $post_obj->post_modified );
	$updated_display_date = $updated_values->display_date;
	$updated_machine_date = $updated_values->machine_date;
}

$posts_page_id = (int) get_option( 'page_for_posts' );
$blog_url      = $posts_page_id > 0 ? get_permalink( $posts_page_id ) : home_url( '/blog/' );

$breadcrumbs = RH_Breadcrumbs::render(
	array(
		'items' => array(
			(object) array(
				'text' => 'Home',
				'url'  => home_url( '/' ),
			),
			(object) array(
				'text' => 'Blog',
				'url'  => $blog_url,
			),
			(object) array(
				'text' => get_the_title( $post_obj ),
				'url'  => get_permalink( $post_obj ),
			),
		),
	)
);

$categories_raw = get_the_category( $post_obj->ID );
$categories     = array();
if ( ! empty( $categories_raw ) && ! is_wp_error( $categories_raw ) ) {
	foreach ( $categories_raw as $category ) {
		if ( 'uncategorized' === $category->slug ) {
			continue;
		}
		$categories[] = array(
			'name' => $category->name,
			'url'  => get_category_link( $category->term_id ),
		);
	}
}

$author_id     = (int) $post_obj->post_author;
$author_name   = get_the_author_meta( 'display_name', $author_id );
$author_bio    = get_the_author_meta( 'description', $author_id );
$author_avatar = get_avatar( $author_id, 64, '', $author_name );

$context = array(
	'breadcrumbs'          => $breadcrumbs,
	'the_title'            => get_the_title( $post_obj ),
	'the_dek'              => has_excerpt( $post_obj ) ? get_the_excerpt( $post_obj ) : '',
	'the_content'          => apply_filters( 'the_content', get_the_content() ),
	'display_date'         => $date_values->display_date,
	'display_datetime'     => $date_values->display_datetime,
	'machine_date'         => $date_values->machine_date,
	'updated_display_date' => $updated_display_date,
	'updated_machine_date' => $updated_machine_date,
	'categories'           => $categories,
	'rss_url'              => get_bloginfo( 'rss2_url' ),
	'rss_icon'             => RH_SVG::get_icon( 'rss' ),
	'author_name'          => $author_name,
	'author_bio'           => $author_bio,
	'author_avatar'        => $author_avatar,
	'contact_url'          => home_url( '/contact/' ),
	'comments_section'     => RH_Comments::render_comments_section_by_post( $post_obj ),
);
Sprig::out( 'single.twig', $context );
