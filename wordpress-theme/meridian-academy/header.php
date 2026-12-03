<?php
/**
 * Theme Header Template
 *
 * @package MeridianAcademy
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to main content', 'meridian-academy' ); ?></a>

<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) : ?>
<div class="announcement-bar" role="region" aria-label="<?php esc_attr_e( 'Curriculum announcement', 'meridian-academy' ); ?>">
	<div class="container announcement-inner">
		<span class="announcement-pill"><?php esc_html_e( 'New Cohort', 'meridian-academy' ); ?></span>
		<p>
			<?php esc_html_e( 'Spring Wealth Architecture & Equity Compensation Cohort opens soon —', 'meridian-academy' ); ?>
			<a href="#contact"><?php esc_html_e( 'reserve a seat', 'meridian-academy' ); ?></a>.
		</p>
	</div>
</div>

<header class="site-header" id="site-header">
	<div class="container header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<svg class="brand-mark" width="34" height="34" viewBox="0 0 36 36" fill="none" aria-hidden="true">
				<rect width="36" height="36" rx="9" fill="#0B132B"/>
				<path d="M9 24.5L15 16.5L20 20.5L27 11" stroke="#10B981" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"/>
				<circle cx="27" cy="11" r="2.5" fill="#10B981"/>
			</svg>
			<span class="brand-text">
				<strong><?php esc_html_e( 'Meridian', 'meridian-academy' ); ?></strong>
				<span><?php esc_html_e( 'Financial Academy', 'meridian-academy' ); ?></span>
			</span>
		</a>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'meridian-academy' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'nav-list',
						'depth'          => 1,
					)
				);
			} else {
				?>
				<ul class="nav-list">
					<li><a href="#services" class="nav-link"><?php esc_html_e( 'Services', 'meridian-academy' ); ?></a></li>
					<li><a href="#resources" class="nav-link"><?php esc_html_e( 'Resources', 'meridian-academy' ); ?></a></li>
					<li><a href="#calculator" class="nav-link"><?php esc_html_e( 'Planner', 'meridian-academy' ); ?></a></li>
					<li><a href="#curriculum" class="nav-link"><?php esc_html_e( 'Curriculum', 'meridian-academy' ); ?></a></li>
					<li><a href="#contact" class="nav-link"><?php esc_html_e( 'Contact', 'meridian-academy' ); ?></a></li>
				</ul>
				<?php
			}
			?>
		</nav>

		<div class="header-actions">
			<a href="#resources" class="btn btn-ghost btn-sm hide-mobile"><?php esc_html_e( 'Free Toolkit', 'meridian-academy' ); ?></a>
			<a href="#contact" class="btn btn-primary btn-sm"><?php esc_html_e( 'Book Consultation', 'meridian-academy' ); ?></a>
			<button
				type="button"
				class="menu-toggle"
				id="menu-toggle"
				aria-expanded="false"
				aria-controls="mobile-nav"
				aria-label="<?php esc_attr_e( 'Open navigation menu', 'meridian-academy' ); ?>"
			>
				<span class="menu-bar"></span>
				<span class="menu-bar"></span>
				<span class="menu-bar"></span>
			</button>
		</div>
	</div>

	<div class="mobile-nav" id="mobile-nav" hidden>
		<nav aria-label="<?php esc_attr_e( 'Mobile navigation', 'meridian-academy' ); ?>">
			<ul class="mobile-nav-list">
				<li><a href="#services" class="mobile-nav-link"><?php esc_html_e( 'Services', 'meridian-academy' ); ?></a></li>
				<li><a href="#resources" class="mobile-nav-link"><?php esc_html_e( 'Learning Resources', 'meridian-academy' ); ?></a></li>
				<li><a href="#calculator" class="mobile-nav-link"><?php esc_html_e( 'Compounding Planner', 'meridian-academy' ); ?></a></li>
				<li><a href="#curriculum" class="mobile-nav-link"><?php esc_html_e( 'Curriculum Tracks', 'meridian-academy' ); ?></a></li>
				<li><a href="#outcomes" class="mobile-nav-link"><?php esc_html_e( 'Learner Outcomes', 'meridian-academy' ); ?></a></li>
				<li><a href="#contact" class="mobile-nav-link"><?php esc_html_e( 'Contact Us', 'meridian-academy' ); ?></a></li>
			</ul>
			<div class="mobile-nav-cta">
				<a href="#contact" class="btn btn-primary btn-block"><?php esc_html_e( 'Book Free Consultation', 'meridian-academy' ); ?></a>
				<a href="#resources" class="btn btn-secondary btn-block"><?php esc_html_e( 'Browse Free Guides', 'meridian-academy' ); ?></a>
			</div>
		</nav>
	</div>
</header>
<?php endif; ?>
