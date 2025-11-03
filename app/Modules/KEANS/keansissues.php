<?php

namespace Kovacorp\Noc\Modules\KEANS;

use Kovacorp\Noc\Helpers\database\databaseAdapter as dbAdapter;

class keansissues
{

  public function getSites()
  {
    $db = new dbAdapter("keans");

    $sql = "SELECT Site FROM SItes ORDER BY Site ASC";

    $sites = $db->dbQuery($sql);

    $response = "<label for='siteselector'>Select Site</label><br />";
    $response .= "<select id = 'siteselector' mod = 'keansissues'>";
  
    foreach ($sites as $site) {

     $response .= "<option value='" . $site['Site'] . "'>" . $site['Site'] . "</option>";
    }

    $response .= "</select>";

    return $response;

  }
  public function fetchClients($site)
  {
    $response = <<<CLOSE
    <p>
    <hr>
    <table class="table table-striped table-bordered border-primary">
   <tr>
   <td width=50 style="position:sticky;top: 0;background-color:black;color:white">ID</td> 
  <td width=100 style="position:sticky;top: 0;background-color:black;color:white">Site</td> 
  <td width=200 style="position:sticky;top: 0;background-color:black;color:white">Time</td>
  <td width=175 style="position:sticky;top: 0;background-color:black;color:white">Type</td> 
  <td width=300 style="position:sticky;top: 0;background-color:black;color:white">Message</td> 
  <td width=25 style="position:sticky;top: 0;background-color:black;color:white">Phone Call</td> 
  <td width=95 style="position:sticky;top: 0;background-color:black;color:white">Answered Tech</td>
  <td width=125 style="position:sticky;top: 0;background-color:black;color:white">Call Step</td>
  </tr>

  CLOSE;

    $db = new dbAdapter("keans");


    $entryArray = ($site == "all" || $site == "-All-") ? $db->getSiteEntriesAll() : $db->getSiteEntries($site);

    foreach ($entryArray as $row) {
      $response .= "<tr>";
      $response .=  "<td>" . $row['id'] . "</td>";
      $response .=  "<td>" . $row['Site'] . "</td>";
      $response .=  "<td>" . date('D, M d Y H:i:s', $row['Time']) . "</td>";
      $response .=  "<td>" . $row['Value1'] . "</td>";
      $response .=  "<td>";

      $Message = explode("+", $row['Message']);
      $i = 0;

      foreach ($Message as $entry) {
        $response .=  $entry . "<br>";
      }
      $response .=  "</td>";
      if ($row['system_called']  == 'YES') {
        $response .=  "<td>YES</td>";
      } else {
        $response .=  "<td>NO</td>";
      }
      $response .=  "<td>" . $row['answer_tech'] . "</td>";
      $response .=  "<td>" . $row['step'] . "</td>";
      $response .=  "</tr>";
      }

    $response .=  "</table>";
    return $response;
  }

  
}
