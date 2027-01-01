<?php
/**
 * Footer template.
 *
 * @package Leafwell_Botanica
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	</div><!-- #content -->

	<footer class="lw-footer" role="contentinfo">
		<div class="lw-container lw-footer-top">
			<div class="lw-footer-about">
				<div class="lw-brand">
					<span class="lw-mark" aria-hidden="true">
						<svg width="38" height="38" viewBox="0 0 48 48" role="img" focusable="false">
							<circle cx="24" cy="24" r="23" fill="#187F3F"></circle>
							<path d="M24 11 C33 14 36 23 33 34 C23 35 15 30 15 20 C19 21 23 24 26 30 C25 23 22 16 24 11 Z" fill="#DFF6E6"></path>
						</svg>
					</span>
					<span class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></span>
				</div>
				<?php $leafwell_botanica_tagline = get_bloginfo( 'description', 'display' ); ?>
				<p class="lw-footer-tagline"><?php echo $leafwell_botanica_tagline ? esc_html( $leafwell_botanica_tagline ) : esc_html__( 'Plant-powered scalp and hair care, formulated by a trichologist.', 'leafwell-botanica' ); ?></p>
				<?php
				if ( is_active_sidebar( 'footer-1' ) ) {
					dynamic_sidebar( 'footer-1' );
				}
				?>
			</div>

			<div class="lw-footer-col">
				<h3 class="widget-title"><?php esc_html_e( 'Menu', 'leafwell-botanica' ); ?></h3>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'lw-footer-menu',
							'depth'          => 1,
						)
					);
				} elseif ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'menu_class'     => 'lw-footer-menu',
							'depth'          => 1,
						)
					);
				} elseif ( is_active_sidebar( 'footer-2' ) ) {
					dynamic_sidebar( 'footer-2' );
				}
				?>
			</div>

			<div class="lw-footer-col">
				<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
					<?php dynamic_sidebar( 'footer-3' ); ?>
				<?php else : ?>
					<h3 class="widget-title"><?php esc_html_e( 'Accepted payments', 'leafwell-botanica' ); ?></h3>
					<ul class="lw-pay">
						<li>Visa</li>
						<li>Mastercard</li>
						<li>PayPal</li>
					</ul>
				<?php endif; ?>
			</div>
		</div>

		<div class="lw-footer-bottom lw-container">
			<span>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> &middot; <?php esc_html_e( 'Designed and Developed by Tajé Pierre André Thomas', 'leafwell-botanica' ); ?></span>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
