<?php

require_once "connection.php";

class EmailChecker extends Database
{

    public function __construct()
    {
        parent::__construct();
    }

    public function emailExists($email)
    {
        $query = $this->conn->prepare('SELECT COUNT(*) FROM user WHERE email = ?');
        $query->bind_param('s', $email);

        // Execute the query
        $query->execute();

        // Fetch the result
        $query->bind_result($count);
        $query->fetch();

        // Close the statement
        $query->close();

        // Return true if the count is greater than 0, otherwise false
        return $count == 0 ? 'true' : 'false';
    }

    // Destructor to close the database connection
    public function __destruct()
    {
        $this->conn->close();
    }
}
