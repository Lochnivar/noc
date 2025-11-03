<?php

namespace Kovacorp\Noc\Modules\KEANSPHONES;

use Kovacorp\Noc\Helpers\database\databaseAdapter as dbAdapter;

class keansphones
{
    public $mainDB;
    public $techDB;
    public $keansDB;
    public $dbConn;

    public function __construct()
    {
        $this->mainDB = new dbAdapter("keans-phone-support");
        $this->techDB = new dbAdapter("kova-techs");
        $this->keansDB = new dbAdapter('keans');
    }
    public function getSites()
    {
        $sql = "SELECT name FROM site_settings ORDER BY name ASC";

        $sites = $this->mainDB->dbQuery($sql);

        $response = "<label for='siteselector'>Select Site</label><br />";
        $response .= "<select id = 'siteselector' mod = 'keansphones' site='all'>";
        $response .= "<option value = 'all'>- All -</option>";

        foreach ($sites as $site) {
            if ($site['name'] == "-ALL-") {
                continue;
            }

            $response .= "<option value='" . $site['name'] . "'>" . $site['name'] . "</option>";
        }

        $response .= "</select>";

        return $response;
    }

    //Functions
    private function getSiteSettings($site)
    {
        $sql = "SELECT * FROM site_settings WHERE name = '" . $site . "'";

        $siteSettings =  $this->mainDB->dbQuery($sql, $site);
        return $siteSettings;
    }
    //Function to select time for wait times
    private function timeDropDown($dropID, $dropNAME, $dropDisplay)
    {
        //Display Options For Seconds to Minutes
        $response = "<select id=$dropID name=$dropNAME>";
        $timeOptions = array('60', '120', '180', '240', '300', '600', '900', '1200', '1500', '1800');
        foreach ($timeOptions as $value) {
            $displayValue = $value / 60;
            if ($dropDisplay == $value) {
                $response .= "<option value='" . $value . "' selected>" . $displayValue . " Min</option>";
            } else {
                $response .= "<option value='" . $value . "'>" . $displayValue . " Min</option>";
            }
        }

        $response .= "</select>";
        return $response;
    }

    //Function to select recall Times
    private function retryDropDown($retryID, $retryNAME, $retryValue)
    {
        $response = "<select id='" . $retryID . "' name='" . $retryNAME . "'>";
        $retryOptions = array('0', '1', '2', '3', '4', '5');
        foreach ($retryOptions as $value) {
            if ($retryValue == $value) {
                $response .= "<option value='$value' selected>$value</option>";
            } else {
                $response .= "<option value='$value'>$value</option>";
            }
        }

        $response .= "</select>";
        return $response;
    }

    //Function to Select Users
    private function nameDropDown($nameID, $namName, $selectedName)
    {
        $techName = $this->techDB->getTechByPhone($selectedName);
        $techName = $techName[0]['name'];
        $onCallTechs = $this->techDB->getOnCallTechs();

        $response = "<option value=' '></option>";
        foreach ($onCallTechs as $tech) {
            if ($techName == $tech['name']) {
                $response .= "<option value='" . $tech['name'] . "' selected>" . $tech['name'] . "</option>";
                //$response .= $NameRow['name'];
            } else {
                $response .= "<option value='" . $tech['name'] . "'>" . $tech['name'] . "</option>";
            }
        }
        $response .= "</select>";
        return $response;
    }

    public function fetchForm($site = null)
    {
        $siteSettings = $this->getSiteSettings($site);
        $siteInfo = $siteSettings[0];

        $response = '<form id="keansphonesform"><h2>' . $site . ' Settings</h2> ';
        $response .= '<table class="table table-striped"><thead><tr><th>Setting</th><th>Value</th>';
        $response .= '</tr></thead><tbody><tr><td>Default Retry Time Between Recalling User</td>';
        $response .= '<td>';
        $response .= $this->timeDropDown('retry_time', 'retry_time', $siteInfo['retry_time']);
        $response .= '</td></tr><tr><td></td><td></td></tr><tr><td>Primary Tech</td>';
        $response .= '<td><select id="primary_call" name="primary_call">';
        $response .= $this->nameDropDown('primary_call', 'primary_call', $siteInfo['primary_call']);
        $response .= '</td></tr><tr><td>Times To Try Primary </td><td>';
        $response .= $this->retryDropDown('primary_times', 'primary_times', $siteInfo['primary_times']);
        $response .= '</td></tr><tr><td>Wait Time Till Backup</td><td>';
        $response .= $this->timeDropDown('wait_time_primary', 'wait_time_primary', $siteInfo['wait_time_primary']);
        $response .= '</td></tr><tr><td></td><td></td></tr><tr><td>Backup Tech</td>';
        $response .= '<td><select id="secondary_call" name="secondary_call">';
        $response .= $this->nameDropDown('secondary_call', 'secondary_call', $siteInfo['secondary_call']);
        $response .= '</td></tr><tr><td>Times To Try Backup </td><td>';
        $response .= $this->retryDropDown('secondary_times', 'secondary_times', $siteInfo['secondary_times']);
        $response .= '</td></tr><tr><td>Wait Time Till Third Caller</td><td>';
        $response .= $this->timeDropDown('wait_time_secondary', 'wait_time_secondary', $siteInfo['wait_time_secondary']);
        $response .= '</td></tr><tr><td><input type="hidden" id="selSite" name="selSite"';
        $response .= ' value=' .  $site . '></input></td><td></td></tr><tr><td></td><td></td></tr>';
        $response .= '<td>Third Tech Call</td><td><select id="third_call" name="third_call">';
        $response .= $this->nameDropDown('third_call', 'third_call', $siteInfo['third_call']);
        $response .= '</td></tr><tr><td>Times To Try Third Caller </td><td>';
        $response .= $this->retryDropDown('third_times', 'third_times', $siteInfo['third_times']);
        $response .= '</td></tr><tr><td>Wait Time Till Manager</td><td>';
        $response .= $this->timeDropDown('wait_time_third', 'wait_time_third', $siteInfo['wait_time_third']);
        $response .= '</td></tr><tr><td></td><td></td></tr><tr><td>Manager</td>';
        $response .= '<td><select id="supervisor_call" name="supervisor_call">';
        $response .= $this->nameDropDown('supervisor_call', 'supervisor_call', $siteInfo['supervisor_call']);
        $response .= '</td></tr><tr><td>Times To Try Manager </td><td>';
        $response .= $this->retryDropDown('manager_times', 'manager_times', $siteInfo['manager_times']);
        $response .= '</td></tr><tr><td></td><td></td></tr><tr><td>Play Back File Name </td>';
        $response .= '<td><input type="text" name="recording_file" id="recording_file" value=';
        $response .= $siteInfo['recording_file'] . ' class = "ipt-std"></input></td></tr><tr><td>Submit Changes </td>';
        $response .= '<td><center>';
        $response .= '<button id="keansphonessubmit" mod="keansphones" site="submitkeansphones" class="btn-submit">Submit Changes</button>';
        $response .= '</center></td></tr></tbody></table></form>';

        return $response;
    }

    public function loadGeneralCall()
    {
        //$WEEK = date("W");
        if (date('w') == '5' || date('w') == '6' || date('w') == '0') {
            $WEEK =  date("W", strtotime("Last Thursday")); //CHANGED LCROCE 12/31/2024 ISO php standards consider week with Thursday to be the first week of year. 
            $DAY = date("z", strtotime("Last Thursday")); //If Day of the year is less than 7 it would be the next year. 
        } else {
            $WEEK =  date("W", strtotime("Thursday")); //CHANGED LCROCE 12/31/2024 ISO php standards consider week with Thursday to be the first week of year.
            $DAY = date("z", strtotime("Thursday")); //If Day of the year is less than 7 it would be the next year.

        }


        if ($DAY <= 6 && $WEEK == '1') {
            $YEAR = date("Y") - 1;
            $WEEK = 53;
            //echo "1 herer ".$WEEK." and DAY ".$DAY."  and the day num is ".date('w');
        } elseif ($DAY > 6 && $WEEK == '1') {
            $YEAR = date("Y") + 1;
            //echo "2 herer ".$WEEK." and DAY ".$DAY;
        } else {
            $YEAR = date("Y");
            //echo "3 herer ".$WEEK." and DAY ".$DAY;
        }

        $week_array = $this->getStartAndEndDate($WEEK, $YEAR);
        $sql = "SELECT id FROM Schedule WHERE week = " . $WEEK . " AND year = " . $YEAR;
        $date_result = $this->keansDB->dbQuery($sql);


        $weekID = $date_result[0]['id'];

        $response = <<<CLOSE

<center><h4>NOTE: Changes are saved when options are changed.</h4></center>
<p>

<form id="keansgeneral">
<table class="table table-bordered table-hover table-striped">
  <thead>
    <tr>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white;width:12%">WEEK Start</th>
	  <th scope="col" style="position:sticky;top: 0;background-color:black;color:white;width:12%">WEEK End</th>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">Primary Contact</th>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">Secondary Contact</th>

    </tr>
  </thead>
  <tbody>
CLOSE;

        for ($x = 0; $x < 26; $x++) {
            $i = $weekID + $x;
            $weekSet = null;
            $sql = "SELECT * FROM Schedule WHERE id =" . $i;
            $weekSet = $this->keansDB->dbQuery($sql);

            if (empty($weekSet)) {

                $sql = "INSERT INTO Schedule (week,year) VALUES (" . $WEEK . "," . $YEAR . ")";

                $weekSet = $this->keansDB->dbQuery($sql);
            }
            $week_array = $this->getStartAndEndDate($WEEK, $YEAR);

            //$response .=$user_settings_query."<br>";

            $response .= "<tr>";
            $response .= "<td>" . $week_array['week_start'] . "</td>";
            $response .= "<td>" . $week_array['week_end'] . "</td>";


            $response .=       "<td class='info-border'>";
            $response .=           "<select mod = 'keansphones' site = 'formSubmit' class ='keansgeneral' weekid = '" . $i . "' role = 'primary_tech' name='" . $YEAR . "_primary_tech_" . $WEEK . "'>";
            $response .=           $this->name_select('primary_tech', $WEEK, $YEAR);
            $response .=           "</select>";
            $response .=       "<td class='info-border'>";
            $response .=           "<select mod = 'keansphones' site = 'formSubmit' class ='keansgeneral' weekid = '" . $i . "' role = 'secondary_tech' name='" . $YEAR . "_secondary_tech_" . $WEEK . "'>";
            $response .=           $this->name_select('secondary_tech', $WEEK, $YEAR);
            $response .=           "</select>";
            $response .=       "</td>";



            $response .= "</tr>";

            if ($WEEK > 52) {
                $WEEK = $WEEK - 52;
                $YEAR + 1;
            } else {
                $WEEK++;
            }
        }

        $response .= "</tbody></table>";

        return $response;
    }

    //FUNCTION FOR GETTING MONDAYS
    private function getStartAndEndDate($week, $year)
    {
        $dto = new \DateTime();
        $dto->setISODate($year, $week);
        $ret['week_start'] = $dto->format('M-d-Y');
        $dto->modify('+6 days');
        $ret['week_end'] = $dto->format('M-d-Y');
        return $ret;
    }


    //print_r($week_array);

    //FUNCTION FOR GETTING TECHS NAMES
    private function name_select($field, $sqldate, $sqlyear)
    {
        $response = "";
        $sqlOnCall = "SELECT name FROM Entries WHERE keans_on_call = 'yes' ORDER BY name ASC";
        $onCall = $this->techDB->dbQuery($sqlOnCall);



        $dateQuery = "select " . $field . " FROM Schedule WHERE week = " . $sqldate . " AND year = " . $sqlyear;

        $onCallDates = $this->keansDB->dbQuery($dateQuery);

        foreach ($onCall as $call) {
            if ($onCallDates[0][$field] == $call['name']) {
                $response .= "<option value= '" . $call['name'] . "' selected='true'>" . $call['name'] . "</option>";
            } else {
                $response .= "<option value = '" . $call['name'] . "'>" . $call["name"] . "</option>";
            }
        }
        return $response;
    }

    public function updateTech($weekID, $role, $tech)
    {

        $tech = ($tech == "- NOT SET-") ? "NULL" : $tech;

        if ($role == "primary_tech") {
            $sql = "UPDATE Schedule SET primary_tech = ? WHERE id = ?";
        } elseif ($role == "secondary_tech") {
            $sql = "UPDATE Schedule SET secondary_tech = ? WHERE id = ?";
        }

        $logfilename = "/var/www/html/NOC/app/Modules/KEANSPHONES/techLogs.txt";
        $logfile = fopen($logfilename, "a+");

        if (is_writable($logfilename)) {
            $contents = date("Y-m-d h:i:s") . PHP_EOL . "SQL: " . $sql . PHP_EOL . "Role: " . $role . PHP_EOL . "Tech: " . $tech . PHP_EOL . PHP_EOL;

            fwrite($logfile, $contents);
        } else {
            var_dump("File not writable");
        }

        file_put_contents("./techLogs.txt", date("Y-m-d h:i:s") . $sql . PHP_EOL . "Role: " . $role . PHP_EOL . "Tech: " . $tech . PHP_EOL . PHP_EOL, FILE_APPEND);

        $this->keansDB->dbQuery($sql, $tech, $weekID);
    }

    public function submitKeansPhones()
    {
        $retryTime = $_POST['retry_time'];
        $primaryTime = $_POST['primary_times'];
        $waitPri = $_POST['wait_time_primary'];
        $secTime = $_POST['secondary_times'];
        $waitSec = $_POST['wait_time_secondary'];
        $thirdTime = $_POST['third_times'];
        $thirdSec = $_POST['wait_time_third'];
        $manTime = $_POST['manager_times'];
        $manSec = $_POST['recording_file'];
        $selName = $_POST['selName'];
        $first = $_POST['primary_call'];
        $second = $_POST['secondary_call'];
        $third = $_POST['third_call'];
        $supervisor = $_POST['supervisor_call'];

        $techList = $this->techDB->getAllTechs();
        foreach ($techList as $tech) {
            if ($first == $tech['name']) {
                $first = $tech['cell_phone'];
            }
            if ($second == $tech['name']) {
                $second = $tech['cell_phone'];
            }
            if ($third == $tech['name']) {
                $third = $tech['cell_phone'];
            }
            if ($supervisor == $tech['name']) {
                $supervisor = $tech['cell_phone'];
            }
        }


        $InsertChanges = "UPDATE site_settings 
                            SET primary_call = $first, 
                                secondary_call = $second, 
                                third_call = '$third', 
                                supervisor_call = $supervisor, 
                                retry_time = $retryTime,
                                primary_times = $primaryTime, 
                                wait_time_primary = $waitPri, 
                                secondary_times = $secTime,
                                wait_time_secondary = $waitSec,
                                third_times = $thirdTime,
                                wait_time_third = $thirdSec, 
                                manager_times = $manTime, 
                                recording_file = '$manSec' 
                            WHERE name = '$selName'";

        $updateDB = $this->mainDB->dbQuery($InsertChanges);
        return;
    }
}
