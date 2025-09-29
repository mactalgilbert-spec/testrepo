<?php

class PopulateCard extends Database
{
    public function getBlogData($id = null)
    {
        $query = "SELECT posts.post_id, posts.title, posts.content, posts.author, posts.date, posts.category, posts.image
                  FROM posts";
        if ($id != null) {
            $query .= " WHERE posts.post_id = " . $id;
        }

        $query = $this->conn->prepare($query);
        $query->execute();
        $result = $query->get_result();
        $query->close();

        if ($result) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            return $data;
        }

        return [];
    }

    public function getComment($id)
    {
        $query = "SELECT 
              p.post_id,
              p.title,
              p.content,
              p.author,
              p.date,
              p.category,
              p.image,
              c.name,
              c.comment
          FROM 
              posts p
          LEFT JOIN
              comments c ON p.post_id = c.post_id";

        if ($id != null) {
            $query .= " WHERE p.post_id = " . $id;
        }

        $query = $this->conn->prepare($query);
        $query->execute();
        $result = $query->get_result();
        $query->close();

        if ($result) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            return $data;
        }
        return [];
    }

    public function addLike($postID, $userID)
    {
        $query = "INSERT INTO likes (post_id, user_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $postID, $userID);
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }
        $stmt->close();
        return false;
    }

    public function removeLike($postID, $userID)
    {
        $query = "DELETE FROM likes WHERE post_id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $postID, $userID);
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        }
        $stmt->close();
        return false;
    }

    public function getLikeCount($postID)
    {
        $query = "SELECT COUNT(*) as like_count FROM likes WHERE post_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $postID);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $result['like_count'];
    }

    public function userLiked($postID, $userID)
    {
        $query = "SELECT COUNT(*) as count FROM likes WHERE post_id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $postID, $userID);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $result['count'] > 0;
    }
}