<?php

namespace Kovacorp\Noc\Modules\KEANSCALLLOG;

use Kovacorp\Noc\Helpers\database\databaseAdapter as dbAdapter;

class keanscalllog
{

  public function getSites()
  {
    $db = new dbAdapter("keans");

    $sql = "SELECT Site FROM SItes ORDER BY Site ASC";

    $sites = $db->dbQuery($sql);

    $response = "<label for='siteselector'>Select Site</label><br />";
    $response .= "<select id = 'siteselector' mod = 'keanscalllog'>";
  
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
  <td width=100 style="position:sticky;top: 0;background-color:black;color:white">Date</td> 
  <td width=150 style="position:sticky;top: 0;background-color:black;color:white">Tech</td> 
  <td width=250 style="position:sticky;top: 0;background-color:black;color:white">Call Flow Step</td> 
  </tr>

  CLOSE;

    $db = new dbAdapter("keans");

    $entryArray = ($site == "all" || $site == "-All-") ? $db->getKeansCallLogsAll() : $db->getKeansCallLogs($site);

    foreach ($entryArray as $row) {
     
      $response .= "<tr>"; 
      $response .= "<td>" . $row['id'] . "</td>"; 
      $response .= "<td>" . $row['site'] . "</td>"; 
      $humanReadableDate = date("Y-m-d H:i:s", $row['call_date']);
      $response .= "<td>" . $humanReadableDate . "</td>";
      //$response .= "<td>" . $row['call_date'] . "</td>"; 
     
     $techDB = new dbAdapter("kova-techs");

     $tech = $techDB->getTechByPhone($row['called']);
          
     $response .= "<td>" . $row['called'] . "</td>";
     $response .= "<td>" . $row['step'] . "</td>"; 
     $response .= "</tr>"; 
     } 
     $response .= "</table>"; 

     return $response;
  }

  
}
