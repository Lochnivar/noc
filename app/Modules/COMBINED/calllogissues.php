<?php

namespace Kovacorp\Noc\Modules\COMBINED;

use Kovacorp\Noc\Helpers\database\databaseAdapter as dbAdapter;

class calllogissues
{
  public $recDB;

  public function __construct()
  {
    $this->recDB = new dbAdapter("recording");
  }
  public function getSites()
  {


    $sql = "SELECT name FROM Sites ORDER BY name ASC";

    $sites = $this->recDB->dbQuery($sql);

    $response = "<label for='siteselector'>Select Site:</label><br />";
    $response .= "<select id = 'siteselector' mod='combined'>";
    $response .= "<option value = 'all'>-All-</option>";
    foreach ($sites as $site) {
      $response .= "<option>" . $site['name'] . "</option>";
    }

    $response .= "</select>";

    return $response;
  }

  public function fetchClients($site)
  {
    
    $response = <<<CLOSE
    <table class="table table-striped table-bordered border-primary">
   <tr>
   <td width=5% style="position:sticky;top: 0;background-color:black;color:white">ID</td> 
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">Time</td> 
  <td width=15% style="position:sticky;top: 0;background-color:black;color:white">Site Name</td> 
  <td width=15% style="position:sticky;top: 0;background-color:black;color:white">Alert Code</td> 
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">Alert Info</td>
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">System Called</td>
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">Answer Tech</td> 
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">Answer Time</td> 
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">Email Message</td> 
  </tr>
  CLOSE;

    $entryArray = ($site == "all") ? $this->recDB->getRecordingIssuesAll() : $this->recDB->getRecordingIssues($site);

    foreach ($entryArray as $row) {


      $datetime = date("Y-m-d H:i:s", $row['epoch_time']);

      $response .= "<tr>";
      $response .= "<td>" . $row['id'] . "</td>";
      $response .= "<td>" . $datetime . "</td>";
      $response .= "<td>" . $row['site_name'] . "</td>";
      $response .= "<td>" . $row['alert_code'] . "</td>";
      $response .= "<td>" . $row['alert_info'] . "</td>";

      if (empty($row['system_called'])) {

        $plusThirty = $datetime - strtotime('30 minutes');
        $sql = "SELECT id FROM Issues WHERE site_name = ? AND epoch_time > ?";

        $prev = $this->recDB->dbQuery($sql, $row['site_name'], $plusThirty);

        if ($prev[0]) {
          $response .= "<td>Notification Suppressed within thirty (30) minutes of initial alarm</td>";
        }
      } else {
        $lastAlarm['site_name'] = $row['answer_time_epoch'];

        $response .= "<td>" . $row['system_called'] . "</td>";
      }

      $response .= "<td>" . $row['answer_tech'] . "</td>";
      $answerDate = ($row['answer_tech'] == null) ? "" : date("Y-m-d H:i:s", $row['answer_time_epoch']);
      $response .= "<td>" . $answerDate . "</td>";
      $response .= "<td>" . $row['email_message'] . "</td>";
      $response .= "</tr>";
    }

    $response .= "</table>";

    $response .= <<<CLOSE
    <table class="table table-striped table-bordered border-primary">
   <tr>
   <td width=5% style="position:sticky;top: 0;background-color:black;color:white">ID</td> 
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">Call Date</td> 
  <td width=15% style="position:sticky;top: 0;background-color:black;color:white">Called</td> 
  <td width=15% style="position:sticky;top: 0;background-color:black;color:white">Site</td> 
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">Step</td>
  <td width=10% style="position:sticky;top: 0;background-color:black;color:white">Answered</td>
  </tr>
  CLOSE;

    $entryArray = ($site == "all") ? $this->recDB->getRecordingCallLogsAll() : $this->recDB->getRecordingCallLogs($site);

    foreach ($entryArray as $row) {
      $response .= "<tr>";
      $response .= "<td>" . $row['id'] . "</td>";
      $response .= "<td>" . date("Y-m-d H:i:s", $row['call_date']) . "</td>";
      $response .= "<td>" . $row['called'] . "</td>";
      $response .= "<td>" . $row['site'] . "</td>";
      $response .= "<td>" . $row['step'] . "</td>";
      $response .= "<td>" . $row['answered'] . "</td>";

      $response .= "</tr>";
    }

    $response .= "</table><hr>";



    return $response;
  }
}
