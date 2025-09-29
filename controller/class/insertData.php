<?php

class insertManager extends Database
{
    public function insertBlogs($title, $content, $author, $date, $category, $pictureName)
    {
        $query = $this->conn->prepare("INSERT INTO posts (title, content, author, date, category, image) VALUES (?,?,?,?,?,?)");
        $query->bind_param('ssssss', $title, $content, $author, $date, $category, $pictureName);
        $query->execute();
        $query->close();
        echo "Input success";
    }

    public function insertComment($name, $email, $subject, $message, $created)
    {
        $query = $this->conn->prepare("INSERT INTO comments (name, email, subject, message, created_at) VALUES (?,?,?,?,?)");
        $query->bind_param('ssssd', $name, $email, $subject, $message, $created);
        $query->execute();
        $query->close();
        echo "Input success";
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}