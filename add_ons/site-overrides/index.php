<?php
include("tng_begin.php"); 

tng_db_connect($database_host,$database_name,$database_username,$database_password) or exit; 

$flags['noicons'] = true;
$flags['noheader'] = false;
$flags['css'] =
    "<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n"
    ."<link rel=\"stylesheet\" type=\"text/css\" href=\"http://yui.yahooapis.com/3.18.1/build/cssreset-context/cssreset-context-min.css\">\n"
    ."<link rel=\"stylesheet\" type=\"text/css\" href=\"{$tngdomain}/css/TngHomePage.css\">\n"
    ."<link rel=\"stylesheet\" type=\"text/css\" href=\"{$tngdomain}/css/mytngstyle.css\">\n"
    ."<link rel=\"stylesheet\" type=\"text/css\" href=\"{$tngdomain}/add_ons/custom-menu/topmenu-menu.css\">\n"
    ."<link rel=\"stylesheet\" type=\"text/css\" href=\"{$tngdomain}/css/mytngmobile.css\">\n"
    ."<link rel=\"stylesheet\" type=\"text/css\" href=\"{$tngdomain}/css/tngmobile.css\">\n";

tng_header( $text['mnuheader'], $flags );
$tng_url = $_SERVER['REQUEST_URI'];
$tng_login = $tngdomain."login.php";
$tng_contact = $tngdomain."suggest.php";
$tng_register = $tngdomain. "newacctform.php";

/*** Define ancestor variables ****/
$personAncestor1 = $tngdomain . "/getperson.php?personID=I577&tree=upavadi_1";
$imageAncestor1 = $tngdomain . "/photos/deceased/thumb_JatashankerBapuji.jpg";
$ancestorAncestor1 = $tngdomain . "/descend.php?personID=I176&tree=upavadi_1&display=standard&generations=6";

$personAncestor2 = $tngdomain . "/getperson.php?personID=I171&tree=upavadi_1";
$imageAncestor2= $tngdomain . "/photos/deceased/thumb_Rambhaben_Jatashanker_Upadhyaya.jpg";
$ancestorAncestor2 = $tngdomain . "/descend.php?personID=I374&tree=upavadi_1&display=standard&generations=3";

$personAncestor3 = $tngdomain . "/getperson.php?personID=I378&tree=upavadi_1";
$imageAncestor3 = $tngdomain . "/photos/deceased/thumb_Pranshankar_B_Joshi.jpg";
$ancestorAncestor3 = $tngdomain . "/descend.php?personID=I378&tree=upavadi_1&display=standard&generations=3";

$personAncestor4 = $tngdomain . "/getperson.php?personID=I581&tree=upavadi_1";
$imageAncestor4 = $tngdomain . "/photos/deceased/thumb_Dulerai_Pandya.jpg";
$ancestorAncestor4 = $tngdomain . "/descend.php?personID=I481&tree=upavadi_1&display=standard&generations=4";

$personAncestor5 = $tngdomain . "/getperson.php?personID=I580&tree=upavadi_1";
$imageAncestor5 = $tngdomain . "/photos/deceased/thumb_Bhai_KDT_03.jpg";
$ancestorAncestor5 = $tngdomain . "/descend.php?personID=I1589&tree=upavadi_1&display=standard&generations=12";

$personAncestor6 = $tngdomain . "/getperson.php?personID=I582&tree=upavadi_1";
$imageAncestor6 = $tngdomain . "/photos/deceased/thumb_dhankaurBaa.jpg";
$ancestorAncestor6 = $tngdomain . "/descend.php?personID=I152&tree=upavadi_1&display=standard&generations=4";

$personAncestor7 = $tngdomain . "/getperson.php?personID=I250&tree=upavadi_1";
$imageAncestor7 = $tngdomain . "/photos/deceased/thumb_DahyabhaiDesai.jpg";
$ancestorAncestor7 = $tngdomain . "/descend.php?personID=I1081&tree=upavadi_1&display=standard&generations=4";

$personAncestor8 = $tngdomain . "/getperson.php?personID=I592&tree=upavadi_1";
$imageAncestor8 = $tngdomain . "/photos/deceased/thumb_Shantagauri_Desai.jpg";
$ancestorAncestor8 = $tngdomain . "/descend.php?personID=I1366&tree=upavadi_1&display=standard&generations=4";
?>

<!-- "Home Page" (the text for these messages can be found at near the bottom of text.php -->
<p> </p>

<div class="Logo-for-mobile">
	<?php $topLogo = $tngdomain . "/img/logo_14.png"; ?>
        <a href="<?php echo $tngdomain; ?>"><img src="<?php echo $topLogo; ?>" alt="Logo" class="logo"></a>
        <div class="mobile-top-title">
        Upadhyaya Family & Relatives</div>
        <p class="mobile-top-description">Our Journey Through Time</p>
	    <div class="search-section">
        
		<p class="search-guidance">For a complete name search, log in. For women, enter the maiden name as the last name.</p>
        <form action="search.php" method="get">
            <table border="0" cellspacing="5" cellpadding="0">
                <tr>
                    <td><span class="normal"><?php echo $text['mnufirstname']; ?>:</span><input type="text" name="myfirstname" size="14"></td>
                    <td><?php echo $text['mnulastname']; ?>:<input type="text" name="mylastname" size="14"></td>
				</tr>
				<tr>
                    <td><input type="hidden" name="mybool" value="AND" /><input type="hidden" name="offset" value="0" /><input type="submit" name="search" value="<?php echo $text['mnusearch']; ?>" /></td>
                </tr>
            </table>
        </form>
    </div>	
</div>

<!----------------Home page introduction --------------------------------------->
<section class="home-intro" aria-labelledby="home-intro-title">
    <div class="home-intro-copy">
        <?php if ($currentuser): ?>
            <p class="home-intro-eyebrow">Explore the family</p>
            <h1 id="home-intro-title">Welcome back<?php if (trim(strip_tags($currentuserdesc)) !== ''): ?>, <?php echo htmlspecialchars(strip_tags($currentuserdesc), ENT_QUOTES, $session_charset); ?><?php endif; ?></h1>
            <p>Choose one of the eight family profiles below. Select <strong>More</strong> to view that profile's earliest known ancestor.</p>
        <?php else: ?>
            <p class="home-intro-eyebrow">A private family album</p>
            <h1 id="home-intro-title">Welcome. Come and meet the family.</h1>
            <p>Explore the genealogy of the Upadhyaya, Travadi and Trivedi families through photographs, stories and family connections.</p>
        <?php endif; ?>
    </div>

    <aside class="home-intro-card">
        <?php if ($currentuser): ?>
            <h2>Information to share?</h2>
            <p>Have a family update or correction? Contact us. Access to details about living people depends on your approved account access.</p>
            <a class="home-intro-button" href="<?php echo htmlspecialchars($tng_contact, ENT_QUOTES, $session_charset); ?>">Contact Us</a>
        <?php else: ?>
            <h2>Family member?</h2>
            <p>Log in to see the records and photos available to your account, or request access to join the project.</p>
            <div class="home-intro-actions">
                <a class="home-intro-button" href="<?php echo htmlspecialchars($tng_login, ENT_QUOTES, $session_charset); ?>">Log In</a>
                <a class="home-intro-button home-intro-button-secondary" href="<?php echo htmlspecialchars($tng_register, ENT_QUOTES, $session_charset); ?>">Request Access</a>
            </div>
        <?php endif; ?>
    </aside>
</section>


<!-- Ancestors =====================================-->
<!-- Person 1A =====================================-->
<section class="family-charts" aria-labelledby="family-charts-title">
  <p class="family-charts-eyebrow">WHERE IT ALL BEGINS</p>
  <h2 id="family-charts-title">Our Elders</h2>

  <ul class="family-chart-list">
    <li>
	<!--person 1---->	
		<div class="ancestor-card">
			<a href="<?php echo $personAncestor1; ?>">
				<img class="ancestor_image" src="<?php echo $imageAncestor1; ?>" alt="">
				<span class="ancestor">Jatashanker Juthabhai Upadhyaya</span>1891 - 1981
				<span class="family">Upadhyaya Line</span>
			</a>
			<details class="ancestor-details">
				<summary><span class="more-label">More</span><span class="less-label">Less</span></summary>
				<p>Earliest known Ancestor is <a href="<?php echo $ancestorAncestor1; ?>">Popatbhai Upadhyaya</a></p>
			</details>
		</div>
    </li>
<!--person 2---->
    <li>
    	<div class="ancestor-card">
			<a href="<?php echo $personAncestor2; ?>">
				<img class="ancestor_image" src="<?php echo $imageAncestor2; ?>" alt="">
				<span class="ancestor">Rambhaben Vireshwar Vyas
				
			</span>
				<span class="family">Vyas Line</span>
			</a>
			
			<details class="ancestor-details">
				<summary><span class="more-label">More</span><span class="less-label">Less</span></summary>
				<p>Earliest known Ancestor is <a href="<?php echo $ancestorAncestor2; ?>">Vireshwar Vyas</a></p>
			</details>
		</div>
    </li>
    
	<li>
<!--person 3---->	 
		<div class="ancestor-card">
			<a href="<?php echo $personAncestor3; ?>">
				<img class="ancestor_image" src="<?php echo $imageAncestor3; ?>" alt="">
				<span class="ancestor">Pranshanker Bhawanishanker Joshi
				</span>1867 - 1958				<span class="family">Joshi Line</span>
			</a>
			<details class="ancestor-details">
				<summary><span class="more-label">More</span><span class="less-label">Less</span></summary>
				<p>is father-in-law of <a href="<?php echo $personAncestor1; ?>">Jatashanker Juthabhai Upadhyaya</a></p>
			</details>
		</div>
    </li>
	<li>
<!--person 4---->	 
		<div class="ancestor-card">
			<a href="<?php echo $personAncestor4; ?>">
				<img class="ancestor_image" src="<?php echo $imageAncestor4; ?>" alt="">
				<span class="ancestor">Dulerai Tribhovan Pandya
				</span>1900 - 1946
				<span class="family">Pandya Line</span>
			</a>
			<details class="ancestor-details">
				<summary><span class="more-label">More</span><span class="less-label">Less</span></summary>
				<p>Earliest known Ancestor is <a href="<?php echo $ancestorAncestor4; ?>">Trikamji Pandya</a></p>
			</details>
		</div>
    </li>
	<li>
    <!--person 5---->	 
		<div class="ancestor-card">
			<a href="<?php echo $personAncestor5; ?>">
				<img class="ancestor_image" src="<?php echo $imageAncestor5; ?>" alt="">
				<span class="ancestor">Karsanji Dahyabhai Travadi
				</span>1896 - 1961
				<span class="family">Travadi Line</span>
			</a>
			<details class="ancestor-details">
				<summary><span class="more-label">More</span><span class="less-label">Less</span></summary>
				<p>Earliest known Ancestor is <a href="<?php echo $ancestorAncestor5; ?>">Vithalji Travadi</a></p>
			</details>
		</div>
    </li>
	<li>
<!--person 6---->	 
		<div class="ancestor-card">
			<a href="<?php echo $personAncestor6; ?>">
				<img class="ancestor_image" src="<?php echo $imageAncestor6; ?>" alt="">
				<span class="ancestor">Dhankunver Shivshanker Trivedi
				</span>1904 - 1990
				<span class="family">Trivedi Line</span>
			</a>
			<details class="ancestor-details">
				<summary><span class="more-label">More</span><span class="less-label">Less</span></summary>
				<p>Earliest known Ancestor is <a href="<?php echo $ancestorAncestor6; ?>">Ajramer Trivedi</a></p>
			</details>
		</div>
    </li>
	<li>
<!--person 7---->	 
		<div class="ancestor-card">
			<a href="<?php echo $personAncestor7; ?>">
				<img class="ancestor_image" src="<?php echo $imageAncestor7; ?>" alt="">
				<span class="ancestor">Dahyabhai Ranchhodji Desai
				</span>1906 - 1981
				<span class="family">Desai Line</span>
			</a>
			<details class="ancestor-details">
				<summary><span class="more-label">More</span><span class="less-label">Less</span></summary>
				<p>Earliest known Ancestor is <a href="<?php echo $ancestorAncestor7; ?>">Saurambhai Dayalji Desai</a></p>
			</details>
		</div>
    </li>
	<li>
<!--person 8 ---->	 
		<div class="ancestor-card">
			<a href="<?php echo $personAncestor8; ?>">
				<img class="ancestor_image" src="<?php echo $imageAncestor8; ?>" alt="">
				<span class="ancestor">Shantagauri Bhikhabhai Naik
				</span>1911 - 1969
				<span class="family">Naik Line</span>
			</a>
			<details class="ancestor-details">
				<summary><span class="more-label">More</span><span class="less-label">Less</span></summary>
				<p>Earliest known Ancestor is <a href="<?php echo $ancestorAncestor8; ?>">Lallubhai Naik</a></p>
			</details>
		</div>
    </li>

  </ul>
</section>
<!-------------------------------------------------->
<section class="home-on-this-day" aria-labelledby="home-on-this-day-title">
	<div class="home-on-this-day-inner">
		<div class="home-on-this-day-heading">
			<h2 id="home-on-this-day-title">On This Day</h2>
			<a href="add_ons/y_today_3.php">More events</a>
		</div>
		<?php include("add_ons/gone2.php"); ?>
	</div>
</section>

<div class="home-media-row">
	<!-- Random Photo -->
	<div class="welcomeText_1 random-photo">
		<div class="random-photo-inner">
			<h2 class="random-photo-heading">From our archives</h2>
			<?php include("randomphoto.php"); ?>
		</div>
	</div>

	<!-- Top Surnames -->
	<div class="top_surnames">
		<div class="top-surnames-heading">
			<h2>Top surnames</h2>
			<a class="top-surnames-all" href="surnames-all.php">Search all surnames</a>
		</div>
		<?php
		$topSurnameChipMode = true;
		include_once($rootpath."/add_ons/surnames-top10.php");
		?>
	</div>
</div>

<?php
$storyBaseUrl = rtrim($tngdomain, '/') . '/';
$storyItems = array(
	array(
		'title' => 'K. D. Travadi: A Radical Visionary',
		'description' => 'K. D. Travadi’s voice, loud and clear, thundered across the Kenya Legislative Council chamber as he debated the Civil Service White Paper with Tom Mboya in 1960.',
		'image' => $storyBaseUrl . 'add_ons/stories-images/KDT_09.jpg',
		'image_alt' => 'K. D. Travadi',
		'url' => $storyBaseUrl . 'articles/K_D_Travadi_A_Radical_Visionary.php'
	),
	array(
		'title' => 'No Blacks',
		'description' => 'It was standard to see signs saying “No Blacks, No Dogs, No Irish.” In 1968, Mahesh Upadhyaya became the first person in the UK to bring a racial discrimination case to court under the Race Relations Act 1968.',
		'image' => $storyBaseUrl . 'add_ons/stories-images/Mahesh-Upadhyaya1.jpg',
		'image_alt' => 'Mahesh Upadhyaya',
		'url' => $storyBaseUrl . 'articles/noBlacks-nocontent.php'
	),
	array(
		'title' => 'A Classmate of Mahatma Gandhi',
		'description' => 'An historical account based on two Gujarati newspaper articles by Rajendra Dave and Padmanabh Joshi.',
		'image' => $storyBaseUrl . 'add_ons/stories-images/Pranshankar_B_Joshi.jpg',
		'image_alt' => 'Pranshanker B. Joshi',
		'url' => $storyBaseUrl . 'articles/Gandhiji\'s Classmate-rajendra-and-Padmanabh-English.pdf',
		'primary_link_text' => 'Read the combined English translation',
		'more_links' => array(
			array('label' => 'English translation by Padmanabh Joshi', 'url' => $storyBaseUrl . 'articles/Gandhiji\'s Classmate-by-Padmanabh-English.pdf'),
			array('label' => 'English translation by Rajendra Dave: Diwan of Gondal', 'url' => $storyBaseUrl . 'articles/Diwan-of-Gondal-by-Rajendra-Dave-English.pdf'),
			array('label' => 'Combined English translation by Rajendra Dave and Padmanabh Joshi', 'url' => $storyBaseUrl . 'articles/Gandhiji\'s Classmate-rajendra-and-Padmanabh-English.pdf'),
			array('label' => 'Gujarati article by Rajendra Dave', 'url' => $storyBaseUrl . 'histories/Pranshankar_B.Joshi_1.php'),
			array('label' => 'Gujarati article by Padmanabh Joshi', 'url' => $storyBaseUrl . 'histories/Pranshankar_B.Joshi_2.php')
		)
	),
	array(
		'title' => 'Our Bapuji',
		'description' => 'This extract traces Jatashanker (“Bapuji”), son of Juthabhai Upadhyaya, through his teaching career, family life, and years in Aden.',
		'image' => $storyBaseUrl . 'add_ons/stories-images/Jatashanker Bapuji B02.jpg',
		'image_alt' => 'Jatashanker Juthabhai Upadhyaya',
		'url' => $storyBaseUrl . 'articles/Our-Bapuji-Jatashanker-Upadhyaya-English.pdf'
	)
);

$featuredStoryCount = 4;
$storyTotal = count($storyItems);
if ($storyTotal > $featuredStoryCount) {
	// Rotate the featured set once per day when more stories are added.
	$storyRotationDate = date('Y-m-d');
	usort($storyItems, function ($storyA, $storyB) use ($storyRotationDate) {
		return strcmp(
			hash('sha256', $storyRotationDate . $storyA['url']),
			hash('sha256', $storyRotationDate . $storyB['url'])
		);
	});
}
$featuredStories = array_slice($storyItems, 0, min($featuredStoryCount, count($storyItems)));
?>
<section class="home-stories" aria-labelledby="home-stories-title">
	<p class="home-stories-eyebrow">FROM OUR ARCHIVE</p>
	<h2 id="home-stories-title">Stories &amp; Articles</h2>
	<div class="home-story-list">
		<?php foreach ($featuredStories as $story): ?>
			<article class="home-story-card">
				<a class="home-story-image-link" href="<?php echo htmlspecialchars($story['url'], ENT_QUOTES, $session_charset); ?>">
					<img class="home-story-image" src="<?php echo htmlspecialchars($story['image'], ENT_QUOTES, $session_charset); ?>" alt="<?php echo htmlspecialchars($story['image_alt'], ENT_QUOTES, $session_charset); ?>" loading="lazy" decoding="async">
				</a>
				<div class="home-story-copy">
					<h3 class="home-story-title"><?php echo htmlspecialchars($story['title'], ENT_QUOTES, $session_charset); ?></h3>
					<p><?php echo htmlspecialchars($story['description'], ENT_QUOTES, $session_charset); ?><?php if (!empty($story['primary_link_text'])): ?> <a class="home-story-primary-link" href="<?php echo htmlspecialchars($story['url'], ENT_QUOTES, $session_charset); ?>"><?php echo htmlspecialchars($story['primary_link_text'], ENT_QUOTES, $session_charset); ?></a><?php endif; ?></p>
					<?php if (!empty($story['more_links'])): ?>
						<details class="home-story-more-details">
							<summary>More</summary>
							<ul>
								<?php foreach ($story['more_links'] as $storyLink): ?>
									<li><a href="<?php echo htmlspecialchars($storyLink['url'], ENT_QUOTES, $session_charset); ?>"><?php echo htmlspecialchars($storyLink['label'], ENT_QUOTES, $session_charset); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</details>
					<?php else: ?>
						<a class="home-story-more" href="<?php echo htmlspecialchars($story['url'], ENT_QUOTES, $session_charset); ?>">More</a>
					<?php endif; ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
	<p class="home-stories-all"><a href="<?php echo htmlspecialchars($storyBaseUrl . 'articles/articles-list.php', ENT_QUOTES, $session_charset); ?>">View all stories and articles</a></p>
</section>

<?php
tng_footer( "" );
?>
