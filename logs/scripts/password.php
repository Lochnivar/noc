<?php

include '/usr/src/KEANS-SETTINGS.php';

date_default_timezone_set($TimeZone);

//$year = date("Y");
//$month = date("md");


$CallFile = $_POST["file"];



?>
<html lang="en">
  <head>
    <!-- Required meta tags -->
	<META HTTP-EQUIV="refresh" CONTENT="60;url=./../index.php", true, 303>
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
    <link rel="stylesheet" href="./../css/bootstrap-4.0.0-dist/css/bootstrap.min.css">
	<script type="text/javascript" src="./../css/jquery-3.3.1.min.js"></script>
<br>
<div>
<center><img src="./../".<?php echo $logoName; ?>  style="width:400px;height:200px"></center>
</div>
<br>
<br>
<center><form style="width:500px" action='email-file.php' method='post'>
  <div class="form-group">
    <label for="exampleInputEmail1">Email address</label>
    <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" placeholder="Enter email">
    <small id="emailHelp" class="form-text text-muted">Where you would like the recording Sent.</small>
  </div>
  <div class="form-group">
    <label for="exampleInputPassword1">Password</label>
    <input type="password" class="form-control" name="password" id="password" placeholder="Password">
	<input type="hidden" name="file" id="file" value="<?php echo $CallFile ?>" />
  </div>
  <div class="form-group form-check">
    
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form></center>
 <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <link rel="stylesheet" href="./css/bootstrap-4.0.0-dist/css/bootstrap.min.css">
	<script type="text/javascript" src="./css/jquery-3.3.1.min.js"></script>
  </body>
</html>
