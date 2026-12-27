<?php
/**
 * Leafwell Botanica functions and definitions.
 *
 * A bespoke theme base for Leafwell Scents. Standards-compliant so every
 * plugin (the Leafwell hub, WooCommerce, GenerateBlocks, etc.)
 * keeps working: it fires wp_head()/wp_footer(), renders the_content(),
 * registers menus and widget areas, and adds WooCommerce support.
 *
 * @package Leafwell_Botanica
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LEAFWELL_BOTANICA_VERSION', '1.0.2' );

if ( ! function_exists( 'leafwell_botanica_setup' ) ) :
	function leafwell_botanica_setup() {
		load_theme_textdomain( 'leafwell-botanica', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 120,
				'width'       => 360,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
				'navigation-widgets',
			)
		);
		add_theme_support( 'customize-selective-refresh-widgets' );

		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'wp-block-styles' );

		// WooCommerce (harmless if the plugin is not active).
		add_theme_support( 'woocommerce' );
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'leafwell-botanica' ),
				'footer'  => __( 'Footer Menu', 'leafwell-botanica' ),
			)
		);

		add_editor_style( 'style.css' );
	}
endif;
add_action( 'after_setup_theme', 'leafwell_botanica_setup' );

function leafwell_botanica_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'leafwell_botanica_content_width', 1180 );
}
add_action( 'after_setup_theme', 'leafwell_botanica_content_width', 0 );

/**
 * Widget areas.
 */
function leafwell_botanica_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'leafwell-botanica' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Blog sidebar.', 'leafwell-botanica' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer column number. */
				'name'          => sprintf( __( 'Footer %d', 'leafwell-botanica' ), $i ),
				'id'            => 'footer-' . $i,
				'description'   => __( 'Footer widget column.', 'leafwell-botanica' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h3 class="widget-title">',
				'after_title'   => '</h3>',
			)
		);
	}
}
add_action( 'widgets_init', 'leafwell_botanica_widgets_init' );

/**
 * Enqueue styles and scripts.
 */
function leafwell_botanica_assets() {
	// Google Fonts: DM Serif Display (botanical display) + Inter (body) — matches the brand plugin.
	// phpcs:disable WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google Fonts URLs carry no version; adding ?ver would only defeat caching.
	wp_enqueue_style(
		'leafwell-botanica-fonts',
		'https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);
	// phpcs:enable WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'leafwell-botanica-style', get_stylesheet_uri(), array(), LEAFWELL_BOTANICA_VERSION );

	wp_enqueue_script(
		'leafwell-botanica-nav',
		get_template_directory_uri() . '/assets/navigation.js',
		array(),
		LEAFWELL_BOTANICA_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'leafwell_botanica_assets' );

/**
 * Inline SVG favicon (green leaf on cream) — no media upload needed.
 */
function leafwell_botanica_favicon() {
	if ( function_exists( 'get_site_icon_url' ) && get_site_icon_url() ) {
		return;
	} // respect a Site Icon if one is set.
	$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">'
	. '<rect width="48" height="48" rx="12" fill="#123524"/>'
	. '<path d="M24 11 C33 14 36 23 33 34 C23 35 15 30 15 20 C19 21 23 24 26 30 C25 23 22 16 24 11 Z" fill="#6FCF97"/>'
	. '</svg>';
	echo '<link rel="icon" href="data:image/svg+xml,' . rawurlencode( $svg ) . '">' . "\n";
}
add_action( 'wp_head', 'leafwell_botanica_favicon', 2 );

/**
 * One-tap "Try the demo account" auto-login (concept site convenience).
 *
 * Visiting any URL with ?demo_login=1 logs the visitor into a pre-created
 * sample customer account (role "customer", no admin rights) and sends them to
 * the WooCommerce account area, so reviewers can see the logged-in experience
 * without a password. No credentials are entered or exposed.
 */
function leafwell_botanica_demo_login() {
	// The demo button is a plain link (it signs in to a sample customer account), so there is no nonce to check.
	if ( empty( $_GET['demo_login'] ) || is_user_logged_in() ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$user = get_user_by( 'login', 'demo' );
	if ( ! $user ) {
		return;
	}
	$roles = (array) $user->roles;
	// Safety: only ever auto-login a plain customer/subscriber, never an admin,
	// and never an account that can write or manage anything (whatever its role is called).
	if ( array_intersect( $roles, array( 'administrator', 'editor', 'shop_manager' ) ) || user_can( $user, 'edit_posts' ) ) {
		return;
	}
	wp_set_auth_cookie( $user->ID, false );
	$dest = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' );
	wp_safe_redirect( $dest ? $dest : home_url( '/' ) );
	exit;
}
add_action( 'init', 'leafwell_botanica_demo_login' );

/**
 * WooCommerce: swap the default content wrappers for the theme's container.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function leafwell_botanica_wc_wrapper_start() {
	echo '<div class="lw-main"><div class="lw-container"><main id="main" class="site-main lw-woocommerce">';
}
add_action( 'woocommerce_before_main_content', 'leafwell_botanica_wc_wrapper_start', 10 );

function leafwell_botanica_wc_wrapper_end() {
	echo '</main></div></div>';
}
add_action( 'woocommerce_after_main_content', 'leafwell_botanica_wc_wrapper_end', 10 );

/**
 * Fallback menu when no primary menu is assigned.
 */
function leafwell_botanica_primary_menu_fallback() {
	echo '<ul><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'leafwell-botanica' ) . '</a></li></ul>';
}

/**
 * Body classes keyed to template.
 */
function leafwell_botanica_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'lw-front';
	}
	if ( is_page() ) {
		$classes[] = 'lw-page';
	}
	if ( is_singular( 'post' ) ) {
		$classes[] = 'lw-single';
	}
	if ( is_archive() || is_home() || is_search() ) {
		$classes[] = 'lw-archive';
	}
	return $classes;
}
add_filter( 'body_class', 'leafwell_botanica_body_classes' );
