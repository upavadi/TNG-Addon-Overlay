<?php
global $text, $currentuser, $currentuserdesc, $cms, $allow_admin, $subroot, $tmp, $homepage;
include("config.php");

/*****Header Links *******/	
// Dynamically calculate the base URL one level up
//$baseUrl =  $_SERVER['HTTP_HOST'] . dirname(dirname($_SERVER['PHP_SELF']));go
$topLogo = $tngdomain . "/img/logo_14.png"; 	
$login_title = "Log In";
$login_path = $tngdomain . "login.php";
//$google_title = "Log In with Google";
//$google_path = "userpage-2.php";
$register_title = "Request Access";
$register_path = $tngdomain. "newacctform.php";
$personId = "";
if ($currentuser) {
    $personId = ($_SESSION['mypersonID']);
    $login_title = "Log Out";
    $login_path = $tngdomain . "logout.php";
   // $google_title = "";
    //$google_path = "";
    $register_title = "My Page";
    $register_path = $tngdomain . "getperson.php?personID=$personId";
}
//var_dump(__DIR__);
?> 
<link rel="stylesheet" href="<?php echo $tngdomain; ?>/add_ons/custom-menu/topmenu-menu.css">
<link rel="stylesheet" href="<?php echo $tngdomain; ?>/css/TngHomePage.css">
<link rel="stylesheet" href="<?php echo $tngdomain; ?>/css/templatestyle.css">
<header class="topHeader">
    <div class="brand-section">
        <div class="topLogo-section">
            <a href="<?php echo $tngdomain; ?>"><img src="<?php echo $topLogo; ?>" alt="Logo" class="logo"></a>
        </div>
        <div class="top-text-content">
            <div class="topTitle">Upadhyaya Family & Relatives</div>
            <p class="topDescription">Our Journey Through Time</p>
        </div>
    </div>

    <!-- Keep the TNG form action and field names unchanged. -->
    <div class="search-section">
        <p class="search-guidance">
            <span>Log in for the complete name search.</span>
            <span>For women, enter the maiden name as the last name.</span>
        </p>
        <form action="search.php" method="get">
            <table class="header-search-form" border="0" cellspacing="5" cellpadding="0">
                <tr>
                    <td><label for="header-firstname"><?php echo $text['mnufirstname']; ?><input id="header-firstname" type="text" name="myfirstname" size="14"></label></td>
                    <td><label for="header-lastname"><?php echo $text['mnulastname']; ?><input id="header-lastname" type="text" name="mylastname" size="14"></label></td>
                    <td><input type="hidden" name="mybool" value="AND" /><input type="hidden" name="offset" value="0" /><input type="submit" name="search" value="<?php echo $text['mnusearch']; ?>" /></td>
                </tr>
            </table>
        </form>
    </div>

</header>

<?php 

//global $allow_admin, $currentuser;
$jsonFilePath = __DIR__ . '/add_ons/custom-menu/topmenu-json1.json';
$json = file_get_contents($jsonFilePath);

if ($json !== false) {
    $menuItems = json_decode($json, true);
} else {
    $menuItems = null;
}

if ($menuItems !== null && json_last_error() === JSON_ERROR_NONE) {
    echo '<div class="hamburger" onclick="toggleMenu()"></div>'; // Hamburger button
    echo '<div class="menu" tabindex="0">';
    if (isset($menuItems['items'])) {
        renderMenu($menuItems['items'], $currentuser, $allow_admin);
        echo '<div class="menu-account-links">';
        echo '<a href="' . htmlspecialchars($login_path, ENT_QUOTES, $session_charset) . '">' . htmlspecialchars($login_title, ENT_QUOTES, $session_charset) . '</a>';
        echo '<span class="menu-account-separator" aria-hidden="true">|</span>';
        echo '<a href="' . htmlspecialchars($register_path, ENT_QUOTES, $session_charset) . '">' . htmlspecialchars($register_title, ENT_QUOTES, $session_charset) . '</a>';
        echo '</div>';
    } else {
        echo '<p>No menu items available.</p>';
    }
    echo '</div>';
} else {
    echo $json === false
        ? 'Unable to read menu JSON file.'
        : 'Error decoding JSON: ' . json_last_error_msg();
}

function renderMenu($menuItems, $currentuser, $allow_admin) {
     global $tngdomain;
    foreach ($menuItems as $menuItem) {
        if (Visibility($menuItem, $currentuser, $allow_admin)) {
            echo '<div class="menu-item" tabindex="0">';
            echo '<a href="' . $menuItem['url'] . '">' . $menuItem['name'] . '</a>';
            if (!empty($menuItem['subitems'])) {
                echo '<div class="submenu">';
               renderSubMenu($menuItem['subitems'], $currentuser, $allow_admin);
                echo '</div>';
            }
            echo '</div>';
        }
    }
}

function renderSubMenu($subItems, $currentuser, $allow_admin) {
    global $tngdomain;
    foreach ($subItems as $subItem) {
        if (Visibility($subItem, $currentuser, $allow_admin)) {
            // Prepend $tngdomain if url is relative
            $url = (strpos($subItem['url'], 'http') === 0) ? $subItem['url'] : rtrim($tngdomain, '/') . '/' . ltrim($subItem['url'], '/');
            echo '<div class="submenu-item" tabindex="0">';
            echo '<a href="' . $url . '">' . $subItem['name'] . '</a>';
            echo '</div>';
        }
    }
}

function Visibility($visibility, $currentuser, $allow_admin) {
    if ($visibility['visAll']) {
        return true;
    } elseif ($visibility['visAdmin'] && $allow_admin) {
        return true;
    } elseif ($visibility['visLoggedIn'] && $currentuser) {
        return true;
    } else {
        return false;
    }
}
?>

<script>
    function toggleMenu() {
        const hamburger = document.querySelector('.hamburger');
        const menu = document.querySelector('.menu');
        hamburger.classList.toggle('active');
        menu.style.display = menu.style.display === 'none' || menu.style.display === '' ? 'flex' : 'none';
    }
</script>

</body>

</html>
