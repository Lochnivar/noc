<?php
include  './php-mysql/connection-asterisk.php';
include '/usr/src/KEANS-SETTINGS.php';
date_default_timezone_set($TimeZone);

?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="./css/bootstrap-4.0.0-dist/css/bootstrap.min.css">
	<script type="text/javascript" src="./css/jquery-3.3.1.min.js"></script>

	<script>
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
/*

$(document).ready(function(){
    $("#content").load("asterisk-check-ajax.php", function(responseTxt, statusTxt, xhr){
        if(statusTxt == "success")
            alert("External content loaded successfully!");
        if(statusTxt == "error")
            alert("Error: " + xhr.status + ": " + xhr.statusText);
    });
});
*/
	</script>
    <title>KEANS Status</title>
  </head>
 <div>
  <ul class="nav nav-pills nav-justified">
	<li class="active"><a href="../logs/index.php"><h3 style="margin:10px;background-color:#372E76;color:white;border-style:solid;padding:5px;border-radius:7px;font-family:Bedrock">System Logs<h3></a></li>
  </ul>
</div>
  <body style="background-color:#D8D8D8;margin:7px">
  <center><h1><?php echo $SiteName; ?>  KEANS System Status</h1></center>
	<hr>
	<div id="content">
	</div>
	<div>
	<hr>
	<center><img src=<?php echo $logoName; ?>  style="width:350px;height:150px;margin-right:100px"><img src="keans-logo.jpg" style="width:400px;height:200px;"></center>
	
	</div>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <link rel="stylesheet" href="./css/bootstrap-4.0.0-dist/css/bootstrap.min.css">
	<script type="text/javascript" src="./css/jquery-3.3.1.min.js"></script>
  </body>
</html>

