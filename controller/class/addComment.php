<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class addComment extends Database
{

    public function __construct()
    {
        parent::__construct();
    }

    public function insertData($postID, $name, $comment)
    {
        $userID = $_SESSION['userID'];
        $query =  $this->conn->prepare("INSERT INTO comments (post_id, userID, name, comment) VALUES (?, ?, ?, ?)");
        $query->bind_param('iiss', $postID, $userID, $name, $comment);
        $query->execute();
        $query->get_result();
        $query->close();
        echo json_encode(array("success" => true));

    }
}