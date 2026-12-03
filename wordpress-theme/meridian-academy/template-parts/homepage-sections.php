<?php
/**
 * Default Homepage Sections Template Part
 * Used automatically when Front Page has not been overridden in Elementor.
 *
 * @package MeridianAcademy
 */
?>
<!-- Hero Section -->
<section class="hero-section" id="top">
	<div class="container hero-grid">
		<div class="hero-content">
			<div class="eyebrow-badge">
				<span class="status-dot" aria-hidden="true"></span>
				<span><?php esc_html_e( 'Fiduciary-Grade Financial Education • Zero Product Sales', 'meridian-academy' ); ?></span>
			</div>
			<h1 class="hero-title">
				<?php esc_html_e( 'Make Confident Financial Decisions Backed by Real Frameworks.', 'meridian-academy' ); ?>
			</h1>
			<p class="hero-subtitle">
				<?php esc_html_e( 'Meridian Financial Academy equips professionals, founders, and households with institutional-grade investing literacy, tax-aware planning models, and advisor-led workshops.', 'meridian-academy' ); ?>
			</p>

			<div class="hero-cta-group">
				<a href="#contact" class="btn btn-primary btn-lg">
					<?php esc_html_e( 'Start Your Learning Plan', 'meridian-academy' ); ?>
					<svg width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true">
						<path d="M4.167 10h11.666m0 0L10.833 5m5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
				<a href="#resources" class="btn btn-secondary btn-lg"><?php esc_html_e( 'Explore Free Resources', 'meridian-academy' ); ?></a>
			</div>

			<dl class="hero-metrics" aria-label="<?php esc_attr_e( 'Academy key metrics', 'meridian-academy' ); ?>">
				<div class="metric-item"><dt>Active Learners</dt><dd>42,000+</dd></div>
				<div class="metric-item"><dt>Program Rating</dt><dd>4.9 / 5.0</dd></div>
				<div class="metric-item"><dt>Templates &amp; Labs</dt><dd>120+ Tools</dd></div>
				<div class="metric-item"><dt>Commission Bias</dt><dd>0%</dd></div>
			</dl>
		</div>

		<div class="hero-visual" aria-label="<?php esc_attr_e( 'Interactive portfolio literacy preview', 'meridian-academy' ); ?>">
			<div class="dashboard-card">
				<div class="dash-header">
					<div>
						<span class="dash-label">Sample Wealth Model</span>
						<strong class="dash-title">Long-Term Financial Independence Track</strong>
					</div>
					<span class="dash-badge">+14.2% Savings Rate</span>
				</div>
				<div class="dash-kpis">
					<div class="kpi-box">
						<span class="kpi-name">Projected 10Y Portfolio</span>
						<strong class="kpi-value">$486,400</strong>
						<span class="kpi-delta positive">On target (+8.4% vs baseline)</span>
					</div>
					<div class="kpi-box">
						<span class="kpi-name">Emergency Runway</span>
						<strong class="kpi-value">7.5 Months</strong>
						<span class="kpi-delta">High-yield reserve funded</span>
					</div>
				</div>
				<div class="dash-chart-wrap">
					<div class="chart-caption">
						<span>Compounded Net Trajectory</span>
						<span>Tax-Advantaged + Brokerage</span>
					</div>
					<svg class="dash-chart" viewBox="0 0 420 150" role="img" aria-label="Sample 10-year financial growth trajectory curve">
						<defs>
							<linearGradient id="wpChartFill" x1="0" y1="0" x2="0" y2="1">
								<stop offset="0%" stop-color="#10B981" stop-opacity="0.28"/>
								<stop offset="100%" stop-color="#10B981" stop-opacity="0.01"/>
							</linearGradient>
						</defs>
						<g stroke="#E2E8F0" stroke-dasharray="3 3" stroke-width="1">
							<line x1="0" y1="30" x2="420" y2="30"/>
							<line x1="0" y1="75" x2="420" y2="75"/>
							<line x1="0" y1="120" x2="420" y2="120"/>
						</g>
						<path d="M0,126 C70,118 130,104 195,84 C260,64 335,44 420,18 L420,145 L0,145 Z" fill="url(#wpChartFill)"/>
						<path d="M0,126 C70,118 130,104 195,84 C260,64 335,44 420,18" fill="none" stroke="#059669" stroke-width="3" stroke-linecap="round"/>
						<path d="M0,132 C85,126 165,118 245,106 C315,96 365,86 420,76" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 4"/>
						<circle cx="420" cy="18" r="5" fill="#059669" stroke="#FFFFFF" stroke-width="2"/>
					</svg>
				</div>
				<div class="dash-allocation">
					<div class="alloc-row"><span>Global Equity Index</span><div class="alloc-bar"><span style="width:65%"></span></div><strong>65%</strong></div>
					<div class="alloc-row"><span>Treasury &amp; Fixed Income</span><div class="alloc-bar"><span style="width:22%"></span></div><strong>22%</strong></div>
					<div class="alloc-row"><span>Liquid Cash Reserve</span><div class="alloc-bar"><span style="width:13%"></span></div><strong>13%</strong></div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Trust Strip -->
<section class="trust-strip" aria-label="<?php esc_attr_e( 'Curriculum standards and partners', 'meridian-academy' ); ?>">
	<div class="container trust-inner">
		<p class="trust-label">Aligned with global financial literacy frameworks</p>
		<ul class="trust-logos">
			<li>FinLit Standard</li>
			<li>OpenLedger Lab</li>
			<li>FounderCFO Guild</li>
			<li>WealthEd Forum</li>
			<li>CFA Prep Alliance</li>
		</ul>
	</div>
</section>

<!-- Services -->
<section class="section" id="services">
	<div class="container">
		<div class="section-header">
			<span class="section-eyebrow">Our Services</span>
			<h2 class="section-title">Practical Financial Education Built for Real Life</h2>
			<p class="section-subtitle">Whether you are structuring equity compensation, building an investment policy, or equipping an entire workforce, every program pairs clear theory with usable spreadsheets.</p>
		</div>
		<div class="services-grid">
			<article class="service-card">
				<h3>1-on-1 Financial Coaching</h3>
				<p>Private, conflict-free coaching sessions to audit cash flow, structure debt payoff, and map retirement milestones.</p>
				<ul class="service-features">
					<li>Custom net-worth &amp; cash-flow audit</li>
					<li>Tax-advantaged account prioritization</li>
					<li>Quarterly accountability check-ins</li>
				</ul>
				<a href="#contact" class="card-link">Schedule diagnostic &rarr;</a>
			</article>
			<article class="service-card featured-card">
				<div class="card-badge">Most Popular</div>
				<h3>Portfolio &amp; Tax Bootcamps</h3>
				<p>Six-week live cohorts teaching asset allocation, low-cost indexing, rebalancing discipline, and tax-loss harvesting.</p>
				<ul class="service-features">
					<li>Weekly live workshops + Q&amp;A</li>
					<li>Personal Investment Policy Statement</li>
					<li>Lifetime access to model updates</li>
				</ul>
				<a href="#contact" class="card-link">Join next cohort &rarr;</a>
			</article>
			<article class="service-card">
				<h3>Corporate Financial Wellness</h3>
				<p>Turnkey financial literacy workshops for high-growth teams navigating 401(k) plans, RSUs, ISOs, and benefits.</p>
				<ul class="service-features">
					<li>Interactive team seminars &amp; clinics</li>
					<li>Equity &amp; compensation demystification</li>
					<li>Anonymous employee pulse reporting</li>
				</ul>
				<a href="#contact" class="card-link">Request team brief &rarr;</a>
			</article>
			<article class="service-card">
				<h3>Founder Finance Clinics</h3>
				<p>Focused financial education for founders and operators covering runway modeling, treasury yield, and personal liquidity.</p>
				<ul class="service-features">
					<li>18-month cash-runway templates</li>
					<li>QSBS &amp; secondary sale basics</li>
					<li>Treasury &amp; risk-management frameworks</li>
				</ul>
				<a href="#contact" class="card-link">Explore founder track &rarr;</a>
			</article>
		</div>
	</div>
</section>

<!-- Learning Resources -->
<section class="section section-alt" id="resources">
	<div class="container">
		<div class="section-header-row">
			<div class="section-header">
				<span class="section-eyebrow">Learning Resources</span>
				<h2 class="section-title">Open Toolkits, Playbooks &amp; Models</h2>
				<p class="section-subtitle">Start building fluency today with peer-reviewed guides, spreadsheet models, and short video briefings.</p>
			</div>
			<div class="resource-filters" role="tablist" aria-label="Filter learning resources by category">
				<button type="button" class="filter-btn active" role="tab" aria-selected="true" data-filter="all">All</button>
				<button type="button" class="filter-btn" role="tab" aria-selected="false" data-filter="playbook">Playbooks</button>
				<button type="button" class="filter-btn" role="tab" aria-selected="false" data-filter="toolkit">Toolkits</button>
				<button type="button" class="filter-btn" role="tab" aria-selected="false" data-filter="workshop">Workshops</button>
			</div>
		</div>
		<div class="resources-grid" id="resources-grid">
			<article class="resource-card" data-category="playbook">
				<div class="resource-meta"><span class="tag tag-emerald">Playbook</span><span class="read-time">12 min read</span></div>
				<h3>The Index Portfolio Architecture Guide</h3>
				<p>Learn how to design a globally diversified, low-fee portfolio aligned with your risk capacity and time horizon.</p>
				<a href="#contact" class="resource-action">Request PDF Guide &rarr;</a>
			</article>
			<article class="resource-card" data-category="toolkit">
				<div class="resource-meta"><span class="tag tag-navy">Spreadsheet</span><span class="read-time">Excel &amp; Sheets</span></div>
				<h3>Automated Cash-Flow &amp; Runway Ledger</h3>
				<p>Track fixed obligations, savings velocity, and emergency fund targets in a zero-bloat monthly template.</p>
				<a href="#contact" class="resource-action">Get Template Copy &rarr;</a>
			</article>
			<article class="resource-card" data-category="workshop">
				<div class="resource-meta"><span class="tag tag-amber">Workshop</span><span class="read-time">38 min video</span></div>
				<h3>Equity Compensation: RSUs, ISOs &amp; AMT</h3>
				<p>Step-by-step breakdown of vesting schedules, withholding gaps, 83(b) elections, and concentration risk rules.</p>
				<a href="#contact" class="resource-action">Watch Briefing &rarr;</a>
			</article>
			<article class="resource-card" data-category="playbook">
				<div class="resource-meta"><span class="tag tag-emerald">Playbook</span><span class="read-time">9 min read</span></div>
				<h3>Tax-Drag &amp; Asset Location Matrix</h3>
				<p>Where to hold bonds, REITs, and broad equities across 401(k), Roth, HSA, and taxable brokerage accounts.</p>
				<a href="#contact" class="resource-action">Read Playbook &rarr;</a>
			</article>
			<article class="resource-card" data-category="toolkit">
				<div class="resource-meta"><span class="tag tag-navy">Calculator</span><span class="read-time">Interactive Lab</span></div>
				<h3>Debt Avalanche vs. Liquidity Modeler</h3>
				<p>Compare after-tax investment returns against student loan and mortgage rates before accelerating payoff.</p>
				<a href="#calculator" class="resource-action">Launch Planner Below &rarr;</a>
			</article>
			<article class="resource-card" data-category="workshop">
				<div class="resource-meta"><span class="tag tag-amber">Workshop</span><span class="read-time">45 min video</span></div>
				<h3>Treasury Ladders &amp; Inflation Protection</h3>
				<p>Practical guide to structuring short-term T-Bills, TIPS, and high-yield cash reserves during rate shifts.</p>
				<a href="#contact" class="resource-action">Access Replay &rarr;</a>
			</article>
		</div>
	</div>
</section>

<!-- Compounding Planner -->
<section class="section" id="calculator">
	<div class="container">
		<div class="planner-shell">
			<div class="planner-info">
				<span class="section-eyebrow">Interactive Learning Lab</span>
				<h2 class="section-title">Test How Consistency Compounds</h2>
				<p>Adjust your starting balance, monthly contribution, time horizon, and expected annual return to visualize how time and fee discipline shape long-term wealth.</p>
				<form class="planner-controls" id="compound-form" aria-label="Compound growth calculator">
					<div class="control-group"><div class="control-label-row"><label for="calc-initial">Initial Balance</label><output id="out-initial" for="calc-initial">$15,000</output></div><input type="range" id="calc-initial" min="0" max="150000" step="1000" value="15000"></div>
					<div class="control-group"><div class="control-label-row"><label for="calc-monthly">Monthly Contribution</label><output id="out-monthly" for="calc-monthly">$1,200</output></div><input type="range" id="calc-monthly" min="100" max="10000" step="100" value="1200"></div>
					<div class="control-group"><div class="control-label-row"><label for="calc-years">Time Horizon</label><output id="out-years" for="calc-years">15 Years</output></div><input type="range" id="calc-years" min="3" max="35" step="1" value="15"></div>
					<div class="control-group"><div class="control-label-row"><label for="calc-rate">Expected Annual Return</label><output id="out-rate" for="calc-rate">7.0%</output></div><input type="range" id="calc-rate" min="2" max="11" step="0.5" value="7"></div>
				</form>
			</div>
			<div class="planner-results" aria-live="polite">
				<span class="result-eyebrow">Projected Portfolio Value</span>
				<strong class="result-total" id="calc-total">$423,418</strong>
				<div class="result-breakdown-bar" aria-hidden="true"><div class="bar-principal" id="bar-principal" style="width:55%"></div><div class="bar-growth" id="bar-growth" style="width:45%"></div></div>
				<div class="result-stats">
					<div class="stat-box"><span class="stat-dot principal-dot"></span><div><span class="stat-label">Total Contributions</span><strong id="calc-contributed">$231,000</strong></div></div>
					<div class="stat-box"><span class="stat-dot growth-dot"></span><div><span class="stat-label">Compounded Growth</span><strong id="calc-growth">$192,418</strong></div></div>
				</div>
				<p class="planner-note">Illustrative pre-tax monthly compounding model for educational purposes.</p>
				<a href="#contact" class="btn btn-primary btn-block">Build Your Custom Plan With an Educator</a>
			</div>
		</div>
	</div>
</section>

<!-- Curriculum -->
<section class="section section-dark" id="curriculum">
	<div class="container">
		<div class="section-header centered">
			<span class="section-eyebrow eyebrow-light">Structured Methodology</span>
			<h2 class="section-title text-white">From Financial Uncertainty to Repeatable Systems</h2>
			<p class="section-subtitle text-muted-light">Our three-stage framework strips away jargon and builds lasting competence in under six weeks.</p>
		</div>
		<div class="steps-grid">
			<article class="step-card"><span class="step-number">01</span><h3>Diagnose Your Baseline</h3><p>Map assets, liabilities, tax brackets, and fixed burn rate into a single clear balance sheet within 45 minutes.</p></article>
			<article class="step-card"><span class="step-number">02</span><h3>Architect Your Rules</h3><p>Draft a written Investment Policy Statement covering liquidity tiers, asset mix, and automated contribution rules.</p></article>
			<article class="step-card"><span class="step-number">03</span><h3>Execute &amp; Stress-Test</h3><p>Run drawdown simulations, rebalance efficiently, and conduct semi-annual reviews with zero emotional guesswork.</p></article>
		</div>
	</div>
</section>

<!-- Outcomes -->
<section class="section" id="outcomes">
	<div class="container">
		<div class="section-header centered">
			<span class="section-eyebrow">Learner Outcomes</span>
			<h2 class="section-title">Trusted by Engineers, Founders &amp; Families</h2>
		</div>
		<div class="testimonials-grid">
			<blockquote class="testimonial-card"><p class="quote-text">&ldquo;I used to keep 60% of my net worth in company stock. Meridian&rsquo;s equity clinic gave me a concrete diversification schedule that saved us from a huge tax surprise.&rdquo;</p><footer class="quote-author"><span class="avatar" aria-hidden="true">DR</span><div><strong>Devika Rao</strong><span>Staff Product Engineer, Seattle</span></div></footer></blockquote>
			<blockquote class="testimonial-card"><p class="quote-text">&ldquo;No sales pitches for high-fee funds. Just clean math, transparent checklists, and spreadsheets I still use every single quarter.&rdquo;</p><footer class="quote-author"><span class="avatar" aria-hidden="true">MT</span><div><strong>Marcus Thorne</strong><span>Co-Founder, Northbeam Analytics</span></div></footer></blockquote>
			<blockquote class="testimonial-card"><p class="quote-text">&ldquo;Bringing Meridian in for our 85-person team transformed our benefits participation. Employees finally understood HSA advantages and 401(k) matching.&rdquo;</p><footer class="quote-author"><span class="avatar" aria-hidden="true">EL</span><div><strong>Elena Lindqvist</strong><span>VP of People, LatticeGrid</span></div></footer></blockquote>
		</div>
	</div>
</section>

<!-- Contact -->
<section class="section section-alt" id="contact">
	<div class="container contact-grid">
		<div class="contact-info">
			<span class="section-eyebrow">Get in Touch</span>
			<h2 class="section-title">Start Your Financial Education Journey</h2>
			<p class="section-subtitle">Request a free 20-minute curriculum consultation, ask about corporate workshops, or request any of our downloadable modeling templates.</p>
			<ul class="contact-highlights">
				<li><strong>Response SLA</strong><span>Within 1 business day from a lead educator</span></li>
				<li><strong>Direct Email</strong><span><a href="mailto:hello@meridianacademy.io">hello@meridianacademy.io</a></span></li>
				<li><strong>Advisory Ethics</strong><span>100% fee-only education &mdash; we never sell financial products</span></li>
			</ul>
		</div>
		<div class="contact-form-card">
			<form id="contact-form" class="contact-form" novalidate>
				<div class="form-row">
					<div class="form-field"><label for="full-name">Full Name <span aria-hidden="true">*</span></label><input type="text" id="full-name" name="fullName" autocomplete="name" placeholder="Alex Morgan" required><span class="field-error" id="error-full-name" role="alert"></span></div>
					<div class="form-field"><label for="email">Email Address <span aria-hidden="true">*</span></label><input type="email" id="email" name="email" autocomplete="email" placeholder="alex@company.com" required><span class="field-error" id="error-email" role="alert"></span></div>
				</div>
				<div class="form-field"><label for="interest">Program or Resource Interest</label><select id="interest" name="interest"><option value="coaching">1-on-1 Financial Coaching</option><option value="bootcamp">Portfolio &amp; Tax Bootcamp</option><option value="corporate">Corporate Financial Wellness</option><option value="founder">Founder Finance Clinic</option><option value="resources">Free Toolkits &amp; Playbooks</option></select></div>
				<div class="form-field"><label for="message">How can we help? <span aria-hidden="true">*</span></label><textarea id="message" name="message" rows="4" placeholder="Tell us about your current goals, team size, or the toolkit you would like to access..." required></textarea><span class="field-error" id="error-message" role="alert"></span></div>
				<div class="form-checkbox"><input type="checkbox" id="consent" name="consent" required><label for="consent">I agree to receive educational resources and consultation follow-up from Meridian Financial Academy.</label></div>
				<span class="field-error" id="error-consent" role="alert"></span>
				<button type="submit" class="btn btn-primary btn-lg btn-block" id="contact-submit">Send Inquiry</button>
				<div class="form-status" id="form-status" role="status" aria-live="polite" hidden></div>
			</form>
		</div>
	</div>
</section>
