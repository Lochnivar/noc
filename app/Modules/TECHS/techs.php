<?php

namespace Kovacorp\Noc\Modules\TECHS;

use ClosedGeneratorException;
use Kovacorp\Noc\Helpers\database\databaseAdapter as dbAdapter;

class techs
{

  public $techDB;
  public $pbxDB;

  public function __construct()
  {
    $this->techDB = new dbAdapter('kova-techs');
    $this->pbxDB = new dbAdapter('pbxlink');
  }

  public function fetchForm()
  {
    //$db = new dbAdapter("kams-issues");

    $response = <<<CLOSE
        
        <table class="table table-bordered table-hover table-striped">
  <thead>
    <tr>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">User</th>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">Extension</th>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">Cell</th>
	  <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">EMAIL</th>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">Recording</th>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">KAMS</th>
      <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">KEANS</th>
	  <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">SMS</th>
    <th scope="col" style="position:sticky;top: 0;background-color:black;color:white">ADMIN</th>
    </tr>
  </thead>
  <tbody>
CLOSE;

    $sql = "SELECT * FROM users WHERE extension < 220 ORDER BY extension;";
    $techs = $this->pbxDB->dbQuery($sql);

    foreach ($techs as $tech) {

      $sql = "SELECT * FROM Entries  WHERE phone_extension = ?";

      $techFetch = $this->techDB->dbQuery($sql, $tech['extension']);
      $techDetails = $techFetch[0];

      $response .= "<tr class = 'techrow' mod = 'techadmin' site = 'fetchmodal' techid = '" . $techDetails['id'] . "'>";
      $response .=  "<td>" . $techDetails['name'] . "</td>";
      $response .=  "<td>" . $tech['extension'] . "</td>";
      $response .=  "<td>" . $techDetails['cell_phone'] . "</td>";
      $response .=  "<td>" . $techDetails['email'] . "</td>";

      if ($techDetails['recording_on_call'] == 'no') {
        $response .=  "<td><input type='hidden' class='form-check-input' id='recording_on_call' name='recording_on_call' value = 'no'>";
        $response .=  "<input type='checkbox' class='form-check-input' id='recording_on_call' name='recording_on_call' value = 'yes'></td>";
      } else {
        $response .=  "<td><input type='hidden' class='form-check-input' id='recording_on_call' name='recording_on_call' value = 'no'>";
        $response .=  "<input type='checkbox' class='form-check-input' id='recording_on_call' name='recording_on_call' value = 'yes' checked></td>";
      }

      if ($techDetails['kams_on_call'] == 'no') {
        $response .=  "<td><input type='hidden' class='form-check-input' id='kams_on_call' name='kams_on_call' value = 'no'>";
        $response .=  "<input type='checkbox' class='form-check-input' id='kams_on_call' name='kams_on_call' value = 'yes'></td>";
      } else {
        $response .=  "<td><input type='hidden' class='form-check-input' id='kams_on_call' name='kams_on_call' value = 'no'>";
        $response .=  "<input type='checkbox' class='form-check-input' id='kams_on_call' name='kams_on_call' value = 'yes' checked></td>";
      }

      if ($techDetails['keans_on_call'] == 'no') {
        $response .=  "<td><input type='hidden' class='form-check-input' id='keans_on_call' name='keans_on_call' value = 'no'>";
        $response .=  "<input type='checkbox' class='form-check-input' id='keans_on_call' name='keans_on_call' value = 'yes'></td>";
      } else {
        $response .=  "<td><input type='hidden' class='form-check-input' id='keans_on_call' name='keans_on_call' value = 'no'>";
        $response .=  "<input type='checkbox' class='form-check-input' id='keans_on_call' name='keans_on_call' value = 'yes' checked></td>";
      }

      if ($techDetails['sms_enabled'] == 'no') {
        $response .=  "<td><input type='hidden' class='form-check-input' id='sms_enabled' name='sms_enabled' value = 'no'>";
        $response .=  "<input type='checkbox' class='form-check-input' id='sms_enabled' name='sms_enabled' value = 'yes'></td>";
      } else {
        $response .=  "<td><input type='hidden' class='form-check-input' id='sms_enabled' name='sms_enabled' value = 'no'>";
        $response .=  "<input type='checkbox' class='form-check-input' id='sms_enabled' name='sms_enabled' value = 'yes' checked></td>";
      }
      if ($techDetails['admin'] == null) {
        $response .=  "<td><input type='hidden' class='form-check-input' id='admin' name='admin' value = 'no'>";
        $response .=  "<input type='checkbox' class='form-check-input' id='admin' name='admin' value = 'yes'></td>";
      } else {
        $response .=  "<td><input type='hidden' class='form-check-input' id='admin' name='admin' value = 'no'>";
        $response .=  "<input type='checkbox' class='form-check-input' id='admin' name='admin' value = 'yes' checked></td>";
      }
      $response .= "</tr>";
    }

    $response .= <<<CLOSE
  </tbody>
</table>

CLOSE;

    return $response;
  }

  public function getUserModal($userID)
  {

    $tech = $this->techDB->getTechByID($userID);

    foreach ($tech[0] as $k => $v) {

      $$k = $v;
    }

    $response = <<<CLOSE
       
        <form id = "techModal">      <table>
CLOSE;

    $response .= '<tr><td>Name</td><td colspan = "2"><input type = "textbox" value = "' . $name . '" id = "user"></td></tr>';
    $response .= '<tr><td>Email Address</td><td colspan = "2"><input  type = "textbox" id = "email" value = "' . $email . '"></td></tr>';
    $response .= '<tr><td>Phone Extension</td><td><input type = "textbox" id = "phone_extension" value = "' . $phone_extension . '"></td></tr>';
    $response .= '<tr><td>Cell Phone</td><td><input type = "textbox" id = "cell_phone" value = "' . $cell_phone . '"></td></tr>';
    $response .= '<tr><td>LDAP Username</td><td><input type = "textbox" id = "ldap" value = "' . $ldap . '"></td></tr>';
    $response .= "<tr><td colspan = 2 align = 'center'>ON Call</td></tr>";

    $checked = ($recording_on_call == "yes") ? "checked" : null;
    $response .= '<tr><td>Recording</td><td><input type = "checkbox" id="recording_on_call" ' . $checked . '></td></tr>';
    unset($checked);

    $checked = ($kams_on_call == "yes") ? "checked" : null;
    $response .= '<tr><td>KAMS</td><td><input type = "checkbox" id="kams_on_call" ' . $checked . '></td></tr>';
    unset($checked);

    $checked = ($keans_on_call == "yes") ? "checked" : null;
    $response .= '<tr><td>KEANS</td><td><input type = "checkbox" id="keans_on_call" ' . $checked . '></td></tr>';
    unset($checked);

    $checked = ($sms_enabled == "yes") ? "checked" : null;
    $response .= '<tr><td>SMS Enabled</td><td><input type = "checkbox" id="sms_enabled" ' . $checked . '></td></tr>';
    unset($checked);

    $checked = (is_null($admin)) ? null : "checked";
    $response .= '<tr><td>Admin Account</td><td><input type = "checkbox" id="admin" ' . $checked . '></td></tr>';
    unset($checked);

    $response .= "<tr><td colspan = 2 align = 'center'>";
    $response .= "<button mod = 'techadmin' type = 'button' site='techmodal' id='sendTechChanges' ";
    $response .= "techid = '" . $id . "' class='btn btn-secondary btn-tiny'>";
    $response .= "Submit Changes</button></td></tr></table></form>";

    return $response;
  }

  public function techSubmit($payload)
  {
    $chkArray = [
      "recording_on_call",
      "kams_on_call",
      "keans_on_call",
      "sms_enabled"
    ];

    foreach ($payload as $k => $v) {
      if (in_array($k, $chkArray)) {
        $v = ($v == "true") ? "yes" : "no";
      }
      $$k = $v;
    }

    $sql = "UPDATE Entries SET
                  name = ?,
                  phone_extension = ?,
                  cell_phone = ?,
                  email = ?,
                  ldap = ?,
                  recording_on_call = ?,
                  kams_on_call = ?,
                  keans_on_call = ?,
                  sms_enabled = ?
            WHERE id = ?";

    $this->techDB->dbQuery($sql, $user, $phone_extension, $cell_phone, $email, $ldap, $recording_on_call, $kams_on_call, $keans_on_call, $sms_enabled, $techid);
  }
}
