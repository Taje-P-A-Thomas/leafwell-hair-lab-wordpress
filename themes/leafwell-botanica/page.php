<?php
/**
 * Page template.
 *
 * @package Leafwell_Botanica
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content-main" class="lw-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'lw-page-article' ); ?>>
			<div class="entry-content">
		<?php
		the_content();
		wp_link_pages(
			array(
				'before' => '<div class="lw-container page-links">' . esc_html__( 'Pages:', 'leafwell-botanica' ),
				'after'  => '</div>',
			)
		);
		?>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			echo '<div class="lw-container">';
			comments_template();
			echo '</div>';
		}
	endwhile;
	?>
</main>
<?php
get_footer();
