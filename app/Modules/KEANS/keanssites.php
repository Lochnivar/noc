<?php

namespace Kovacorp\Noc\Modules\KEANS;

use Kovacorp\Noc\Helpers\database\databaseAdapter as dbAdapter;

class keanssites
{

    public $dbConn;
    public function __construct()
    {
        $this->dbConn = new dbAdapter("pa-keans");
    }

    public function getAllSites()
    {
        date_default_timezone_set('America/New_York');
        $response = "";
        $response .= "<html>
<head>

 <!--<meta http-equiv='refresh' content='15' >

<script src='../vendor/components/jquery/jquery.min.js'></script>
  <script src='../vendor/components/jqueryui/jquery-ui.min.js'></script>
   <script src='../vendor/rsportella/popper/packages/popper/src/index.js'></script> 

  <script src='https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js'
    integrity='sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl'
    crossorigin='anonymous'></script>

  <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css'
    integrity='sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm' crossorigin='anonymous'>
-->

</head>
<body><table border='1' class='table table-sm table-striped'>";

        $timeNow = date('m/d/Y h:i:s a', time());

        $sql = "SELECT * FROM sitePage ORDER BY sshstatus, httpstatus, iata ASC";

        $results = $this->dbConn->dbQuery($sql);

        $sites = [];

        $response .= "<tr><th>IATA</th><th>CRM ID</th><th>SSH Port</th><th>HTTP Port</th>
                <th>SSH Status</th><th>HTTP Status</th><th>Airport Name</th></tr>";

        foreach ($results as $site) {
            $response .= "<tr ";

            if ($site['sshstatus'] == "Down" || $site['httpstatus'] == "Down") {

                $response .= "class = 'table-danger'";
            }


            $response .= ">";

            $response .= "<td>" . $site['iata'] . "</td>";
            $response .= "<td><a href='https://support.kovacorp.com/CustomerWise/#p-31/customer/" . $site['crmid'] . "' target = '_blank'>" . $site['crmid'] . "</a></td>";
            $response .= "<td>" . $site['sshport'] . "</td>";
            $response .= "<td>" . $site['httpport'] . "</td>";
            $response .= "<td>" . $site['sshstatus'] . "</td>";
            $response .= "<td>" . $site['httpstatus'] . "</td>";
            $response .= "<td>" . $site['name'] . "</td>";

            $response .= "</tr>";
        }
        $response .= "</table></body></html>";

        return $response;
    }
}
