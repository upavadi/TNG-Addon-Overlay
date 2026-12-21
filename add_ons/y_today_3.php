<meta name="viewport" content="width=device-width, initial-scale=1.0"> 

<?php
$cms['tngpath'] = "../";
include( "../tng_begin.php");
include ( "../config.php" );
if( !$cms['support'] )
	$cms['tngpath'] = "../";

$title = "Family events around today";

$logstring = "<a href=\"$path\">". $title. "</a>";
writelog($logstring);
preparebookmark($logstring);

$flags['noicons'] = true;
tng_header( "Family events around today", $flags ); 

$db = mysqli_connect($database_host, $database_username, $database_password, $database_name); 

$rangeStart = strtotime('first day of this month');
$less10days = date('d-M-Y', $rangeStart);
$add10days = date('d-M-Y', strtotime('+10 days'));
$anniversaryDates = array();
$rangeEnd = strtotime('+10 days');
for ($eventDate = $rangeStart; $eventDate <= $rangeEnd; $eventDate = strtotime('+1 day', $eventDate)) {
	$anniversaryDates[] = date('m-d', $eventDate);
}
$anniversaryDateList = "'" . implode("','", $anniversaryDates) . "'";

/*****************Birth and Death ******************************************* */
$sql = "SELECT
			personid,
			firstname,
			lastname,
			gedcom,
			sex,
			living,
			birthdate,
			birthdatetr,
			deathdate,
			deathdatetr,
			FLOOR(DATEDIFF(CURDATE(), birthdatetr)) AS BirthAge,
			FLOOR(DATEDIFF(CURDATE(), birthdatetr)/365.25) AS BirthAge,
			FLOOR(DATEDIFF(deathdatetr, birthdatetr)/365.25) AS DeathAge,
			FLOOR(DATEDIFF(deathdatetr, birthdatetr)/365.25) AS DeathYears
	FROM $people_table
	
	WHERE
    (
        DATE_FORMAT(birthdatetr, '%m-%d') IN ($anniversaryDateList)
        OR DATE_FORMAT(deathdatetr, '%m-%d') IN ($anniversaryDateList)
    )
ORDER BY FIELD(
    DATE_FORMAT(
        CASE
            WHEN DATE_FORMAT(birthdatetr, '%m-%d') IN ($anniversaryDateList)
                THEN birthdatetr
            ELSE deathdatetr
        END,
        '%m-%d'
    ),
    $anniversaryDateList
)
	";
	$result = $db->query($sql);
	    $rows = array();
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

/***********************marr annivesaries**************************************************** */
$db3 = mysqli_connect($database_host, $database_username, $database_password, $database_name); 
$sql3 = "SELECT
h.personid AS personid1,
       h.firstname AS firstname1,
       h.lastname AS lastname1,
	   h.gedcom AS gedcom1,
	   h.living as living1,
	   h.sex as sex1,
		h.birthdate as birthdat1,
		h.birthdatetr,
		h.deathdate,
		h.deathdatetr,
       w.deathdate AS deathdate2,
	   w.personid AS personid2,
       w.firstname AS firstname2,
       w.lastname AS lastname2,
	   w.gedcom AS gedcom2,
	   h.birthdate as birthdate2,
	   w.living as living2,
	   w.sex as sex2,
	   f.familyID,
       f.marrdate AS marrdate,
	    f.marrdatetr AS marrdatetr,
       f.marrplace,
       f.private,
       f.divdate,
       Year(Now()) - Year(f.marrdatetr) AS MarrYears
FROM   {$families_table} as f
    LEFT JOIN {$people_table} AS h
              ON f.husband = h.personid
       LEFT JOIN {$people_table} AS w
              ON f.wife = w.personid
  WHERE DATE_FORMAT(f.marrdatetr, '%m-%d') IN ($anniversaryDateList)
ORDER  BY Day(f.marrdatetr)
";
$result3 = $db3->query($sql3);
 	    $rows3 = array();
        while ($row3 = $result3->fetch_assoc()) {
            $rows3[] = $row3;
        }

/******************************************************************************************** */
$NewArray = array_merge($rows, $rows3); // combined Array to include marr anni

// Put all event types in date order so the three display groups stay together.
$todayDate = new DateTimeImmutable('today');
$eventOffsetFor = function ($monthDay) use ($todayDate) {
	if (!preg_match('/^\d{2}-\d{2}$/', $monthDay)) return 0;
	$closestOffset = 0;
	$smallestDistance = PHP_INT_MAX;
	for ($year = (int)$todayDate->format('Y') - 1; $year <= (int)$todayDate->format('Y') + 1; $year++) {
		$eventDate = DateTimeImmutable::createFromFormat('!Y-m-d', $year . '-' . $monthDay);
		if (!$eventDate) continue;
		$offset = (int)$todayDate->diff($eventDate)->format('%r%a');
		if (abs($offset) < $smallestDistance) {
			$smallestDistance = abs($offset);
			$closestOffset = $offset;
		}
	}
	return $closestOffset;
};
foreach ($NewArray as &$eventRow) {
	$eventMonthDay = '';
	if (!empty($eventRow['marrdatetr'])) {
		$eventMonthDay = date('m-d', strtotime($eventRow['marrdatetr']));
	} elseif (!empty($eventRow['birthdatetr']) && in_array(substr($eventRow['birthdatetr'], -5), $anniversaryDates, true)) {
		$eventMonthDay = substr($eventRow['birthdatetr'], -5);
	} elseif (!empty($eventRow['deathdatetr'])) {
		$eventMonthDay = substr($eventRow['deathdatetr'], -5);
	}
	$eventRow['_eventOffset'] = $eventOffsetFor($eventMonthDay);
}
unset($eventRow);
usort($NewArray, function ($eventA, $eventB) {
	return $eventA['_eventOffset'] <=> $eventB['_eventOffset'];
});

$livingSummaryCounts = array('birthdays' => 0, 'anniversaries' => 0);
$renderLivingSummary = function ($counts) {
	$birthdays = $counts['birthdays'];
	$anniversaries = $counts['anniversaries'];
	if (!$birthdays && !$anniversaries) return '';
	if ($birthdays && $anniversaries) {
		$description = $birthdays . ' ' . ($birthdays === 1 ? 'birthday' : 'birthdays') . ' and ' . $anniversaries . ' ' . ($anniversaries === 1 ? 'marriage anniversary' : 'marriage anniversaries') . ' involve living relatives.';
	} elseif ($birthdays) {
		$description = $birthdays === 1 ? '1 birthday of a living relative.' : $birthdays . ' birthdays of living relatives.';
	} else {
		$description = $anniversaries === 1 ? '1 marriage anniversary involving a living relative.' : $anniversaries . ' marriage anniversaries involving living relatives.';
	}
	return '<div class="family-event-living-summary"><span class="family-event-living-icon" aria-hidden="true"></span><p>' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . '</p><a class="btn-detail" href="../login.php">Log in to see them</a></div>';
};

?>

<link rel="stylesheet" type="text/css" href="<?php echo $tngdomain. '/css/TngHomePage.css' ; ?>">


<main class="family-events-page">
	<h1 class="article-title">Family events around today</h1>
	<div class="family-events-intro">
		<p>Births, marriages and deaths from <?php echo htmlspecialchars($less10days, ENT_QUOTES, 'UTF-8'); ?> to <?php echo htmlspecialchars($add10days, ENT_QUOTES, 'UTF-8'); ?></p>
		<?php if (!$currentuser): ?>
			<p class="family-events-privacy"><strong>Living-person details are private. <a href="../login.php">Log In</a> to view all available information.</strong></p>
		<?php endif; ?>
	</div>
<section class="family-events-list" aria-label="Family events">
	<div class="family-events-labels" aria-hidden="true">
		<span>Date</span><span>Person / couple</span><span>Event</span><span>Years ago</span><span>Age at Death</span>
	</div>
    
<?php
/*********For loop  ******************************************************* */
$personIndex = array();
$suffixList = array('', '1', '2');
foreach ($NewArray as $event):
	foreach ($suffixList as $suffix):
		$personId = $event["personid{$suffix}"];
		if (!$personId) continue;
		$thumbPath = '';
		if(!$thumbPath && $event["sex{$suffix}"] == 'M') $thumbPath = $tngdomain. "img/male.jpg" ;
		if(!$thumbPath && $event["sex{$suffix}"] == 'F') $thumbPath = $tngdomain. "img/female.jpg" ;
		$living = "{$event["living{$suffix}"]}";
		$maskName = false;
		if (!$currentuser && $living == "1") {
			$maskName = true;
		}
		$personIndex[$personId] = array(
			'gedcom' => $event["gedcom{$suffix}"],
			'sex' => $event["sex{$suffix}"],
			'living' => $living,
			'firstname' => $maskName ? "Living" : $event["firstname{$suffix}"],
			'lastname' => $maskName ? "" :  $event["lastname{$suffix}"],
			'thumbPath' => $thumbPath
		);
	endforeach;
endforeach;
// echo "<pre>"; var_dump($personIndex); echo "</pre>";

foreach ($NewArray as $birthevent): 
		$personIds = array();
		if ($birthevent['personid']) {
        	array_push($personIds, $birthevent['personid']);
		}
		if ($birthevent['personid1']) {
			array_push($personIds, $birthevent['personid1']);
		}
		
		if ($birthevent['personid2']) {
			array_push($personIds,$birthevent['personid2']);
		}

		
		/*** Get Media ******************** */		
	$personList = "(" . join(',', array_map(function ($id) {
		return "'" . $id . "'";
		},
		$personIds
	)) . ")";
$sql2 = "
SELECT *
FROM   $media_table as ml
    LEFT JOIN $medialinks_table AS m
              ON ml.mediaID = m.mediaID
where personID IN {$personList} AND m.defphoto = 1";

        $result = $db->query($sql2); //var_dump($result);

        while ($row = $result->fetch_assoc()) {
			$thumbPath = Null;
			$personId = $row['personID'];
			$person = $personIndex[$personId];

        	if (isset($row['thumbpath'])) $thumbPath = $tngdomain. "photos/". $row['thumbpath'];
			
			if (!$currentuser && $person['living'] == "1") {
				if ($person['sex'] == "M") {
					$thumbPath = $tngdomain. "img/male.jpg" ;
				
				} else {
				$thumbPath = $tngdomain. "img/female.jpg" ;	
				}
			}

			if (!$thumbPath) {
				if ($birthevent['sex'] == "M") {
					$thumbPath = $tngdomain. "img/male.jpg" ;
				} else {
					$thumbPath = $tngdomain. "img/female.jpg" ;	
				}
			}
			if ($thumbPath) {
				$personIndex[$personId]['thumbPath'] = $thumbPath;
			}
	}

		if ($birthevent['birthdate'] == "") {
			$birthevent['DeathAge'] = "";
			$birthevent['BirthAge'] = "";
		}
		if ($birthevent['deathdate'] == "") {
			$birthevent['DeathYears'] = "";
			$birthevent['DeathAge'] = "";
		}

		$birthMd = $birthevent['birthdatetr'] ? substr($birthevent['birthdatetr'], -5) : '';
		$deathMd = $birthevent['deathdatetr'] ? substr($birthevent['deathdatetr'], -5) : '';
		$marrDateOrig = $birthevent['marrdatetr'];
		$marrMd = $marrDateOrig ? substr($marrDateOrig, -5) : '';

		$birthIsSelected = in_array($birthMd, $anniversaryDates, true);
		$deathIsSelected = in_array($deathMd, $anniversaryDates, true);
		$marrIsSelected = in_array($marrMd, $anniversaryDates, true);
		$selectedMonthDay = $marrIsSelected ? $marrMd : ($birthIsSelected ? $birthMd : $deathMd);
		$eventOffset = $eventOffsetFor($selectedMonthDay);
		$eventGroup = $eventOffset < 0 ? 'earlier' : ($eventOffset === 0 ? 'today' : 'coming');
		$eventDisplayDate = $todayDate->modify(($eventOffset > 0 ? '+' : '') . $eventOffset . ' days');
		$hasLivingPerson = $marrIsSelected
			? (($birthevent['living1'] ?? '0') == '1' || ($birthevent['living2'] ?? '0') == '1')
			: (($birthevent['living'] ?? '0') == '1');
		if (!isset($lastEventGroup) || $lastEventGroup !== $eventGroup) {
			if (isset($lastEventGroup) && !$currentuser) {
				echo $renderLivingSummary($livingSummaryCounts);
			}
			$livingSummaryCounts = array('birthdays' => 0, 'anniversaries' => 0);
			$groupTitle = $eventGroup === 'earlier' ? 'Earlier this month' : ($eventGroup === 'today' ? 'Today' : 'Coming up');
			echo '<h2 class="family-event-group-title">' . $groupTitle . '</h2>';
			$lastEventGroup = $eventGroup;
		}
		if (!$currentuser && $hasLivingPerson) {
			if ($marrIsSelected) {
				$livingSummaryCounts['anniversaries']++;
			} elseif ($birthIsSelected) {
				$livingSummaryCounts['birthdays']++;
			}
			continue;
		}

		$event = "";
		$eventClass = "";
		$eventBirthday = "";
		$eventDeathday = "";
		$eventMarrday = "";
		$eventYears = "";
		$eventDeathYears = "";

		if ($birthIsSelected) {
			$event = "BIRTH";
			$eventClass = 'born-highlight';
			$eventBirthday = $birthevent['birthdate'];
			$eventDeathday = $birthevent['deathdate'];
			$eventYears = $birthevent['BirthAge'];
			$eventDeathYears = $birthevent['DeathAge'];
		} elseif ($deathIsSelected) {
			$event = "DEATH";
			$eventClass = 'death-highlight';
			$eventBirthday = $birthevent['birthdate'];
			$eventDeathday = $birthevent['deathdate'];
			$eventYears = $birthevent['BirthAge'];
			$eventDeathYears = $birthevent['DeathAge'];
		} elseif ($marrIsSelected) {
			$event = "MARRIAGE";
			$eventClass = 'marr-highlight';
			$eventMarrday = $birthevent['marrdate'];
			$eventYears = $birthevent['MarrYears'] ?? ($marrDateOrig ? (date('Y') - date('Y', strtotime($marrDateOrig))) : '');
		}

	if (!$currentuser && $birthevent['living'] == "1") {
		$eventBirthday = "";		
	}
	if (!$currentuser && $marrIsSelected && $hasLivingPerson) {
		$eventMarrday = "";		
	}
	if ($birthIsSelected && $eventBirthday) {
		$event .= " " . $eventBirthday;
	} elseif ($deathIsSelected && $eventDeathday) {
		$event .= " " . $eventDeathday;
	}
	if ($marrIsSelected) {
		$event = $eventMarrday ? "Married " . $eventMarrday : "MARRIAGE";
	}


?>


        <article class="family-event-card">
            <div class="family-event-date"><?php if (!$currentuser && $hasLivingPerson): ?><strong>Private</strong><?php else: ?><span><?php echo htmlspecialchars($eventDisplayDate->format('D'), ENT_QUOTES, 'UTF-8'); ?></span><strong><?php echo htmlspecialchars($eventDisplayDate->format('j M'), ENT_QUOTES, 'UTF-8'); ?></strong><?php endif; ?></div>
            <div class="family-event-people">
				<div class="born-person-list">
				<?php
				foreach($personIds as $personId):
					$person = $personIndex[$personId]; 
					$personUrl = $tngdomain . 'getperson.php?personID=' . rawurlencode($personId) . '&tree=' . rawurlencode($person['gedcom']);
					$personDeathDate = $birthevent['deathdate'] ?? '';
					if ($marrIsSelected && (string)$personId === (string)$birthevent['personid2']) {
						$personDeathDate = $birthevent['deathdate2'] ?? '';
					}
				?>
					<a class="born-person-link" href="<?php echo htmlspecialchars($personUrl, ENT_QUOTES, 'UTF-8'); ?>">
						<img src="<?php echo htmlspecialchars($person['thumbPath'], ENT_QUOTES, 'UTF-8'); ?>" class="profile-image" alt="" />
						<span><?php echo htmlspecialchars(trim($person['firstname'] . " " . $person['lastname']), ENT_QUOTES, 'UTF-8'); ?><?php if (!empty($personDeathDate)) echo " (" . htmlspecialchars('Died '.$personDeathDate, ENT_QUOTES, 'UTF-8') . ")"; ?></span>
				</a>
			<?php 
		endforeach; ?>
				</div>
			</div>
			<div class="family-event-type <?php echo $eventClass; ?>"><?php echo $event; ?></div>
			<div class="family-event-years"><span class="family-event-mobile-label">Years ago</span><?php echo $eventYears; ?></div>
			<div class="family-event-age"><span class="family-event-mobile-label">Age at Death</span><?php echo $eventDeathYears; ?></div>
			

        </article>

<?php 

endforeach; 

if (isset($lastEventGroup) && !$currentuser) {
	echo $renderLivingSummary($livingSummaryCounts);
}

?>


</section>

<div>
<p class="center"><a class="btn-detail" href="../index.php">Back to Home Page</a></p>
</div>
</main>


<?php
tng_footer( "" );
?>
