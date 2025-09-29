<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
class LoginManager extends Database
{

    public function __construct()
    {
        parent::__construct();
    }

    public function authenticate($login, $password)
    {
        try {
            $login = mysqli_real_escape_string($this->conn, $login);
            $password = mysqli_real_escape_string($this->conn, $password);

            $sql = "SELECT 'admin' AS role, email, username, password
                    FROM admin
                    WHERE email = ? OR  username = ?
                    UNION
                    SELECT 'user' AS role, email, username, password
                    FROM user
                    WHERE email = ? OR  username = ?";

            $query = $this->conn->prepare($sql);
            $query->bind_param("ssss", $login, $login, $login, $login);
            $query->execute();
            $result = $query->get_result();
            $query->close();

            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                $hashedPassword = $row['password'];
                if (password_verify($password, $hashedPassword)) {
                    $_SESSION["role"] = $row['role'];
                    if ($_SESSION["role"] == 'user') {
                        
                        $sql = "SELECT * from user where email = ? OR  username = ?";
                        $query = $this->conn->prepare($sql);
                        $query->bind_param("ss", $login, $login);
                        $query->execute();
                        $result = $query->get_result();
                        $query->close();
                        $row = $result->fetch_assoc();

                        $_SESSION['userID'] = $row['userID'];
                        $_SESSION['name'] = $row['name'];
                        $_SESSION['email'] = $row['email'];
                        $_SESSION['username'] = $row['username'];
                        
                    }
                    echo $_SESSION["role"];
                    $this->close();
                } else {
                    echo "false";
                }
            } else {
                echo "no value";
                $this->close();
            }
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}