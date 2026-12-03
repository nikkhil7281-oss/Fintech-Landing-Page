<?php
/**
 * Meridian Financial Academy — Theme Setup, Optimizations & Elementor Integration
 *
 * @package MeridianAcademy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MERIDIAN_VERSION', '1.0.0' );

/**
 * Register theme supports and navigation menus.
 */
function meridian_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 48, 'width' => 180, 'flex-height' => true, 'flex-width' => true ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'meridian-academy' ),
			'footer'  => __( 'Footer Navigation', 'meridian-academy' ),
		)
	);
}
add_action( 'after_setup_theme', 'meridian_theme_setup' );

/**
 * Enqueue optimized stylesheets and deferred scripts.
 */
function meridian_enqueue_assets() {
	wp_enqueue_style(
		'meridian-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'meridian-main',
		get_template_directory_uri() . '/assets/css/styles.css',
		array( 'meridian-fonts' ),
		MERIDIAN_VERSION
	);

	wp_enqueue_script(
		'meridian-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		MERIDIAN_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_localize_script(
		'meridian-main',
		'meridianAjax',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'meridian_contact_nonce' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'meridian_enqueue_assets' );

/**
 * Speed & Core Web Vitals optimizations: remove unused WordPress head bloat.
 */
function meridian_performance_cleanup() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
}
add_action( 'init', 'meridian_performance_cleanup' );

/**
 * Dequeue Dashicons on the frontend for unauthenticated visitors.
 */
function meridian_dequeue_frontend_dashicons() {
	if ( ! is_user_logged_in() ) {
		wp_deregister_style( 'dashicons' );
	}
}
add_action( 'wp_enqueue_scripts', 'meridian_dequeue_frontend_dashicons' );

/**
 * Register Elementor Pro Theme Builder locations when Elementor Pro is active.
 */
function meridian_register_elementor_locations( $elementor_theme_manager ) {
	if ( method_exists( $elementor_theme_manager, 'register_all_core_location' ) ) {
		$elementor_theme_manager->register_all_core_location();
	}
}
add_action( 'elementor/theme/register_locations', 'meridian_register_elementor_locations' );

/**
 * Handle consultation contact form AJAX submissions securely.
 */
function meridian_handle_contact_submission() {
	check_ajax_referer( 'meridian_contact_nonce', 'nonce' );

	$full_name = isset( $_POST['fullName'] ) ? sanitize_text_field( wp_unslash( $_POST['fullName'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$interest  = isset( $_POST['interest'] ) ? sanitize_text_field( wp_unslash( $_POST['interest'] ) ) : '';
	$message   = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( strlen( $full_name ) < 2 || ! is_email( $email ) || strlen( $message ) < 10 ) {
		wp_send_json_error(
			array( 'message' => __( 'Please complete all required fields with valid information.', 'meridian-academy' ) ),
			400
		);
	}

	$recipient = get_option( 'admin_email' );
	$subject   = sprintf( '[Meridian Academy] Inquiry from %s (%s)', $full_name, $interest );
	$body      = sprintf( "Name: %s\nEmail: %s\nInterest: %s\n\nMessage:\n%s", $full_name, $email, $interest, $message );
	$headers   = array( sprintf( 'Reply-To: %s <%s>', $full_name, $email ) );

	$sent = wp_mail( $recipient, $subject, $body, $headers );

	if ( ! $sent ) {
		wp_send_json_error(
			array( 'message' => __( 'Mail delivery is currently unavailable. Please email hello@meridianacademy.io.', 'meridian-academy' ) ),
			500
		);
	}

	wp_send_json_success(
		array( 'message' => __( 'Thank you! Your inquiry has been received.', 'meridian-academy' ) )
	);
}
add_action( 'wp_ajax_meridian_contact', 'meridian_handle_contact_submission' );
add_action( 'wp_ajax_nopriv_meridian_contact', 'meridian_handle_contact_submission' );
