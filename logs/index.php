<?php
include  '/var/www/html/logs/php-mysql/connection-asterisk.php';
include '/usr/src/KEANS-SETTINGS.php';

date_default_timezone_set($TimeZone);

$Logs = "select * from alerts  ORDER BY id DESC LIMIT 1 ";
$TypeLogs = mysqli_query($link, $Logs);
$Typerow = mysqli_fetch_array($TypeLogs); 

$SystemType = $Typerow['ring_type'];

?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
	<META HTTP-EQUIV="refresh" CONTENT="300">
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
	$( function() {
    $( "#datepicker" ).datepicker();
	} );


        (function($)
{
    $(document).ready(function()
    {
        $.ajaxSetup(
        {
            cache: true,
            beforeSend: function() {
                $('#content').show();
                $('#loading').hide();
            },
            complete: function() {
                $('#loading').hide();
                $('#content').show();
            },
            success: function() {
                $('#loading').hide();
                $('#content').show();
            }
        });

        var $container = $("#content");
        $container.load("asterisk-check-ajax.php");
        var refreshId = setInterval(function()

        {
            $container.load('asterisk-check-ajax.php');
        }, 1000);
    });

})(jQuery);

	
	</script>
    <title>KEANS Logs</title>
  </head>
  <body style="background-color:#D8D8D8;">
  <div>
<!-- Hide the Nav so you cant see Status Page
  <ul class="nav nav-pills nav-justified">
	<li class="active"><a href="../logs/index.php"><h3 style="margin:10px;background-color:#372E76;color:white;border-style:solid;padding:5px;border-radius:7px;font-family:Bedrock">System Logs<h3></a></li>
    <li><a href="../status/index.php"><h3 style="margin:10px;background-color:#372E76;color:white;border-style:solid;padding:5px;border-radius:7px;font-family:Bedrock">System Status<h3></a></li>
  </ul>
</div>
<hr>
-->
	<div class="form-group oneThird" style="width:25%;margin:25px">
		<img src=<?php echo $logoName; ?>  style="width:300px;height:100px;float:left">
	<br>
	 <div id="content" style="margin-top:50px">
        </div>
	</div>
	<div class="form-group oneThird" style="width:25%;margin:25px">
		<img src="keans-logo.png" style="width:299px;height:100px;float:left">
	</div>


		
	 <form action="../logs/searched.php" method="get">
        <div class="form-group oneThird" style="width:25%;margin:25px">
                 <label >Start Date</label>
                 <input type="date" name="startday" max="3000-12-31"
                                min="1000-01-01" class="form-control">
        </div>
        <div class="form-group oneThird" style="width:25%;margin:25px">
                 <label >End Date</label>
                 <input type="date" name="endday" min="1000-01-01"
                                max="3000-12-31" class="form-control">
                                <br>
                <center><input type="submit" value="Submit Search Dates"></center>
        </div>

	<br>

	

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
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <link rel="stylesheet" href="./css/bootstrap-4.0.0-dist/css/bootstrap.min.css">
	<script type="text/javascript" src="./css/jquery-3.3.1.min.js"></script>
  </body>
</html>
