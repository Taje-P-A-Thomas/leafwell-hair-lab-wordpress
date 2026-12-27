<?php
/**
 * Post card used in the blog/archive grid.
 *
 * @package Leafwell_Botanica
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'lw-post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
		<?php the_post_thumbnail( 'medium_large' ); ?>
		</a>
	<?php endif; ?>
	<div class="body">
		<span class="lw-eyebrow"><?php echo esc_html( get_the_date() ); ?></span>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
		<p><a class="btn btn-ghost" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'leafwell-botanica' ); ?></a></p>
	</div>
</article>
