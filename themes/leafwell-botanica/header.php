<?php
/**
 * Header template.
 *
 * @package Leafwell_Botanica
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'leafwell-botanica' ); ?></a>

<div id="page">
	<header class="lw-header" role="banner">
		<div class="lw-container lw-header-inner">
			<div class="lw-brand">
				<a class="lw-brand-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="lw-mark" aria-hidden="true">
						<svg width="42" height="42" viewBox="0 0 48 48" role="img" focusable="false">
							<circle cx="24" cy="24" r="23" fill="#123524"></circle>
							<path d="M24 11 C33 14 36 23 33 34 C23 35 15 30 15 20 C19 21 23 24 26 30 C25 23 22 16 24 11 Z" fill="#6FCF97"></path>
						</svg>
					</span>
					<span class="site-title"><?php bloginfo( 'name' ); ?></span>
				</a>
			</div>

			<button class="lw-menu-toggle" aria-controls="lw-primary-nav" aria-expanded="false">
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'leafwell-botanica' ); ?></span>
				<span aria-hidden="true"></span>
			</button>

			<nav id="lw-primary-nav" class="lw-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary', 'leafwell-botanica' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'lw-menu',
						'fallback_cb'    => 'leafwell_botanica_primary_menu_fallback',
						'depth'          => 2,
					)
				);
				?>
			</nav>

			<div class="lw-header-actions">
				<?php if ( ! is_user_logged_in() ) : ?>
					<a class="lw-demo-btn" href="<?php echo esc_url( add_query_arg( 'demo_login', '1', home_url( '/' ) ) ); ?>" rel="nofollow"><?php esc_html_e( 'Try the demo account', 'leafwell-botanica' ); ?></a>
				<?php endif; ?>
				<button class="lw-search-toggle" aria-controls="lw-search-panel" aria-expanded="false" aria-label="<?php esc_attr_e( 'Search', 'leafwell-botanica' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"></circle><line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line></svg>
				</button>
				<?php if ( class_exists( 'WooCommerce' ) ) : ?>
					<a class="lw-header-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'Cart', 'leafwell-botanica' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<div id="lw-search-panel" class="lw-search-panel" hidden>
			<div class="lw-container"><?php get_search_form(); ?></div>
		</div>
	</header>

	<div id="content">
