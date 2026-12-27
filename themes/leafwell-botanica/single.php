<?php
/**
 * Single post template.
 *
 * @package Leafwell_Botanica
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content-main" class="lw-main">
	<div class="lw-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'lw-single-article' ); ?>>
				<header class="entry-header">
			<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
					<div class="entry-meta">
			<?php echo esc_html( get_the_date() ); ?>
			<?php
			if ( has_category() ) {
				echo ' &middot; ';
				the_category( ', ' );
			}
			?>
					</div>
				</header>

			<?php if ( has_post_thumbnail() ) : ?>
					<figure class="lw-single-thumb alignwide"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>

				<div class="entry-content">
			<?php
			the_content();
			wp_link_pages(
				array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'leafwell-botanica' ),
					'after'  => '</div>',
				)
			);
			?>
				</div>

				<footer class="entry-footer">
			<?php the_tags( '<span class="lw-tags">', ', ', '</span>' ); ?>
				</footer>
			</article>

			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
