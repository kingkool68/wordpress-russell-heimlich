<?php
/**
 * Site header template controller
 *
 * @package RH
 */

$context = array(
	'site_url'    => home_url( '/' ),
	'site_title'  => get_bloginfo( 'name' ),
	'contact_url' => home_url( '/contact/' ),
);
Sprig::out( 'header.twig', $context );
