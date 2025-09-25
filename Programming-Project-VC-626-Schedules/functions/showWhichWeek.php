<?php

// Get the week offset from URL, default to current week
$weekOffset = isset($_GET['week']) ? (int)$_GET['week'] : 0;

// Calculate the start (Monday) and end (Sunday) of the selected week
//start of week
$startOfWeek = new DateTime(); 
$startOfWeek->modify('Monday this week');
$startOfWeek->modify("{$weekOffset} week");
$startDate = $startOfWeek->format('Y-m-d');

//end of week
$endOfWeek = clone $startOfWeek;
$endOfWeek->modify('+6 days');
$endDate = $endOfWeek->format('Y-m-d');

// Week navigation buttons
$currentWeek = $weekOffset;
$prevWeek = $currentWeek - 1;
$nextWeek = $currentWeek + 1;

// Show which week is being viewed
echo "<div class='week-navigation-title'>Showing week: " . $startOfWeek->format('M j') . " – " . $endOfWeek->format('M j, Y') . "</div>";

//week navigation links
echo "<div class='week-navigation'>
        <a href='?week=$prevWeek'>← Previous Week</a> |
        <a href='?week=0'>Current Week</a> |
        <a href='?week=$nextWeek'>Next Week →</a>
      </div>";

?>