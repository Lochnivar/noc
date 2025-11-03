<?php

namespace Kovacorp\Noc\Modules\KAMS;

use Kovacorp\Noc\Helpers\database\databaseAdapter as dbAdapter;
use Kovacorp\Noc\Bones\scripts\emailMuteOps as EMO;

class kamsissues
{
  public function fetchClients($site)
  {
    $db = new dbAdapter("kams-issues");
    $paDB = new dbAdapter("pa-kams");


    if ($site == 'all') {
      $response = "";
    } else {
      $siteMute = $this->siteMute($site, $clicked = "no");

      $response = "<div id = 'siteMute'>" . $siteMute . "</div>";
    }

    $response .= <<<CLOSE
  <table class="table table-striped table-bordered border-primary">
   <tr>
   <td width=5% style="position:sticky;top: 0;background-color:black;color:white">ID</td> 
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">Site</td> 
  <td width=15% style="position:sticky;top: 0;background-color:black;color:white">Time</td> 
  <td width=15% style="position:sticky;top: 0;background-color:black;color:white">Message</td> 
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">User</td>
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">Channel</td>
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">Duration</td> 
  <td width=15% style="position:sticky;top: 0;background-color:black;color:white">Value1</td> 
  <td width=5% style="position:sticky;top: 0;background-color:black;color:white">System Called</td>
  <td width=5% style="position:sticky;top: 0;background-color:black;color:white">Answered Tech</td>
  <td width=5% style="position:sticky;top: 0;background-color:black;color:white">Answered Time</td>
  </tr>
  CLOSE;

    $entryArray = ($site == "all") ? $db->getSiteEntriesAll() : $db->getSiteEntries($site);

    foreach ($entryArray as $row) {
      $response .= "<tr>";
      $response .= "<td>" . $row['id'] . "</td>";
      $response .= "<td>" . $row['Site'] . "</td>";
      $response .= "<td>" . date('D, M d Y H:i:s', $row['Time']) . "</td>";
      $response .= "<td>" . $row['Message'] . "</td>";
      $response .= "<td>" . $row['User'] . "</td>";
      $response .= "<td>";

      $Channel = explode("+", $row['Channel']);
      $i = 0;

      foreach ($Channel as $entry) {
        $response .= $entry . "<br>";
      }
      $response .= "</td><td>";

      $Channel = explode("+", $row['Duration']);
      $i = 0;

      foreach ($Channel as $entry) {
        $response .= $entry . "<br>";
      }
      $response .= "</td><td>";

      $Channel = explode("+", $row['Value1']);
      $i = 0;

      foreach ($Channel as $entry) {
        $response .= $entry . "<br>";
      }
      $response .= "</td>";

      //print "<td>" . $row['Value1'] . "</td>";
      //$response .= "<td>" . $row['Value2'] . "</td>";
      //$response .= "<td>" . $row['Value3'] . "</td>";
      $response .= "<td>" . $row['system_called'] . "</td>";
	  $response .= "<td>" . $row['step'] . "</td>";
	  $response .= "<td>" . (!empty($row['answer_time_epoch']) ? date("Y-m-d H:i:s", $row['answer_time_epoch']) : "") . "</td>";
      $response .= "</tr>";
    }

    $response .= "</table>";
    return $response;
  }

  public function getSites()
  {
    $db = new dbAdapter("pa-kams");

    $sql = "SELECT id, siteName FROM kamsSites ORDER BY siteName ASC";

    $sites = $db->dbQuery($sql);

    $response = "<label for='siteselector'>Select Site</label><br />";
    $response .= "<select id = 'siteselector' mod = 'kamsissues'>";

    foreach ($sites as $site) {

      $response .= "<option value='" . $site['id'] . "'>" . $site['siteName'] . "</option>";
    }

    $response .= "</select>";

    return $response;
  }

  public function siteMute($site = null, $clicked = "no")
  {

    $response = "";

    $unixTime = new \DateTime();
    $unixStamp = $unixTime->getTimestamp();

    $db = new dbAdapter("kams-issues");

    $sql = "SELECT alias FROM siteLink WHERE siteid = ?";

    $res = $db->dbQuery($sql, $site);

    $tmp = [];

    foreach($res as $line){
      $tmp[] = $line['alias'];
    }

    $alias = implode(",", $tmp);

    var_dump($alias);

    $sql = "SELECT muted from SItes WHERE Site IN (?)";


    $res = $db->dbQuery($sql, $alias);
    $siteMute = $res[0];

    var_dump($res);

    if ($siteMute['muted'] == "0") {

      if ($clicked == "yes") {
        $sql = "UPDATE SItes SET muted = ? WHERE Site = ?";
        $db->dbQuery($sql, $unixStamp, $site);
        /**
         * Site is muted, send email notification.
         */
        $emo = new EMO;
        $emo->sendMuteEmail($site, $unixStamp);
        $response .= "<button id = 'siteMute' class='btn btn-danger btn-lg btn-mute' role='button'  current='off' mute = 'no'>Muted at " . date('Y-m-d H:i:s', $unixStamp) .  "</button>";
      } else {
        $response .= "<button id = 'siteMute' class='btn btn-success btn-lg btn-mute' role='button' current='on' mute = 'yes'>Mute Until 1200 (Noon)</button>";
      }
    } else {

      if ($clicked == "yes") {
        $sql = "UPDATE SItes SET muted = 0 WHERE Site = ?";
        $db->dbQuery($sql, $site);

        $response .= "<button id = 'siteMute' class='btn btn-success btn-lg btn-mute' role='button' current='on' mute = 'yes'>Mute Until 1200 (Noon)</button>";
      } else {
        $response .= "<button id = 'siteMute' class='btn btn-danger btn-lg btn-mute' role='button'  current='off' mute = 'no'>Muted at " . date('Y-m-d H:i:s', $siteMute['muted']) .  "</button>";
      }
    }

    return $response;
  }
}
