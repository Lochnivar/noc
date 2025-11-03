<?php
include  './php-mysql/connection-asterisk.php';

//Variables CHange extension length here
$showActiveCall = "no"; //yes or no
$showActiveCallName = "AARF";
$extenLength = "4";
$headerNames = array('PHONES','STROBES','ADAPTORS','TABLETS');


//Button Styles
$ActiveCallButton = "style='margin:5px; width:200px; height:75px; font-size: 100%;line-height: 1.2;'>";
$tierOneButton = "style='margin:5px; width:155px; height:65px; font-size: 63%;line-height: 1.2;'>";
$tierTwoButton = "style='margin:5px; width:155px; height:65px; font-size: 65%;line-height: 1.2;'>";
$tierThreeButton = "style='margin:5px; width:145px; height:55px; font-size: 70%;line-height: 1.2;'>";

$activeConf = 0; //Set Variable so We only Have One Active Call Header
$complete =0;
$tierOne = 0;
$tierTwo = 0;
$tierThree = 0;

$OnlineCurrent = "select count from Online;";
$OnlineResult = mysqli_query($link, $OnlineCurrent);
$OnlineRow = mysqli_fetch_array($OnlineResult);

if ($OnlineRow['count'] <= 5){

if ($showActiveCall == "yes") {
$AsteriskActive = "SELECT * from extensions  WHERE (inCall = 2 AND DivTitle = '$showActiveCallName') ORDER BY inCall DESC ,DivTitle, extension";
$resultActive = mysqli_query($link, $AsteriskActive);
while ($rowActive = mysqli_fetch_array($resultActive)) {
if ($rowActive[4] == "2" and $activeConf == 0) {
	echo "<hi>ACTIVE CALL - EXTENSIONS CONNECTED</h2><br>";
	echo "<button type='button' class='btn btn-warning btn-lg' ".$ActiveCallButton.$rowActive[3]."<br>IN CALL</button>";
	$complete = 1;  //Set Variable So We only have one Page break
	$activeConf = 1;
	} elseif ($rowActive[4] == "2" and $activeConf == 1) {
	echo "<button type='button' class='btn btn-warning btn-lg' ".$ActiveCallButton.$rowActive[3]."<br>IN CALL</button>";
	$complete = 1;
	}
 }
}




foreach ($headerNames as $value){
	${$value} = 0;
$AsteriskGet = "SELECT * from extensions  WHERE  DivTitle = '$value' ORDER BY inCall DESC , extension";
$result = mysqli_query($link, $AsteriskGet);
while ($rowOne = mysqli_fetch_array($result)) {
//DEAL WITH TIER ONE 

				  if (${$value} == 0) {
					  echo "<h4>".$value."<h4>";
					  ${$value} = 1;
				  }
					//Edit string length to extension Length, then Update the Buttons
					if ($rowOne[0] == "Nam" || strlen($rowOne[0]) != $extenLength){
					
					}else{
					if ($rowOne[1] == "OK" && $rowOne[4] == "0") {
					echo "<button type='button' class='btn btn-success btn-lg' ".$tierOneButton.$rowOne[3]."<br>".$rowOne[0]."</button>";

					
					} elseif ($rowOne[1] == "OK" && $rowOne[4] == "5") { 
					echo "<button type='button' class='btn btn-primary btn-lg' ".$tierOneButton.$rowOne[3]."<br>".$rowOne[0]."<br>ORIGINATOR</button>";

				  }
					
					elseif ($rowOne[1] == "OK" && $rowOne[4] == "1") { 
					echo "<button type='button' class='btn btn-info btn-lg' ".$tierOneButton.$rowOne[3]."<br>".$rowOne[0]."<br>RINGING</button>";

				  }   elseif ($rowOne[2] != $showActiveCallName && ($rowOne[1] == "OK" && $rowOne[4] == "2")) { 
				  
						echo "<button type='button' class='btn btn-warning btn-lg' ".$tierOneButton.$rowOne[3]."<br>".$rowOne[0]."<br>IN CALL</button>";
				  } elseif (($rowOne[2] == $showActiveCallName && $showActiveCall == "no") && ($rowOne[1] == "OK" && $rowOne[4] == "2")) { 
				  
						echo "<button type='button' class='btn btn-warning btn-lg' ".$tierOneButton.$rowOne[3]."<br>".$rowOne[0]."<br>IN CALL</button>";
				  } elseif ($rowOne[1] == "OK" && $rowOne[4] == "4") { 
				  
				  
						echo "<button type='button' class='btn btn-dark btn-lg' ".$tierOneButton.$rowOne[3]."<br>".$rowOne[0]."<br>OFF HOOK</button>";
					 } elseif ($rowOne[1] == "OK" && $rowOne[4] == "3") { 
				  
				  
						echo "<button type='button' class='btn btn-secondary btn-lg' ".$tierOneButton.$rowOne[3]."<br>".$rowOne[0]."<br>Message Playback</button>";						
						
				  }elseif  ($rowOne[1] != "OK") {
						echo "<button type='button' class='btn btn-danger btn-lg' ".$tierOneButton.$rowOne[3]."<br>".$rowOne[0]."<br>PROBLEM</button>";
					  }
					 }
  }
}

} else {
	echo "<p></p>";
	echo "<hr>";
	echo "<h1 style='color: red;'><center>Primary Asterisk System is Down, Please alert Support</center><h1>";
	echo "<hr>";

}
?>

