<?php

class updateManager extends Database
{
    public function __construct()
    {
        parent::__construct();
    }

    public function updateProfile($userID, $name, $email, $username, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $query = $this->conn->prepare("UPDATE user 
                                       SET name = ?, 
                                           email = ?, 
                                           username = ?, 
                                           password = ? 
                                       WHERE userID = ?");
        $query->bind_param('ssssi', $name, $email, $username, $hashedPassword, $userID);
        if ($query->execute()) {
            echo "Profile updated successfully";
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['username'] = $username;
        } else {
            echo "Error updating profile: " . $query->error;
        }
        
       
       
        $query->close();
        
    }

    public function updateblogs($id, $title, $content, $author, $date, $category, $image)
    {
        $query = $this->conn->prepare("UPDATE posts
                        SET title = ?,
                            content = ?,
                            author = ?, 
                            date = ?, 
                            category = ?, 
                            image = ?
                        WHERE post_id = ?");
        $query->bind_param('ssssssi', $title, $content, $author, $date, $category, $image, $id);
        if ($query->execute()) {
            echo "Input update success";
        } else {
            echo "Error: " . $query->error;
        }
        $query->close();
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}