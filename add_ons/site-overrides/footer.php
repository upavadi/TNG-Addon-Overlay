<?php
global $tngdomain, $tng_version;

$footerBaseUrl = htmlspecialchars(rtrim($tngdomain, '/') . '/', ENT_QUOTES, 'UTF-8');
$footerTngVersion = isset($tng_version) ? $tng_version : '14';
$privacyStatementUrl = $footerBaseUrl . 'add_ons/privacy-policy.php';
?>
<footer class="site-footer" role="contentinfo">
	<div class="site-footer-main">
		<div class="site-footer-about">
			<h2>Upadhyaya Family &amp; Relatives</h2>
			<p>A closed family community. Details of living people are shown only to approved members.</p>
			<ul class="site-footer-about-links">
				<li><a href="<?php echo $footerBaseUrl; ?>suggest.php">Contact Us</a></li>
				<li><a href="<?php echo $footerBaseUrl; ?>newacctform.php">Request Access</a></li>
			</ul>
		</div>

		<nav class="site-footer-group" aria-label="Explore the site">
			<h2>Explore</h2>
			<ul>
				<li><a href="<?php echo $footerBaseUrl; ?>add_ons/y_today_3.php">Family events around today</a></li>
				<li><a href="<?php echo $footerBaseUrl; ?>anniversaries.php">Anniversaries</a></li>
				<li><a href="<?php echo $footerBaseUrl; ?>add_ons/search-names.php">Quick Search</a></li>
				<li><a href="<?php echo $footerBaseUrl; ?>calendar.php">Calendar</a></li>
			</ul>
		</nav>

		<nav class="site-footer-group" aria-label="Family history">
			<h2>Family history</h2>
			<ul>
				<li><a href="<?php echo $footerBaseUrl; ?>browsebranches.php">Family tree charts</a></li>
				<li><a href="<?php echo $footerBaseUrl; ?>surnames.php">Surname index</a></li>
				<li><a href="<?php echo $footerBaseUrl; ?>browsealbums.php">Photo albums</a></li>
				<li><a href="<?php echo $footerBaseUrl; ?>statistics.php">Statistics</a></li>
			</ul>
		</nav>
	</div>

	<div class="site-footer-bottom">
		<p>&copy; <?php echo date('Y'); ?> Upadhyaya Family &amp; Relatives</p>
		<p>With sincere thanks to Bahul and Mayur.</p>
		<p>Powered by TNG v.<?php echo htmlspecialchars((string)$footerTngVersion, ENT_QUOTES, 'UTF-8'); ?>, by Darrin Lythgoe. &copy; 2001-<?php echo date('Y'); ?>.</p>
		<p>
			<a href="<?php echo htmlspecialchars($privacyStatementUrl, ENT_QUOTES, 'UTF-8'); ?>">Privacy policy</a>
		</p>
	</div>
</footer>
