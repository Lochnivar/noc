<?php

namespace Kovacorp\Noc\Helpers\database;

class databaseAdapter
{
    public $dbConn;
    public function __construct($db)
    {
        $this->buildDBConn($db);
    }

    public function getSiteEntries($site)
    {

        $sql = "SELECT * FROM Entries WHERE site IN (
            SELECT alias FROM siteLink WHERE siteid = ?
            ) ORDER BY id DESC LIMIT 60;";

        return $this->dbQuery($sql, $site);
    }

    public function getSiteEntriesAll()
    {
        $sql = "SELECT * FROM Entries ORDER BY id DESC LIMIT 20;";
        return $this->dbQuery($sql);
    }

    public function getRecordingCallLogs($site)
    {
        $sql = "SELECT * FROM Call_Logs WHERE Site= ? ORDER BY id DESC LIMIT 60;";

        return $this->dbQuery($sql, $site);
    }

    public function getRecordingCallLogsAll()
    {
        $sql = "SELECT * FROM Call_Logs ORDER BY id DESC LIMIT 20;";
        return $this->dbQuery($sql);
    }

    public function getRecordingIssues($site)
    {
        $sql = "SELECT * FROM Issues WHERE site_name = ? ORDER BY id DESC;";

        return $this->dbQuery($sql, $site);
    }

    public function getRecordingIssuesAll()
    {
        $sql = "SELECT * FROM Issues ORDER BY id DESC LIMIT 20;";
        return $this->dbQuery($sql);
    }

    public function getKeansCallLogs($site)
    {
        $sql = "SELECT * FROM Call_Logs WHERE site= '" . $site . "' ORDER BY id DESC LIMIT 30;";
        return $this->dbQuery($sql, $site);
    }

    public function getKeansCallLogsAll()
    {
        $sql = "SELECT * FROM Call_Logs ORDER BY id DESC LIMIT 20;";
        return $this->dbQuery($sql);
    }

    public function getTechByPhone($phone)
    {
        $sql = "SELECT name FROM Entries WHERE cell_phone = ?";
        return $this->dbQuery($sql, $phone);
    }

    public function getTechByID($techID)
    {
        $sql = "SELECT * FROM Entries WHERE id = ?";

        return $this->dbQuery($sql, $techID);
    }

    public function getAllTechs()
    {
        $sql = "SELECT * FROM Entries";
        return $this->dbQuery($sql);
    }

    public function getOnCallTechs()
    {
        $sql = "SELECT * FROM Entries WHERE keans_on_call = 'yes' ORDER BY name";
        return $this->dbQuery($sql);
    }

    private function buildDBConn($db)
    {
        $environ = file_get_contents("/var/www/html/NOC/app/Bones/configs/environment.json");
        $dbValues = json_decode($environ, true);

        $host = $dbValues[$db]['database']['host'];
        $username = $dbValues[$db]['database']['username'];
        $password = $dbValues[$db]['database']['password'];
        $dbase = $dbValues[$db]['database']['db'];

        try {
            $this->dbConn = new \PDO("mysql:dbname=" . $dbase . ";host=" . $host, $username, $password);
        } catch (\Exception $e) {
            var_dump("Error");
            file_put_contents("/tmp/lockwoood-errors.log", "DB Connection issues : " . $e->getMessage(), FILE_APPEND);
        }
    }

    public function dbQuery($sql, ...$values)
    {
        $qry = $this->dbConn->prepare($sql);
        $x = 1;
        foreach ($values as $value) {
            if (is_int($value)) {
                $param = \PDO::PARAM_INT;
            } elseif (is_bool($value)) {
                $param = \PDO::PARAM_BOOL;
            } elseif (is_null($value)) {
                $param = \PDO::PARAM_NULL;
            } elseif (is_string($value)) {
                $param = \PDO::PARAM_STR;
            } else {
                $param = FALSE;
            }

            $qry->bindValue($x, $value, $param);
            $x++;
        }
        $qry->execute();

        $response = $qry->fetchAll();


        return $response;
    }
}
