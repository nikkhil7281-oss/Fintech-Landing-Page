<?php
/**
 * Theme Footer Template
 *
 * @package MeridianAcademy
 */
?>
<?php if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) : ?>
<footer class="site-footer">
	<div class="container footer-grid">
		<div class="footer-brand">
			<a href="#top" class="brand brand-footer">
				<svg class="brand-mark" width="32" height="32" viewBox="0 0 36 36" fill="none" aria-hidden="true">
					<rect width="36" height="36" rx="9" fill="#14213D"/>
					<path d="M9 24.5L15 16.5L20 20.5L27 11" stroke="#10B981" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round"/>
					<circle cx="27" cy="11" r="2.5" fill="#10B981"/>
				</svg>
				<span class="brand-text">
					<strong><?php esc_html_e( 'Meridian', 'meridian-academy' ); ?></strong>
					<span><?php esc_html_e( 'Financial Academy', 'meridian-academy' ); ?></span>
				</span>
			</a>
			<p><?php esc_html_e( 'Independent financial education, practical wealth models, and evidence-based literacy programs for individuals and organizations.', 'meridian-academy' ); ?></p>
		</div>

		<div class="footer-col">
			<h4><?php esc_html_e( 'Programs', 'meridian-academy' ); ?></h4>
			<ul>
				<li><a href="#services"><?php esc_html_e( '1-on-1 Coaching', 'meridian-academy' ); ?></a></li>
				<li><a href="#services"><?php esc_html_e( 'Portfolio Bootcamps', 'meridian-academy' ); ?></a></li>
				<li><a href="#services"><?php esc_html_e( 'Corporate Wellness', 'meridian-academy' ); ?></a></li>
				<li><a href="#services"><?php esc_html_e( 'Founder Clinics', 'meridian-academy' ); ?></a></li>
			</ul>
		</div>

		<div class="footer-col">
			<h4><?php esc_html_e( 'Resources', 'meridian-academy' ); ?></h4>
			<ul>
				<li><a href="#resources"><?php esc_html_e( 'Index Playbook', 'meridian-academy' ); ?></a></li>
				<li><a href="#resources"><?php esc_html_e( 'Cash-Flow Ledger', 'meridian-academy' ); ?></a></li>
				<li><a href="#calculator"><?php esc_html_e( 'Compounding Planner', 'meridian-academy' ); ?></a></li>
				<li><a href="#curriculum"><?php esc_html_e( 'Curriculum Framework', 'meridian-academy' ); ?></a></li>
			</ul>
		</div>

		<div class="footer-col">
			<h4><?php esc_html_e( 'Academy', 'meridian-academy' ); ?></h4>
			<ul>
				<li><a href="#outcomes"><?php esc_html_e( 'Learner Outcomes', 'meridian-academy' ); ?></a></li>
				<li><a href="#contact"><?php esc_html_e( 'Book Consultation', 'meridian-academy' ); ?></a></li>
				<li><a href="mailto:hello@meridianacademy.io">hello@meridianacademy.io</a></li>
			</ul>
		</div>
	</div>

	<div class="container footer-bottom">
		<p>&copy; <span id="current-year"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> <?php bloginfo( 'name' ); ?>.</p>
		<p class="disclaimer"><?php esc_html_e( 'Educational content only — not personalized investment, legal, or tax advice.', 'meridian-academy' ); ?></p>
	</div>
</footer>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
