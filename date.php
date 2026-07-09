<?php

date_default_timezone_set("Asia/Kolkata");

$currentDate = date('d-M-y : H-i-s');
echo $currentDate;

$date_1 = new DateTime('2026-07-07');
$date_2 = new DateTime('2021-07-07');

$finalDate = date_diff($date_1, $date_2);

echo "<br>";
echo $finalDate->format('%y years %m months %d days');
?>