<?php
$userdirectory = "userscripts";

if (strpos($_SERVER['SCRIPT_NAME'], $userdirectory) > 0 ) {
//the script is being called from the $userdirectory directory
include_once("../begin.php");
if( !$cms['support'] )
	$cms['tngpath'] = "../";
include_once($cms['tngpath'] . "$custommeta");

	} else {

//the script is being called from the TNG directory or as an include
//include_once("begin.php");
if( !$cms['support'] )
	$cms['tngpath'] = "";
}

//Changed by Mahesh
//tng_db_connect($database_host,$database_name,$database_username,$database_password) or exit;
$db = tng_db_connect($database_host,$database_name,$database_username,$database_password) or exit;

//END OF BLOCK FOR STANDALONE OPERATION OF SCRIPT

$search_url = getURL( "search", 1 );

?>

<?php

	$wherestr = "WHERE lastname != \"\" and lastname != \"[--?--]\""; //this suppresses "[no surname]" and [--?--] from the list - Roger 20 Nov 2004
	
$topnum = 6;
$query = "SELECT lastname, binary(lastname) as binlast, count(lastname ) as lncount FROM $people_table $wherestr GROUP BY binlast ORDER by lncount DESC, binlast LIMIT $topnum";

//$result = mysql_query($query) or die ("$text[cannotexecutequery]: $query");
$result = $db->query($query) or die ("$text[cannotexecutequery]: $query");
if( $result ) {
	echo '<div class="top-surname-chips" role="list">';
	while( $surname = mysqli_fetch_assoc( $result ) ) {
		$surname2 = urlencode($surname['lastname']);
		$tree2 = urlencode($tree);
		$name = htmlspecialchars($surname['lastname'], ENT_QUOTES, $session_charset);
		$href = $search_url . "mylastname=$surname2&amp;lnqualify=equals&amp;mybool=AND&amp;tree=$tree2";
		echo '<a class="surname-chip" role="listitem" href="' . $href . '">';
		echo '<span class="surname-chip-name">' . $name . '</span>';
		echo '<span class="surname-chip-count">' . number_format((int)$surname['lncount']) . '</span>';
		echo '</a>';
	}
	echo '</div>';
	mysqli_free_result($result);
}

?>
<?php if (empty($topSurnameChipMode)): ?>
<a href="surnames-all.php"><?php echo $text['showallsurnames']; ?></a>
<?php endif; ?>
