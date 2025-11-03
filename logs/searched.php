<?php
include  '/var/www/html/logs/php-mysql/connection-asterisk.php';
include '/usr/src/KEANS-SETTINGS.php';

date_default_timezone_set($TimeZone);

$TimeStart = strtotime($_GET["startday"]."00:00:00");
$TimeEnd = strtotime($_GET["endday"]."23:59:59");
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
	<META HTTP-EQUIV="refresh" CONTENT="300;URL='index.php'">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<style>
	.oneThird {
		  width: 33%;
		  float: left;
		  }
		 .oneThird img {width: 100%;}
		 .oneThird p {padding: 3px;}
	</style>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="./css/bootstrap-4.0.0-dist/css/bootstrap.min.css">
	<script type="text/javascript" src="./css/jquery-3.3.1.min.js"></script>

	<script>

	</script>
    <title>KEANS Logs</title>
  </head>
  <body style="background-color:#D8D8D8;">
  <div>
<!--  <ul class="nav nav-pills nav-justified">
	<li class="active"><a href="../logs/index.php"><h3 style="margin:10px;background-color:#372E76;color:white;border-style:solid;padding:5px;border-radius:7px;font-family:Bedrock">System Logs<h3></a></li>
    <li><a href="../status/index.php"><h3 style="margin:10px;background-color:#372E76;color:white;border-style:solid;padding:5px;border-radius:7px;font-family:Bedrock">System Status<h3></a></li>
  </ul>
</div>
	<hr>
-->
	<div class="form-group oneThird" style="width:300px;margin:50px">
	<br>
	<br>
	<center><a href='../logs'><h5 style="margin:10px;background-color:#372E76;color:white;border-style:solid;padding:2px;border-radius:7px;font-family:Bedrock">Return to Logs Page<h5></a>
	</div>
	<div class="form-group oneThird" style="width:400px;margin:25px">
		<img src=<?php echo $logoName; ?>  style="width:400px;height:100px;float:left">
	</div>
	<div class="form-group oneThird" style="width:400px;margin:50px">
		<img src="keans-logo.png" style="width:400px;height:200px;margin-left:50;float:left;">
	</div>
	

	<div>
	<table class="table table-hover table-bordered">
	  <thead>
	    <thead class="thead-dark">
		<tr>
				  <th scope="col">Alert Type</th>
				  <th scope="col">Originator</th>
                  <th scope="col">Start Time</th>
                  <th scope="col">End Time</th>
                  <th scope="col">Offline Extensions</th>
                  <th scope="col">Playback</th>
                  <th scope="col">Recording Name</th>
		</tr>
	  </thead>
	  <tbody>
	<?php
$lastLogs = "SELECT * from alerts where  start BETWEEN ".$TimeStart." AND ".$TimeEnd." ORDER BY id DESC";


	$UpdatelastLogs = mysqli_query($link, $lastLogs);
	if(mysqli_num_rows($UpdatelastLogs)!=0){
	while ($row = mysqli_fetch_array($UpdatelastLogs))  
	{		
		echo "<tr>";
		echo "<th scope='row'>".$row['alert_type']."</th>";
		echo "<th scope='row'>".$row['originator']."</th>";
		  echo "<td>".date('Y-m-d H:i:s', $row['start'])."</td>";
		  echo "<td>".date('Y-m-d H:i:s', $row['end'])."</td>";
		  echo "<td>".$row['no_answer']."</td>";
		  echo "<td><audio controls><source src=".substr($row['call_file'],7).".mp3 type='audio/mpeg' preload='auto'>Your browser does not support the audio element./audio></td>";
		  echo "<td><form action='scripts/password.php' method='post'><input type='submit' name='file' value='".$row['call_file']."'></form></td>";
		echo "</tr>";
	}
	} else {
	echo "<tr>";
		  echo "<th scope='row'></th>";
		  echo "<td></td>";
		  echo "<td></td>";
		  echo "<td>NO CALLS FOR THAT TIME RANGE</td>";
		  echo "<td></td>";
		  echo "<td><a href='url'></a></td>";
		echo "</tr>";
	}
	?>
	</tbody>
	</table>
	</div>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <link rel="stylesheet" href="./css/bootstrap-4.0.0-dist/css/bootstrap.min.css">
	<script type="text/javascript" src="./css/jquery-3.3.1.min.js"></script>
  </body>
</html>
