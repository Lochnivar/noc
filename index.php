<?php
//KEANS Entry File
//include '/var/www/php-mysql/keans-issues-connection.php';

require_once("vendor/autoload.php");
use Kovacorp\Noc\Helpers\database\databaseAdapter;
$db = new databaseAdapter("keans-issues");

var_dump($db->getSiteEntries("LGA"));

exit;

if ($_GET['SiteName'] != '') {
  $Selected = $_GET['SiteName'];
} else {
  $Selected = "-All-";
}

date_default_timezone_set('America/New_York');
$epoch = time();
$readable_time = date("Y-m-d h:i:s a", $epoch);

if ($Selected != "-All-") {
  $query = "Select * from  Entries WHERE Site= '" . $Selected . "' ORDER BY id DESC LIMIT 50;";
  $result = mysqli_query($link, $query);
  echo mysqli_error($link);
  //print_r($result);
} else {
  $query = "Select * from  Entries ORDER BY id DESC LIMIT 50;";
  $result = mysqli_query($link, $query);
  echo mysqli_error($link);
  //print_r($result);

}


?>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <script src="../bootstrap/js/bootstrap.bundle.min.js"></script>

  <title>KEANS Entries</title>
</head>

<body style="margin:4px">

  <center>
    <div>
      <a type='submit' class='btn btn-primary btn-lg' href='../KEANS-PHONES/phone-calls.php' style='color:white'>KEANS Call Logs</a>
      <a type='submit' class='btn btn-primary btn-lg' href='../KAMS/index.php' style='color:white'>KAMS Entries</a>
      <a type='submit' class='btn btn-primary btn-lg' href='../KEANS/index.php' style='color:white'>KEANS Entries</a>
    </div><br />
    <div id="admin-buttons">
      <a type='submit' class='btn btn-primary btn-lg' href='../KEANS-PHONES/index.php' style='color:white'>KEANS Schedule</a>
      <a type='submit' class='btn btn-primary btn-lg' href='../TECHS/index.php' style='color:white'>TECH Settings</a>
      <a type='submit' class='btn btn-primary btn-lg' href='../RECORDING/index.php' style='color:white'>Recording Schedule</a>


    </div>
  </center>
  <hr>

  <?php
  $Sitequery = "Select Site from SItes ORDER BY Site"; // Run your query
  $Siteresult = mysqli_query($link, $Sitequery);
  ?>
  <center>
    <div class="dropdown">
      <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
        Select Site Name
      </a>

      <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
        <?php
        foreach ($Siteresult as $value) {
          echo "<li><a class='dropdown-item' href='./index.php?SiteName=" . $value['Site'] . "'>" . $value['Site'] . "</a></li>";
        } ?>
      </ul>
    </div>
  </center>

  <p>
    <hr>
  <table class="table table-striped table-bordered border-primary">
    <tr>
      <td width=50 style="position:sticky;top: 0;background-color:black;color:white">ID</td>
      <td width=100 style="position:sticky;top: 0;background-color:black;color:white">Site</td>
      <td width=200 style="position:sticky;top: 0;background-color:black;color:white">Time</td>
      <td width=175 style="position:sticky;top: 0;background-color:black;color:white">Type</td>
      <td width=300 style="position:sticky;top: 0;background-color:black;color:white">Message</td>
      <td width=125 style="position:sticky;top: 0;background-color:black;color:white">Value2</td>
      <td width=125 style="position:sticky;top: 0;background-color:black;color:white">Value3</td>
      <td width=100 style="position:sticky;top: 0;background-color:black;color:white">Phone Call</td>
    </tr>
    <?php
    while ($row = mysqli_fetch_array($result)) {
      echo "<tr>";
      echo "<td>" . $row['id'] . "</td>";
      echo "<td>" . $row['Site'] . "</td>";
      echo "<td>" . date('D, M d Y H:i:s', $row['Time']) . "</td>";
      echo "<td>" . $row['Value1'] . "</td>";
      echo "<td>";

      $Message = explode("+", $row['Message']);
      $i = 0;

      foreach ($Message as $entry) {
        echo $entry . "<br>";
      }
      echo "</td>";
      echo "<td>" . $row['Value2'] . "</td>";
      echo "<td>" . $row['Value3'] . "</td>";
      if ($row['Value4']  == 'Called Tech') {
        echo "<td>YES</td>";
      } else {
        echo "<td>NO</td>";
      }
      echo "</tr>";
    }
    echo "</table>";

    ?>

</body>

</html>