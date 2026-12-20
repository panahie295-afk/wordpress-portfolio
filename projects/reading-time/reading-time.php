<?php
/**
 * Plugin Name: Reading Time
 * Description: Shows an estimated reading time on single blog posts.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: MIT
 * Text Domain: reading-time
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rt_append_reading_time( $content ) {
	if ( is_admin() || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$text = wp_strip_all_tags( $content );
	preg_match_all( '/[\p{L}\p{N}]+/u', $text, $matches );
	$word_count    = count( $matches[0] );
	$reading_mins  = max( 1, (int) ceil( $word_count / 200 ) );
	$reading_label = sprintf(
		_n( '%d min read', '%d mins read', $reading_mins, 'reading-time' ),
		$reading_mins
	);

	return $content . '<p class="reading-time">' . esc_html( $reading_label ) . '</p>';
}
add_filter( 'the_content', 'rt_append_reading_time', 20 );
