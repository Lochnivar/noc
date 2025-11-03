<?php

namespace Kovacorp\Noc\Helpers\users;

use Kovacorp\Noc\Helpers\database\databaseAdapter as dbAdapter;

class user
{

    public function __construct()
    {
        $this->dbConn = new dbAdapter("kova-techs");
    }

    public function login($username, $pass)
    {
        /**
         * integrating with AD LDAP.  Assume success until integration
         *
         * @return void
         */

        if (empty($username) || empty($pass)) {
            echo "Empty Username or Password";
            return null;
        }

        $sql = "SELECT admin FROM Entries WHERE ldap = ?";
        $adminCheck = $this->dbConn->dbQuery($sql, $username);

        //Simple Admin check.  May evolve

        if($adminCheck == 0 || $adminCheck == null){
            echo "Permission Denied.  Not listed as Admin";
            return null;
        }

        $ldap = file_get_contents("/var/www/html/NOC/app/Bones/configs/environment.json");
        $ldapJSON = json_decode($ldap, true);
        $ldapDN = $ldapJSON['ldap']['domainName'] . "\\" . $username;

        $ldapConn = ldap_connect($ldapJSON['ldap']['host'], $ldapJSON['ldap']['port']);

        $logCheck = ldap_bind($ldapConn, $ldapDN, $pass);

        if ($logCheck) {
            return $this->fetchButtons();
        } else {
            echo "Invalid Password";
        }
    }

    public function fetchButtons()
    {

        $response = <<<CLOSE
        
        <button type='button' mod = 'adminkeans' site='all' class='btn btn-primary btn-lg' style='color:white'>KEANS
            Schedule</button>
        <button type='button' mod = 'techadmin'  site='fetchForm' class='btn btn-primary btn-lg' style='color:white'>TECH
            Settings</button>
        <button type='button' mod = 'recording' site='fetchForm' class='btn btn-primary btn-lg' style='color:white'>Recording
            Schedule</button>
CLOSE;

        return $response;
    }

    public function fetchForm()
    {
        $response = <<<CLOSE

        <div class="container" id="login-dialog">
        <div class="row">
            <div class="col-lg-3 col-md-2"></div>
            <div class="col-lg-6 col-md-8 login-box">
                <div class="col-lg-12 login-key">
                    <i class="fa fa-key" aria-hidden="true"></i>
                </div>
                <div class="col-lg-12 login-title">
                    ADMIN LOGIN
                </div>

                <div class="col-lg-12 login-form">
                    <div class="col-lg-12 login-form">
                        
                            <div class="form-group">
                                <label class="form-control-label">USERNAME</label>
                                <input type="text" class="form-control" id = "username">
                            </div>
                            <div class="form-group">
                                <label class="form-control-label">PASSWORD</label>
                                <input type="password" class="form-control" id="password" >
                            </div>

                            <div class="col-lg-12 loginbttm">
                                <div class="col-lg-6 login-btm login-text">
                                    <!-- Error Message -->
                                </div>
                                <div class="col-lg-6 login-btm login-button">
                                    <button mod="auth" site="login" id="sendLogin" class="btn btn-primary btn-lg">LOGIN</button>
                                </div>
                            </div>
                        
                    </div>
                </div>
                <div class="col-lg-3 col-md-2"></div>
            </div>
        </div>

CLOSE;
        return $response;
    }
}
