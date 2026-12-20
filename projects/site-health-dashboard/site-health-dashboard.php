<?php
/**
 * Plugin Name: Site Health Dashboard
 * Description: Adds a compact overview of published content to the WordPress admin.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: MIT
 * Text Domain: site-health-dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function shd_register_dashboard_page() {
	add_dashboard_page(
		esc_html__( 'Site Overview', 'site-health-dashboard' ),
		esc_html__( 'Site Overview', 'site-health-dashboard' ),
		'manage_options',
		'site-health-dashboard',
		'shd_render_dashboard_page'
	);
}
add_action( 'admin_menu', 'shd_register_dashboard_page' );

function shd_render_dashboard_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to view this page.', 'site-health-dashboard' ) );
	}

	$post_counts = wp_count_posts( 'post' );
	$page_counts = wp_count_posts( 'page' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Site Overview', 'site-health-dashboard' ); ?></h1>
		<p><?php esc_html_e( 'A quick summary of published content on this site.', 'site-health-dashboard' ); ?></p>
		<ul>
			<li><?php printf( esc_html__( 'Published posts: %d', 'site-health-dashboard' ), absint( $post_counts->publish ) ); ?></li>
			<li><?php printf( esc_html__( 'Published pages: %d', 'site-health-dashboard' ), absint( $page_counts->publish ) ); ?></li>
		</ul>
	</div>
	<?php
}
