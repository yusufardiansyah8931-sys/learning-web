<?php
class Database
{
    private $db = null;
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "db_learning";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO("mysql:host=$this->servername;port=$this->port;dbname=$this->dbname", $this->username, $this->password);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();
        return $query->fetchAll();
    }

    public function getWhere($tabel, $where)
    {
        $setCondition = [];
        foreach ($where as $key => $value) {
            $setCondition[] = $key . "='" . $value . "'";
        }
        $setCondition = implode(" AND ", $setCondition);
        $s = "SELECT * FROM $tabel WHERE $setCondition";
        $query = $this->db->prepare($s);
        $query->execute();
        return $query->fetchAll();
    }

    public function get($tabel, $where)
    {
        $setCondition = [];
        foreach ($where as $key => $value) {
            $setCondition[] = $key . "='" . $value . "'";
        }
        $setCondition = implode(" AND ", $setCondition);
        $s = "SELECT * FROM $tabel WHERE $setCondition LIMIT 1";
        $query = $this->db->prepare($s);
        $query->execute();
        return $query->fetch();
    }

    public function countWhere($tabel, $where)
    {
        $setCondition = [];
        foreach ($where as $key => $value) {
            $setCondition[] = $key . "='" . $value . "'";
        }
        $setCondition = implode(" AND ", $setCondition);
        $query = $this->db->prepare("SELECT * FROM $tabel WHERE $setCondition");
        $query->execute();
        return $query->rowCount();
    }

    public function del($tabel, $where)
    {
        $setCondition = [];
        foreach ($where as $key => $value) {
            $setCondition[] = $key . "='" . $value . "'";
        }
        $setCondition = implode(" AND ", $setCondition);
        $query = $this->db->prepare("DELETE FROM $tabel WHERE $setCondition");
        $query->execute();
        return $query->rowCount();
    }

    public function insert($table, $data = [])
    {
        try {
            $columnsArray = array_keys($data);
            $columnsString = implode(',', $columnsArray);
            $valuesArray = array_values($data);
            $valuesCount = count($valuesArray);
            $valuesPlaceholder = '';
            for ($i = 0; $i < $valuesCount; $i++) {
                $valuesPlaceholder .= '?,';
            }
            $valuesPlaceholder = rtrim($valuesPlaceholder, ',');
            $query = "INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)";
            $statement = $this->db->prepare($query);
            $statement->execute($valuesArray);
            return 1;
        } catch (\PDOException $e) {
            return 0;
        }
    }

    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            $setExp = [];
            foreach ($setvals as $key => $value) {
                $setExp[] = $key . "='" . $value . "'";
            }
            $setExp = implode(", ", $setExp);

            $setCondition = [];
            foreach ($condition as $key => $value) {
                $setCondition[] = $key . "='" . $value . "'";
            }
            $setCondition = implode(" AND ", $setCondition);

            $stmt = $this->db->prepare("UPDATE $tabel SET $setExp WHERE $setCondition");
            $stmt->execute();
            return 1;
        } catch (Exception $e) {
            return 0;
        }
    }

    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();
        return $query->fetchAll();
    }
}
?>