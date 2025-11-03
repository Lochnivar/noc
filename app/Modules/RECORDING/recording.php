<?php
namespace Kovacorp\Noc\Modules\RECORDING;

use Kovacorp\Noc\Helpers\database\databaseAdapter as dbAdapter;

date_default_timezone_set('America/New_York');


class recording
{

    public $mainRecDB;
    public $techDB;
    public function __construct()
    {
        $this->mainRecDB = new dbAdapter('recording');
        $this->techDB = new dbAdapter("kova-techs");
    }

    public function fetchForm()
    {
	    //$WEEK = date("W");
	    if(date('w') == '5' || date('w') == '6' || date('w') == '0'){
	    $WEEK =  date("W",strtotime("Last Thursday")); //CHANGED LCROCE 12/31/2024 ISO php standards consider week with Thursday to be the first week of year. 
	    $DAY = date("z",strtotime("Last Thursday")); //If Day of the year is less than 7 it would be the next year. 
	    } else {
            $WEEK =  date("W",strtotime("Thursday")); //CHANGED LCROCE 12/31/2024 ISO php standards consider week with Thursday to be the first week of year.
            $DAY = date("z",strtotime("Thursday")); //If Day of the year is less than 7 it would be the next year.
	
	    }


	if ($DAY <= 6 && $WEEK == '1'){
		$YEAR = date("Y") - 1;
		$WEEK = 53;
		//echo "1 herer ".$WEEK." and DAY ".$DAY."  and the day num is ".date('w');
	} elseif($DAY > 6 && $WEEK == '1'){
		$YEAR = date("Y") + 1;
		//echo "2 herer ".$WEEK." and DAY ".$DAY;
	} else {
		$YEAR = date("Y");
		//echo "3 herer ".$WEEK." and DAY ".$DAY;
	}

        $week_array = $this->getStartAndEndDate($WEEK, $YEAR);
        $sql = "SELECT id FROM Schedule WHERE week = " . $WEEK . " AND year = " . $YEAR;
        $date_result = $this->mainRecDB->dbQuery($sql);


        $weekID = $date_result[0]['id'];

        $response = <<<CLOSE

<center><h4>NOTE: Changes are saved when options are changed.</h4></center>
<p>

<form id="recordingform">
<table class="table table-bordered table-hover table-striped">
  <thead>
    <tr>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white;width:12%">WEEK Start</th>
	  <th scope="col" style="position:sticky;top: 0;background-color:black;color:white;width:12%">WEEK End</th>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">Recording ON Call</th>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">Recording TECH LEAD</th>

    </tr>
  </thead>
  <tbody>
CLOSE;

        for ($x = 0; $x < 26; $x++) {
            $i = $weekID + $x;
            $weekSet = null;
            $sql = "SELECT * FROM Schedule WHERE id =" . $i;
            $weekSet = $this->mainRecDB->dbQuery($sql);



            if (empty($weekSet)) {


                $sql = "INSERT INTO Schedule (week,year) VALUES (?,?)";

                $weekSet = $this->mainRecDB->dbQuery($sql, $WEEK, $YEAR);
            }
            $week_array = $this->getStartAndEndDate($WEEK, $YEAR);

            //$response .=$user_settings_query."<br>";

            $response .= "<tr>";
            $response .= "<td>" . $week_array['week_start'] . "</td>";
            $response .= "<td>" . $week_array['week_end'] . "</td>";


            $response .=       "<td class='info-border'>";
            $response .=           "<select mod = 'recording' site = 'formSubmit' class ='recordingform' weekid = '" . $i . "' role = 'primary_oncall' name='" . $YEAR . "_primary_oncall_" . $WEEK . "'>";
            $response .=           $this->name_select('primary_oncall', $WEEK, $YEAR);
            $response .=           "</select>";
            $response .=       "<td class='info-border'>";
            $response .=           "<select mod = 'recording' site = 'formSubmit' class ='recordingform' weekid = '" . $i . "' role = 'team_lead' name='" . $YEAR . "_team_lead_" . $WEEK . "'>";
            $response .=           $this->name_select('team_lead', $WEEK, $YEAR);
            $response .=           "</select>";
            $response .=       "</td>";



            $response .= "</tr>";

            if ($WEEK >= 52) {
                $WEEK = 1;
		$YEAR++;
                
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
        $sqlOnCall = "SELECT name FROM Entries WHERE recording_on_call = 'yes' ORDER BY name ASC";
        $onCall = $this->techDB->dbQuery($sqlOnCall);



        $dateQuery = "select " . $field . " FROM Schedule WHERE week = " . $sqldate . " AND year = " . $sqlyear;
        $onCallDates = $this->mainRecDB->dbQuery($dateQuery);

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

        if ($role == "primary_oncall") {
            $sql = "UPDATE Schedule SET primary_oncall = ? WHERE id = ?";
        } elseif ($role == "team_lead") {
            $sql = "UPDATE Schedule SET team_lead = ? WHERE id = ?";
        }
       
        $logfilename = "/var/www/html/NOC/app/Modules/RECORDING/techLogs.txt";
        $logfile = fopen($logfilename, "a+");

        if (is_writable($logfilename)) {

            $contents = date("Y-m-d h:i:s") . PHP_EOL . "SQL: " . $sql . PHP_EOL . "Role: " . $role . PHP_EOL . "Tech: " . $tech . PHP_EOL . PHP_EOL;

            fwrite($logfile, $contents);
        } else {
            var_dump("File not writable");
        }

        file_put_contents("./techLogs.txt", date("Y-m-d h:i:s") . $sql . PHP_EOL . "Role: " . $role . PHP_EOL . "Tech: " . $tech . PHP_EOL . PHP_EOL, FILE_APPEND);

        $this->mainRecDB->dbQuery($sql,  $tech, $weekID);
    }
}


