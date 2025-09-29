<?php

require_once "connection.php";
class Signup extends Database
{
    public function __construct()
    {
        parent::__construct();
    }
    public function insertData($name, $email, $username, $password)
    {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $query = $this->conn->prepare("INSERT INTO user (name, email, username, password) VALUES (?,?,?,?)");
        $query->bind_param('ssss', $name, $email, $username, $hashed_password);
        $query->execute();
        $query->close();
        echo "input success";
    }
    public function __destruct()
    {
        $this->conn->close();
    }
}
