<?php

require_once "connection.php";

class UsernameChecker extends Database
{
    public function __construct()
    {
        parent::__construct();
    }
    public function usernameExists($username)
    {
        $query = $this->conn->prepare('SELECT COUNT(*) FROM user WHERE username = ?');
        $query->bind_param('s', $username);
        $query->execute();
        $query->bind_result($count);
        $query->fetch();
        $query->close();
        return $count == 0 ? 'true' : 'false';
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}
