<?php
$link = mysqli_connect("localhost", "asterisk-status", "asterisk7906", "asterisk_status");

        if (mysqli_connect_error()) {

            die ("Database Connection Error");

	}

$Issues = '0';
$Errors = '';

	$lastLogs = "select * from extensions  WHERE extension in ('1050','4160','4161')";
        $UpdatelastLogs = mysqli_query($link, $lastLogs);
	while ($row = mysqli_fetch_array($UpdatelastLogs)){
	if($row['status'] == 'OK'){
	} else {
		if(is_null($row['realname'])){
		} else {
		$Errors .= $row['realname']."<br>";
		$Issues ++;
	 }
	}
	}
?>
<br>
<br>
 <a href="../status/index.php"><h3 style="margin:1px;background-color:#372E76;color:white;border-style:solid;padding:3px;border-radius:7px;font-family:Bedrock"><center>System Status</center><h3></a>

<?php
	if($Issues == 0){
 	?> <h3 style="color:green;">System is OK</h3>
	<?php } else { ?>
	<h3 style='color:red;'>Endpoint Issues</h3>
	<h3 style='color:red;'><?php echo $Errors; ?></h3>
	<?php } ?>

