<?php
include  '/var/www/html/support-techs/php-mysql/connection-asterisk.php';
include  '/var/www/html/KEANS/php-mysql/connection-asterisk.php';

//Uncomment to test
//$_GET[CallSite] = 'IAD';

$procID = getmypid();
echo $procID;

date_default_timezone_set('America/New_York');
$CallTime = date('Y-m-d H:i:s');

if ($argv[1] == ' '){

	} else {
	$CallSite = $argv[1];
	$GetSite = "select * from site_settings WHERE name='$CallSite'";
	$SiteSQL = mysqli_query($KeansLink, $GetSite);
	$SiteInfo = mysqli_fetch_assoc($SiteSQL);
	//print_r($SiteInfo);


$CallLogSQL = "insert into Call_Logs (call_date,site,procID) values ('$CallTime','$CallSite','$procID')";	
$LOGSQL = mysqli_query($KeansLink, $CallLogSQL);	
	
$firstTimes = ($SiteInfo['primary_times']);
$secondaryTimes = ($SiteInfo['secondary_times']);
$thirdTimes = ($SiteInfo['third_times']);
$managerTimes = ($SiteInfo['manager_times']);
$CallFile = ($SiteInfo['recording_file']);

$x = 0;

while ($firstTimes > 0) {
	//Check if Answered 
	${AnswerSQL.$x} = "select answered  from Call_Logs where call_date = '$CallTime'";
	${AnswerSQLRun.$x} = mysqli_query($KeansLink, ${AnswerSQL.$x});
	${Answered.$x} = mysqli_fetch_assoc(${AnswerSQLRun.$x});
	echo "Here it is ".${Answered.$x}['answered'];
	
	
		if (${Answered.$x}['answered'] != 'YES'){
	//Initial Call File 
	${CallLogSQL.$x} = "UPDATE  Call_Logs SET called = '$SiteInfo[primary_call]' ,step='Calling Primary Time $x' where call_date='$CallTime'";	
	${LOGSQL.$x} = mysqli_query($KeansLink, ${CallLogSQL.$x});	
$myfile = fopen("/var/www/html/KEANS/call-logic/temp/first$CallSite.txt", "w") or die("Unable to open file!");
$txt = "Channel: Local/7$SiteInfo[primary_call]@dial-cell
Set: AIRPORT=$CallSite
Set: RECORDING=$CallFile
Context: KEANS-IVR
Extension: s";
		fwrite($myfile, $txt);
		fclose($myfile);

rename("/var/www/html/KEANS/call-logic/temp/first$CallSite.txt", "/var/spool/asterisk/outgoing/first$CallSite.txt");
echo "Trying First";
	$firstTimes--;
	$x++;
	if ($firstTimes == 0){
		 sleep($SiteInfo['wait_time_primary']);
		 } else {
		 sleep($SiteInfo['retry_time']);
		 }
 }  else {
	 $firstTimes = 0;
 }
}
$x = 0;


${AnswerSQL.$x} = "select answered  from Call_Logs where call_date = '$CallTime'";
${AnswerSQLRun.$x} = mysqli_query($KeansLink, ${AnswerSQL.$x});
${Answered.$x} = mysqli_fetch_assoc(${AnswerSQLRun.$x});

if (${Answered.$x}['answered'] != 'YES'){
while ($secondaryTimes > 0) {
	//Check if Answered
	${AnswerSQL.$x} = "select answered  from Call_Logs where call_date = '$CallTime'";
	${AnswerSQLRun.$x} = mysqli_query($KeansLink, ${AnswerSQL.$x});
	${Answered.$x} = mysqli_fetch_assoc(${AnswerSQLRun.$x});
	echo "Here it is ".${Answered.$x}['answered'];

	    if (${Answered.$x}['answered'] != 'YES'){
	${CallLogSQL.$x} = "UPDATE  Call_Logs SET called = '$SiteInfo[primary_call]' ,step='Calling Secondary Time $x' where call_date='$CallTime'";	
	${LOGSQL.$x} = mysqli_query($KeansLink, ${CallLogSQL.$x});	
	//Second Call File 
$myfile = fopen("/var/www/html/KEANS/call-logic/temp/second$CallSite.txt", "w") or die("Unable to open file!");
$txt = "Channel: Local/7$SiteInfo[secondary_call]@dial-cell
Set: AIRPORT=$CallSite
Set: RECORDING=$CallFile
Context: KEANS-IVR
Extension: s";
		fwrite($myfile, $txt);
		fclose($myfile);

rename("/var/www/html/KEANS/call-logic/temp/second$CallSite.txt", "/var/spool/asterisk/outgoing/second$CallSite.txt");
echo "Trying Second";
	$secondaryTimes--;
	if ($secondaryTimes == 0){
		 sleep($SiteInfo['wait_time_secondary']);
		 } else {
		 sleep($SiteInfo['retry_time']);
		 }
	} else {
	$secondaryTimes = 0;
	}
 } 
}
	
$x = 0;
${AnswerSQL.$x} = "select answered  from Call_Logs where call_date = '$CallTime'";
${AnswerSQLRun.$x} = mysqli_query($KeansLink, ${AnswerSQL.$x});
${Answered.$x} = mysqli_fetch_assoc(${AnswerSQLRun.$x});

if (${Answered.$x}['answered'] != 'YES'){

while ($thirdTimes > 0) {
	//Check if Answered
	${AnswerSQL.$x} = "select answered  from Call_Logs where call_date = '$CallTime'";
	${AnswerSQLRun.$x} = mysqli_query($KeansLink, ${AnswerSQL.$x});
	${Answered.$x} = mysqli_fetch_assoc(${AnswerSQLRun.$x});
	echo "Here it is ".${Answered.$x}['answered'];

			if (${Answered.$x}['answered'] != 'YES'){
	${CallLogSQL.$x} = "UPDATE  Call_Logs SET called = '$SiteInfo[primary_call]' ,step='Calling Third Time $x' where call_date='$CallTime'";	
	${LOGSQL.$x} = mysqli_query($KeansLink, ${CallLogSQL.$x});	
	//Second Call File 
$myfile = fopen("/var/www/html/KEANS/call-logic/temp/third$CallSite.txt", "w") or die("Unable to open file!");
$txt = "Channel: Local/7$SiteInfo[third_call]@dial-cell
Set: AIRPORT=$CallSite
Set: RECORDING=$CallFile
Context: KEANS-IVR
Extension: s";
		fwrite($myfile, $txt);
		fclose($myfile);

rename("/var/www/html/KEANS/call-logic/temp/third$CallSite.txt", "/var/spool/asterisk/outgoing/third$CallSite.txt");
echo "Trying Third";
	$sthirdTimes--;
	if ($thirdTimes == 0){
		 sleep($SiteInfo['wait_time_third']);
		 } else {
		 sleep($SiteInfo['retry_time']);
		 }
	} else {
	$thirdTimes = 0;
	}
 }
}

//Manager or Supervisor
$x = 0;
${AnswerSQL.$x} = "select answered  from Call_Logs where call_date = '$CallTime'";
${AnswerSQLRun.$x} = mysqli_query($KeansLink, ${AnswerSQL.$x});
${Answered.$x} = mysqli_fetch_assoc(${AnswerSQLRun.$x});

if (${Answered.$x}['answered'] != 'YES'){

while ($managerTimes > 0) {
	//Check if Answered
	${AnswerSQL.$x} = "select answered  from Call_Logs where call_date = '$CallTime'";
	${AnswerSQLRun.$x} = mysqli_query($KeansLink, ${AnswerSQL.$x});
	${Answered.$x} = mysqli_fetch_assoc(${AnswerSQLRun.$x});
	echo "Here it is ".${Answered.$x}['answered'];

			if (${Answered.$x}['answered'] != 'YES'){
	${CallLogSQL.$x} = "UPDATE  Call_Logs SET called = '$SiteInfo[supervisor_call]' ,step='Calling Manager Time $x' where call_date='$CallTime'";	
	${LOGSQL.$x} = mysqli_query($KeansLink, ${CallLogSQL.$x});	
	//Second Call File 
$myfile = fopen("/var/www/html/KEANS/call-logic/temp/manager$CallSite.txt", "w") or die("Unable to open file!");
$txt = "Channel: Local/7$SiteInfo[supervisor_call]@dial-cell
Set: AIRPORT=$CallSite
Set: RECORDING=$CallFile
Context: KEANS-IVR
Extension: s";
		fwrite($myfile, $txt);
		fclose($myfile);

rename("./var/www/html/KEANS/call-logic/temp/manager$CallSite.txt", "/var/spool/asterisk/outgoing/manager$CallSite.txt");
echo "Trying Manager";
	$sthirdTimes--;
	if ($thirdTimes == 0){
			echo "Done";
		 } else {
		 sleep($SiteInfo['retry_time']);
		 }
	} else {
	$managerTimes = 0;
	}
 }
}

Echo "Next Step";
	
	
	
	
	
	}
	

?>
