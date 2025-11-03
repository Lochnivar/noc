<?php

namespace Kovacorp\Noc\Modules\KAMS;

use Kovacorp\Noc\Helpers\database\databaseAdapter as dbAdapter;

class kamssites
{
    public $dbConn;
    public function __construct()
    {
        $this->dbConn = new dbAdapter("pa-kams");
    }

    public function getAllSites()
    {

        date_default_timezone_set('America/New_York');
        $response = "";
        $response .= "<!--<html>
<head>

 <meta http-equiv='refresh' content='15' >

<script src='../vendor/components/jquery/jquery.min.js'></script>
  <script src='../vendor/components/jqueryui/jquery-ui.min.js'></script>
   <script src='../vendor/rsportella/popper/packages/popper/src/index.js'></script> 

  <script src='https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js'
    integrity='sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl'
    crossorigin='anonymous'></script>

  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css'
    integrity='sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm' crossorigin='anonymous'>


</head>
<body>--><table border='1' class='table table-sm table-striped'>";

        $sql = "SELECT * FROM kamsSites ORDER BY active DESC, sshID ASC";

        $results = $this->dbConn->dbQuery($sql);

        $timeNow = new \DateTime();

        $response .= "<tr><th>Monitor ID</th><th>Site Name</th><th>SSH Port</th><th>HTTP Port</th><th>CRMLink</th><th>Active</th><th>Last Check In</th><th>Time Since Last</th><th>Client Notes</th></tr>";

        foreach ($results as $site) {
            $sites = [];


            if ($site['active'] == 1) {

                $rowcolor = "";
                $total_minutes = 0;

                $timestamp = "";
                unset($lastcheck);

                if (is_null($site['lastCheck']) != 'false') {
                    $timestamp = date("Y-m-d H:i:s", $site['lastCheck']);
                    $lastcheck = date_create($timestamp);
                    $diff = $timeNow->diff($lastcheck);
                    $total_minutes = ($diff->days * 24 * 60);
                    $total_minutes += ($diff->h * 60);
                    $total_minutes += $diff->i;
                  
                    if ($total_minutes > 60) {
                        $rowcolor = " class = 'table-danger'";
                    } else {
                    }
                    $total_minutes .= " Minutes";
                } else {
                    $total_minutes = "";
                }
            } else {
                $timestamp = "";
                $diff = "";
                $total_minutes = "";
                $rowcolor = " class = 'table-dark'";
            }
            $response .= "<tr " . $rowcolor;
            $response .= ">";

            $response .= "<td>" . $site['sshID'] . "</td>";
            $response .= "<td>" . $site['siteName'] . "</td>";
	    $response .= "<td>" . $site['sshPort'] . "</td>";
	    $response .= "<td>" . $site['httpPort'] . "</td>";
            $response .= "<td><a href='https://support.kovacorp.com/CustomerWise/#p-31/customer/" . $site['crmid'] . "' target = '_blank'>" . $site['crmid'] . "</td>";
            $response .= "<td>" . $site['active'] . "</td>";




            $response .= "<td>" . $timestamp . "</td>";
            $response .= "<td>" . $total_minutes . "</td>";
            $response .= "<td>" . $site['notes'] . "</td>";

            $response .= "</tr>";

            unset($sites);
        }
        $response .= "</table><!-- </body></html> -->";

        return $response;
    }
}
