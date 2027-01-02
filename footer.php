<?php
/**
 * Site footer template controller
 *
 * @package RH
 */

$social_links = array(
	array(
		'url'   => 'https://bsky.app/profile/kingkool68.com',
		'label' => 'Bluesky',
	),
	array(
		'url'   => 'https://mastodon.social/@kingkool68',
		'label' => 'Mastodon',
	),
	array(
		'url'   => 'https://github.com/kingkool68',
		'label' => 'GitHub',
	),
	array(
		'url'   => 'https://www.linkedin.com/in/kingkool68/',
		'label' => 'LinkedIn',
	),
	array(
		'url'   => 'https://www.instagram.com/kingkool68/',
		'label' => 'Instagram',
	),
	array(
		'url'   => 'https://profiles.wordpress.org/kingkool68',
		'label' => 'WordPress.org',
	),
);

$context = array(
	'site_url'     => home_url( '/' ),
	'site_title'   => get_bloginfo( 'name' ),
	'social_links' => $social_links,
	'year'         => wp_date( 'Y' ),
);
Sprig::out( 'footer.twig', $context );
