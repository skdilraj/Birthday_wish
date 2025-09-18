<?php
date_default_timezone_set('Asia/Kolkata');

// Get the current timestamp
$currentTimestamp = strtotime('now');

// Format the timestamp to display only day and month
$currentDate = date('d m', $currentTimestamp);

// Output the current date showing only day and month
echo "Today is: $currentDate";
?>