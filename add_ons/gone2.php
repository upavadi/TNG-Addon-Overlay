<?php
include ( "../config.php" );

$db = mysqli_connect($database_host, $database_username, $database_password, $database_name); 
$sql = "SELECT
			personid,
			firstname,
			lastname,
			gedcom,
			sex,
			birthdate,
			birthdatetr,
			deathdate,
			deathdatetr,
			FLOOR(DATEDIFF(CURDATE(), birthdatetr)/365.25) AS BirthAge,
			FLOOR(DATEDIFF(deathdatetr, birthdatetr)/365.25) AS DeathAge,
			IFNULL(FLOOR(DATEDIFF(CURDATE(), deathdatetr)/365.25), '') AS DeathYears
	FROM $people_table
	
	WHERE
	   ( DATE_FORMAT(birthdatetr, '%m-%d') IN (
			DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '%m-%d'), 
			DATE_FORMAT(CURDATE(), '%m-%d'), 
			DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL 1 DAY), '%m-%d')
			)
		AND
	living = 0)
	OR
	( DATE_FORMAT(deathdatetr, '%m-%d') IN (
			DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 1 DAY), '%m-%d'), 
			DATE_FORMAT(CURDATE(), '%m-%d'), 
			DATE_FORMAT(DATE_ADD(CURDATE(), INTERVAL 1 DAY), '%m-%d')
			)
		AND
	living = 0)
	";
	$result = $db->query($sql);
		$rows = array();
		while ($row = $result->fetch_assoc()) {
			$rows[] = $row; 
		}

		// If SQL didn't return death age/years, compute them in PHP as a fallback
		foreach ($rows as &$r) {
			if ((empty($r['DeathYears']) || $r['DeathYears'] === '') && !empty($r['deathdatetr'])) {
				$dy = (int)substr($r['deathdatetr'], 0, 4);
				$dm = (int)substr($r['deathdatetr'], 5, 2);
				$dd = (int)substr($r['deathdatetr'], 8, 2);
				$cy = (int)date('Y');
				$cm = (int)date('m');
				$cd = (int)date('d');

				$yearsSinceDeath = $cy - $dy;
				if ($cm < $dm || ($cm == $dm && $cd < $dd)) {
					$yearsSinceDeath--;
				}
				$r['DeathYears'] = (string)$yearsSinceDeath;
			}

			if ((empty($r['DeathAge']) || $r['DeathAge'] === '') && !empty($r['birthdatetr']) && !empty($r['deathdatetr'])) {
				$by = (int)substr($r['birthdatetr'], 0, 4);
				$bm = (int)substr($r['birthdatetr'], 5, 2);
				$bd = (int)substr($r['birthdatetr'], 8, 2);

				$dy = (int)substr($r['deathdatetr'], 0, 4);
				$dm = (int)substr($r['deathdatetr'], 5, 2);
				$dd = (int)substr($r['deathdatetr'], 8, 2);

				$ageAtDeath = $dy - $by;
				if ($dm < $bm || ($dm == $bm && $dd < $bd)) {
					$ageAtDeath--;
				}
				$r['DeathAge'] = (string)$ageAtDeath;
			}
		}
		unset($r);
if (!$rows) { ?>
<p class="home-on-this-day-empty">No events for yesterday, today or tomorrow.</p>
<?php
} else {
?>	<div class="home-today-events-wrap" style="overflow-x:auto;">
<table class="home-today-events">
	<thead>
		<tr><th>Date</th><th>Person</th><th>Event</th><th>Years ago</th><th>Age at death</th></tr>
	</thead>
	<tbody>
<?php	
$eventDates = array(
	date('m-d', strtotime('-1 day')),
	date('m-d'),
	date('m-d', strtotime('+1 day'))
);
$eventDateLabels = array(
	$eventDates[0] => array('label' => 'Yesterday', 'date' => strtotime('-1 day')),
	$eventDates[1] => array('label' => 'Today', 'date' => strtotime('today')),
	$eventDates[2] => array('label' => 'Tomorrow', 'date' => strtotime('+1 day'))
);
usort($rows, function ($rowA, $rowB) use ($eventDates) {
	$monthDayFor = function ($eventRow) use ($eventDates) {
		$deathMonthDay = !empty($eventRow['deathdatetr']) ? date('m-d', strtotime($eventRow['deathdatetr'])) : '';
		if (in_array($deathMonthDay, $eventDates, true)) return $deathMonthDay;
		return !empty($eventRow['birthdatetr']) ? date('m-d', strtotime($eventRow['birthdatetr'])) : '';
	};
	$rankA = array_search($monthDayFor($rowA), $eventDates, true);
	$rankB = array_search($monthDayFor($rowB), $eventDates, true);
	return ($rankA === false ? 3 : $rankA) <=> ($rankB === false ? 3 : $rankB);
});
foreach ($rows as $birthday): 
        $personId = $birthday['personid'];
		
$sql2 = "
SELECT *
FROM   $media_table as ml
    LEFT JOIN $medialinks_table AS m
              ON ml.mediaID = m.mediaID
where personID = '{$personId}' AND m.defphoto = 1";

        $result = $db->query($sql2);
		$thumbPath = Null;
        $row = $result->fetch_assoc();
        if (isset($row['thumbpath'])) $thumbPath = $tngdomain. "photos/". $row['thumbpath'];
		if($thumbPath == null && $birthday['sex'] == 'M') $thumbPath = $tngdomain. "img/male.jpg" ;
		if($thumbPath == null && $birthday['sex'] == 'F') $thumbPath = $tngdomain. "img/female.jpg" ;
		if ($birthday['birthdate'] == "")
			{
			$birthday['DeathAge'] = "";
			$birthday['BirthAge'] = "";
			}
		if ($birthday['deathdate'] == "") {
		$birthday['DeathYears'] = "";
		$birthday['DeathAge'] = "";
	}
	/**********/
	$deathEvent = !empty($birthday['deathdatetr'])
		&& in_array(date('m-d', strtotime($birthday['deathdatetr'])), $eventDates, true);
	if ($deathEvent) {
		$eventLabel = 'Death';
		$eventDetail = $birthday['deathdate'];
		$eventClass = 'death-highlight';
		$eventYears = $birthday['DeathYears'] !== '' ? $birthday['DeathYears'] . ' years ago' : '';
		$eventDeathAge = $birthday['DeathAge'];
	} else {
		$eventLabel = 'Birth';
		$eventDetail = 'Born ' . $birthday['birthdate'];
		$eventClass = 'born-highlight';
		$eventYears = $birthday['BirthAge'] !== '' ? 'Would be ' . $birthday['BirthAge'] : '';
		$eventDeathAge = $birthday['DeathAge'];
	}
	$matchedEventMonthDay = $deathEvent ? date('m-d', strtotime($birthday['deathdatetr'])) : date('m-d', strtotime($birthday['birthdatetr']));
	$eventDay = $eventDateLabels[$matchedEventMonthDay] ?? array('label' => '', 'date' => time());
	$personUrl = $tngdomain . 'getperson.php?personID=' . rawurlencode($personId) . '&tree=' . rawurlencode($birthday['gedcom']);

	?>

        <tr class="home-event-row <?php echo $deathEvent ? 'home-event-row-death' : 'home-event-row-birth'; ?>">
			<td class="home-event-date"><span><?php echo htmlspecialchars(date('D', $eventDay['date']), ENT_QUOTES, 'UTF-8'); ?></span><strong><?php echo htmlspecialchars(date('j M', $eventDay['date']), ENT_QUOTES, 'UTF-8'); ?></strong><small><?php echo htmlspecialchars($eventDay['label'], ENT_QUOTES, 'UTF-8'); ?></small></td>
			<td><a class="home-event-person" href="<?php echo htmlspecialchars($personUrl, ENT_QUOTES, 'UTF-8'); ?>"><img src="<?php echo htmlspecialchars($thumbPath, ENT_QUOTES, 'UTF-8'); ?>" class="profile-image" alt="" /><span><?php echo htmlspecialchars(trim($birthday['firstname'] . ' ' . $birthday['lastname']), ENT_QUOTES, 'UTF-8'); ?></span></a></td>
			<td class="home-event-type"><span class="home-event-badge <?php echo htmlspecialchars($eventClass, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($eventLabel, ENT_QUOTES, 'UTF-8'); ?></span><span class="home-event-detail"><?php echo htmlspecialchars($eventDetail, ENT_QUOTES, 'UTF-8'); ?></span></td>
			<td class="home-event-years"><?php echo htmlspecialchars((string)$eventYears, ENT_QUOTES, 'UTF-8'); ?></td>
			<td class="home-event-age"><?php echo htmlspecialchars((string)$eventDeathAge, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>


    <?php endforeach; 

?>
	</tbody>
</table></div>
<?php
}
