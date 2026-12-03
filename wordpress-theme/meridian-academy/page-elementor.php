<?php
/**
 * Template Name: Meridian Elementor Full Width
 * Description: Full-width page template designed for Elementor Flexbox Container landing pages.
 *
 * @package MeridianAcademy
 */

get_header();
?>
<main id="main-content">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php
get_footer();
