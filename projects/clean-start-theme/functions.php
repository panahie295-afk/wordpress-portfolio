<?php
/** Theme setup and assets. */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function clean_start_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'clean_start_setup' );

function clean_start_enqueue_assets() {
	wp_enqueue_style( 'clean-start-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'clean_start_enqueue_assets' );
