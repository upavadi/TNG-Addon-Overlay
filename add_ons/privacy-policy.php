<?php
$nologin = 1;
$cms['tngpath'] = "../";
include("../tng_begin.php");

$title = "Privacy Policy";
$flags['noicons'] = true;
tng_header($title, $flags);

$contactUrl = rtrim($tngdomain, '/') . '/suggest.php';
$contactUrlHtml = htmlspecialchars($contactUrl, ENT_QUOTES, 'UTF-8');
?>

<main class="privacy-policy-page">
	<h1><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>
	<p class="privacy-policy-updated">Last reviewed: 10 December 2026</p>

	<h2>Who is responsible for this site?</h2>
	<p>Upadhyaya Family &amp; Relatives is a family-history website maintained by Mahesh Upadhyaya. For privacy questions or requests, contact Mahesh using the <a href="<?php echo $contactUrlHtml; ?>">Contact Us form</a> or email <a href="mailto:mahesh@upavadi.net">mahesh@upavadi.net</a>.</p>

	<h2>What information does the site use?</h2>
	<ul>
		<li><strong>Account and access information:</strong> details supplied when requesting or using an account, such as your name, username, email address and optional contact details, along with the account permissions needed to provide access.</li>
		<li><strong>Family-history information:</strong> names, dates, places, relationships, notes, sources and media entered or maintained by administrators and contributors. Some records may concern living people.</li>
		<li><strong>Messages and suggestions:</strong> your contact details and the information you provide through a contact, account-request or correction form, so the site administrator can respond and review the request.</li>
		<li><strong>Technical information:</strong> the website and hosting environment may process page requests, timestamps, browser details and network identifiers for operation, security and troubleshooting.</li>
		<li><strong>Photographs and other media:</strong> images and documents added by authorised contributors. These may contain identifying details or embedded location information.</li>
	</ul>

	<h2>Why is information used?</h2>
	<p>Information is used to maintain the family-history archive, create and administer member accounts, apply access restrictions, respond to messages and corrections, and operate and protect the website. Information may be provided by you, by a family member or contributor, or obtained from historical and other sources.</p>
	<p>We use personal information where a lawful basis applies. Depending on the circumstances, this may include our legitimate interests in maintaining and protecting the family archive, steps taken at your request when you apply for an account, consent where it is specifically requested, or a legal obligation. Information about living people that is especially sensitive is used only where an additional lawful condition applies.</p>

	<h2>Information about living people</h2>
	<p>Some family-history records may include information about living people. TNG privacy settings and account permissions are used to restrict access to private details. If you submit information about another living person, share only information that is appropriate and necessary. Contact the site administrator if you have a concern about a record.</p>

	<h2>Cookies and browser storage</h2>
	<p>TNG and PHP use cookies to support sessions, sign-in and site preferences. Blocking or deleting these cookies may prevent sign-in or other session-based features from working. If a page embeds content from another service, that service may also use cookies under its own privacy and cookie settings.</p>

	<h2>External links and embedded content</h2>
	<p>Some pages may link to or display content hosted by another service, such as a video, image or map. When you follow an external link or load embedded content, that provider may receive technical information from your browser and process it under its own privacy information.</p>

	<h2>Who may receive information?</h2>
	<p>Family-history information is available according to the site's public and private settings and account permissions. The site administrator and authorised contributors may access information to maintain the archive. The hosting and email providers may process information needed to operate the site and deliver messages. Information is not sold. It may also be disclosed where required by law.</p>

	<h2>How long is information kept?</h2>
	<p>Account details, messages, suggestions and technical logs are kept for as long as needed for their purposes, site security and any legal obligations. Family-history records may be retained as part of the ongoing archive, with access to private information about living people restricted.</p>

	<h2>Your choices and rights</h2>
	<p>Depending on the circumstances, you may ask for access to your personal information, correction, deletion or restriction of its use. You may also have the right to object to certain processing or to receive information you provided in a portable format. These rights are subject to legal conditions and exceptions. If a particular use is based on your consent, you may withdraw it; this does not affect processing carried out before withdrawal.</p>
	<p>To make a request, use the <a href="<?php echo $contactUrlHtml; ?>">Contact Us form</a>. The site administrator may need to confirm your identity before responding. You may complain to the UK's <a href="https://ico.org.uk/make-a-complaint/" rel="noopener noreferrer" target="_blank">Information Commissioner's Office</a>.</p>

	<h2>Automated decisions</h2>
	<p>The site does not use personal information to make solely automated decisions that have legal or similarly significant effects on you.</p>

	<h2>Keeping this notice up to date</h2>
	<p>This notice should be reviewed when the site's features, data use, hosting or contact arrangements change.</p>
</main>

<?php tng_footer(""); ?>
