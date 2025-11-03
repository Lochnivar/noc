<?php

/**
 * The idea behind this file is to receive the ajax call from main.html and 
 * dispatch it to the correct module.  It will then return whatever back to main.html
 */

namespace Kovacorp\Noc;

require_once("../vendor/autoload.php");

foreach ($_POST as $k => $v) {
    $$k = $v;
}

date_default_timezone_set('America/New_York');
switch ($mod) {

    case "auth":
        $module = new Helpers\users\user();
        switch ($site) {

            case "login":

                $username = $_POST['username'];
                $pass = $_POST['password'];
                $response = $module->login($username, $pass);
                break;
            case "fetchForm":
                $response = $module->fetchForm();

                break;
        }
        break;
    case "keansissues":

        $module = new Modules\KEANS\keansissues();
        $response = $module->fetchClients($site);
        break;

    case "kamsissues":

        $module = new Modules\KAMS\kamsissues();
        $response = $module->fetchClients($site);
        break;
    case "keanscalllog":

        $module = new Modules\KEANSCALLLOG\keanscalllog();
        $response = $module->fetchClients($site);
        break;

    case "sitesallkeansissues":
        $module = new Modules\KEANS\keansissues();
        $response = $module->getSites();

        break;
    case "sitesallkamsissues":
        $module = new Modules\KAMS\kamsissues();
        $response = $module->getSites();

        break;

    case "sitesallkeanscalllog":
        $module = new Modules\KEANSCALLLOG\keanscalllog();
        $response = $module->getSites();

        break;

    case "sitesallcombined":
        $module = new Modules\COMBINED\calllogissues();
        $response = $module->getSites();
        break;

    case "combined":

        $module = new Modules\COMBINED\calllogissues();
        $response = $module->fetchClients($site);
        break;
    
    case "kamssites":
        $module = new Modules\KAMS\kamssites();
        $response = $module->getAllSites();

        break;
    
    case "keanssites":
        $module = new Modules\KEANS\keanssites();
        $response = $module->getAllSites();

        break;

    case "adminkeans":
        $module = new Modules\ADMINKEANS\adminkeans();
        $response = $module->fetchForm();

        break;

    case "keansphones":
        $module = new Modules\KEANSPHONES\keansphones();
        switch ($site) {

            case "submitkeansphones":
                $response = $module->submitKeansPhones();
                break;
            case "formSubmit":
                $response = $module->updateTech($_POST['weekID'], $_POST['role'], $_POST['tech']);
                break;
            case "all":
                $response = $module->loadGeneralCall();
                break;

            default:
                $site = ($site == "all") ? "ASE" : $site;
                $response = $module->fetchForm($site);

                break;
        }
        break;

    case "sitesallkeansphones":
        $module = new Modules\KEANSPHONES\keansphones();
        $response = $module->getSites();

        break;
    case "sitefill":

        break;

    case "techadmin":
        $module = new Modules\TECHS\techs();
        switch ($site) {

            case "fetchForm":
                $response = $module->fetchForm();

                break;
            case "fetchmodal":
                $techID = $_POST["techID"];
                $response = $module->getUserModal($techID);
                break;
            case "techsubmit":
                $payload = [];
                foreach ($_POST as $k => $v) {
                    $payload[$k] = $v;
                }

                $response = $module->techSubmit($payload);
                break;
        }

        break;

    case "recording":

        $module = new Modules\RECORDING\recording();

        switch ($site) {
            case "fetchForm":
                $response = $module->fetchForm();

                break;
            case "formSubmit":
                $response = $module->updateTech($_POST['weekID'], $_POST['role'], $_POST['tech']);
                break;
            default:

                return;
        }

        break;

    case "siteMute":

        $module = new Modules\KAMS\kamsissues();
        $response = $module->siteMute($site, $clicked);
        break;

    default:
}
unset($module);
if ($response) {
    echo $response;
}
