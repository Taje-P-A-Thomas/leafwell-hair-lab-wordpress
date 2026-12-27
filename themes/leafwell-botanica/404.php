<?php
/**
 * 404 template.
 *
 * @package Leafwell_Botanica
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content-main" class="lw-main">
	<div class="lw-container lw-read" style="text-align:center;padding-block:40px;">
		<span class="lw-eyebrow"><?php esc_html_e( 'Error 404', 'leafwell-botanica' ); ?></span>
		<h1><?php esc_html_e( 'This page has wandered off.', 'leafwell-botanica' ); ?></h1>
		<p><?php esc_html_e( 'The page you were looking for is not here. Try a search or head back home.', 'leafwell-botanica' ); ?></p>
		<?php get_search_form(); ?>
		<p style="margin-top:1.4em;"><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'leafwell-botanica' ); ?></a></p>
	</div>
</main>
<?php
get_footer();
