<?php

class Database {
    private $db_server = 'localhost';
    private $db_username = 'root';
    private $db_password = '';
    private $db_name = 'truetone';
    private $db_port = '3306';
    protected $conn;

    public function __construct() {
        try {
            $this->conn = new mysqli($this->db_server, $this->db_username, $this->db_password, $this->db_name, $this->db_port);
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
        } catch (Exception $e) {
            die("ERROR: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->conn;
    }

    public function close() {
        $this->conn->close();
    }
}

