<?php

class Database{
public $conn;

public function __construct(){

    
$this->conn = new mysqli("localhost", "root", "", "lab_automation");

if ($this->conn->connect_error) {
    die("Connection failed: " . $this->conn->connect_error);
}
}

}

?>