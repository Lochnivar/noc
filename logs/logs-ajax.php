<?php
include  '/var/www/html/logs/php-mysql/connection-asterisk.php';
include '/usr/src/KEANS-SETTINGS.php';

date_default_timezone_set($TimeZone);

$Logs = "select * from alerts  ORDER BY id DESC LIMIT 1 ";
$TypeLogs = mysqli_query($link, $Logs);
$Typerow = mysqli_fetch_array($TypeLogs); 

$SystemType = $Typerow['ring_type'];

	
?>

<div>
	<table class="table table-hover table-bordered">
	  <thead>
	    <thead class="thead-dark">
		<tr>
		  <?php 
		  if($ShowAlertTypes == "YES"){ ?>
		  <th scope="col">Alert Type</th>
		  <?php } ?>
		  <th scope="col">Originator</th>
		  <?php 
		  if($SystemType == "RING"){ ?>
		  <th scope="col">Answered</th>
		  <th scope="col">Ring Time</th>
		  <?php } ?>
		  <th scope="col">Start Time</th>
		  <th scope="col">End Time</th>
		  <th scope="col">Offline Extensions</th>
		  <th scope="col">Playback</th>
		  <th scope="col">Recording Name</th>
		</tr>
	  </thead>
	  <tbody>
	<?php
	if($ShowTestAlerts == 'YES'){
	$lastLogs = "select * from alerts  ORDER BY id DESC LIMIT 25 ";
	} else {
	$lastLogs = "select * from alerts WHERE alert_type != 'Test' ORDER BY id DESC LIMIT 25 ";	
	}
	$UpdatelastLogs = mysqli_query($link, $lastLogs);
	while ($row = mysqli_fetch_array($UpdatelastLogs))  
	{	
		  echo "<tr>";	
		  if($ShowAlertTypes == "YES"){ 
		  echo "<td>".$row['alert_type']."</td>";
		  }
		  echo "<td>".$row['originator']."</td>";
		  if($SystemType == "RING"){ 
		  if($row['answer_ext'] == ''){
		  echo "<td>NO ANSWER</td>";
		  } else {
		  echo "<td>".$row['answer_ext']."</td>";
		  }
		  echo "<td>".$row['ring_time']."</td>";
			}
		  echo "<td>".date('Y-m-d H:i:s', $row['start'])."</td>";
		  echo "<td>".date('Y-m-d H:i:s', $row['end'])."</td>";
		  echo "<td>".$row['no_answer']."</td>";
		  echo "<td><audio controls><source src=".substr($row['call_file'],7).".mp3 type='audio/mpeg' preload='auto'>Your browser does not support the audio element./audio></td>";
		  //echo "<td>.".substr(substr($row['call_file'],0,-3),6)."mp3</td>";
		  echo "<td><form action='scripts/password.php' method='post'><input type='submit' name='file' value='".substr($row['call_file'],7).".mp3"."'></form></td>";
		  echo "</tr>";
	}
	?>
	</tbody>
	</table>
	</div>