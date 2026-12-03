<?php
/**
 * Main Index Fallback Template
 *
 * @package MeridianAcademy
 */

get_header();
?>
<main id="main-content" class="section">
	<div class="container">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class(); ?>>
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				</article>
				<?php
			endwhile;
		else :
			get_template_part( 'template-parts/homepage', 'sections' );
		endif;
		?>
	</div>
</main>
<?php
get_footer();
