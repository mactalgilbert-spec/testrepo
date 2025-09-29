<?php

class DeleteManager extends Database {

    public function __construct()
    {
        parent::__construct();
    }
    public function deleteBlog($id) {
        $sql = "DELETE FROM posts WHERE post_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $this->close();
        echo json_encode(['success' => true]);
    }

    public function deleteComment($id) {
        $sql = "DELETE FROM comments WHERE comment_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $this->close();
        echo json_encode(['success' => true]);
    }
}

