<?php
class Database {
    private $host = "localhost";
    private $db_name = "seminaire";
    private $username = "root";
    private $password = "";
    private $conn;
    public function getConnection() {
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception){
            echo "Connexion BD impossible : " . $exception->getMessage();
        }
        return $this->conn;
    }
}

?>