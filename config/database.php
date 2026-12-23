<?php 
 // creating the connection with datatbase
class Database{
    private $host = "localhost";
    private $db_name = "mediconnect_db";
    private $username = "root";
    private $password = "";

    public function connect () {
        try {
             $conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,// data source name
                $this->username,
                $this->password
            );
            // configures how it handles the database error
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conn;

        } catch (PDOException $e) {

            die("Database connection failed: " . $e->getMessage());

        }
    }
}