<?php
/**
 * Innovkraft Landing Theme Functions and Definitions
 */

if ( ! function_exists( 'innovkraft_setup' ) ) {
    function innovkraft_setup() {
        // Add default posts and comments RSS feed links to head.
        add_theme_support( 'automatic-feed-links' );

        // Let WordPress manage the document title.
        add_theme_support( 'title-tag' );

        // Enable support for Post Thumbnails on posts and pages.
        add_theme_support( 'post-thumbnails' );
    }
}
add_action( 'after_setup_theme', 'innovkraft_setup' );

/**
 * Enqueue scripts and styles.
 */
function innovkraft_scripts() {
    // Enqueue primary stylesheet
    wp_enqueue_style( 'innovkraft-style', get_stylesheet_uri(), array(), '1.0.0' );

    // Enqueue primary javascript file (with jQuery dependency if needed, but we'll use vanilla JS for lightweight performance)
    wp_enqueue_script( 'innovkraft-script', get_template_directory_uri() . '/script.js', array(), '1.0.0', true );

    // Localize the script with data (like the AJAX URL and security nonces)
    wp_localize_script( 'innovkraft-script', 'innovkraft_ajax_obj', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'innovkraft_auth_nonce' )
    ) );
}
add_action( 'wp_enqueue_scripts', 'innovkraft_scripts' );

/**
 * AJAX Handler for User Registration
 */
function innovkraft_ajax_register() {
    // Verify nonce for security
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'innovkraft_auth_nonce' ) ) {
        wp_send_json_error( array( 'message' => 'Security check failed. Please refresh and try again.' ) );
    }

    // Sanitize input fields
    $username = isset( $_POST['username'] ) ? sanitize_user( $_POST['username'] ) : '';
    $email    = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
    $password = isset( $_POST['password'] ) ? $_POST['password'] : '';

    // Validate inputs
    if ( empty( $username ) || empty( $email ) || empty( $password ) ) {
        wp_send_json_error( array( 'message' => 'All fields are required.' ) );
    }

    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
    }

    if ( strlen( $password ) < 6 ) {
        wp_send_json_error( array( 'message' => 'Password must be at least 6 characters long.' ) );
    }

    // Check if user already exists
    if ( username_exists( $username ) ) {
        wp_send_json_error( array( 'message' => 'Username already exists.' ) );
    }

    if ( email_exists( $email ) ) {
        wp_send_json_error( array( 'message' => 'Email address is already registered.' ) );
    }

    // Register user
    $user_id = wp_create_user( $username, $password, $email );

    if ( is_wp_error( $user_id ) ) {
        wp_send_json_error( array( 'message' => $user_id->get_error_message() ) );
    }

    // Auto-login the user after registration
    $creds = array(
        'user_login'    => $username,
        'user_password' => $password,
        'remember'      => true
    );
    $user = wp_signon( $creds, is_ssl() );

    if ( is_wp_error( $user ) ) {
        wp_send_json_error( array( 'message' => 'Registration succeeded, but auto-login failed. Please login manually.' ) );
    }

    wp_send_json_success( array( 'message' => 'Registration successful! Redirecting...' ) );
}
add_action( 'wp_ajax_nopriv_custom_register', 'innovkraft_ajax_register' );


/**
 * AJAX Handler for User Login
 */
function innovkraft_ajax_login() {
    // Verify nonce for security
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'innovkraft_auth_nonce' ) ) {
        wp_send_json_error( array( 'message' => 'Security check failed. Please refresh and try again.' ) );
    }

    // Sanitize input fields
    $username = isset( $_POST['username'] ) ? sanitize_user( $_POST['username'] ) : '';
    $password = isset( $_POST['password'] ) ? $_POST['password'] : '';
    $remember = isset( $_POST['remember'] ) && $_POST['remember'] === 'true';

    // Validate inputs
    if ( empty( $username ) || empty( $password ) ) {
        wp_send_json_error( array( 'message' => 'Username and password are required.' ) );
    }

    // Authenticate user
    $creds = array(
        'user_login'    => $username,
        'user_password' => $password,
        'remember'      => $remember
    );
    $user = wp_signon( $creds, is_ssl() );

    if ( is_wp_error( $user ) ) {
        wp_send_json_error( array( 'message' => 'Invalid username or password. Please try again.' ) );
    }

    wp_send_json_success( array( 'message' => 'Login successful! Redirecting...' ) );
}
add_action( 'wp_ajax_nopriv_custom_login', 'innovkraft_ajax_login' );
add_action( 'wp_ajax_custom_login', 'innovkraft_ajax_login' );
