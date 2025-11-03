#!/usr/bin/php -q
<?php
include  '/var/www/html/support-techs/php-mysql/connection-asterisk.php';
include  '/var/www/html/KEANS/php-mysql/connection-asterisk.php';
$Site = $argv[1];

$AsteriskAnswered = "Update Call_Logs Set answered ='YES' WHERE site = '$Site'  ORDER by call_date DESC LIMIT 1";
$AsteriskUpdate = mysqli_query($KeansLink, $AsteriskAnswered);


?>

