<?php
/**
 * Front Page Template
 * Renders Elementor layout if edited with Elementor; otherwise loads the built-in landing sections.
 *
 * @package MeridianAcademy
 */

get_header();
?>
<main id="main-content">
	<?php
	$is_elementor_page = false;
	if ( have_posts() ) {
		while ( have_posts() ) {
			the_post();
			if ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->documents->get( get_the_ID() )->is_built_with_elementor() ) {
				$is_elementor_page = true;
				the_content();
			}
		}
	}

	if ( ! $is_elementor_page ) {
		get_template_part( 'template-parts/homepage', 'sections' );
	}
	?>
</main>
<?php
get_footer();
