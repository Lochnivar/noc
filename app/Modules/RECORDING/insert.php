<?php

include '/var/www/php-mysql/recordings-connection.php';
date_default_timezone_set('America/New_York');

$current = time();

$weekNumber = date("W", $current);
$YEAR = "2022";

$x=0;
$timeOffset = '0';

while($x < 1300){
$current = time() + $timeOffset;

$weekNumber = date("W", $current);



if($weekNumber == '1'){
	$YEAR = $YEAR + 1;
}

//echo $weekNumber." and  ".$YEAR."\n";
$x++;
$timeOffset = ($timeOffset + 604800);

$user_settings_query = "INSERT INTO Schedule (week,year) VALUES ('".$weekNumber."','".$YEAR."')";
$user_settings_update = mysqli_query($link, $user_settings_query);
echo $user_settings_query."\n";

}

?>

