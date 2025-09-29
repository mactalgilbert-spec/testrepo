<?php
class TableData extends Database
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getBlogData()
    {
        $sql = "SELECT
        posts.post_id,
        posts.title,
        posts.content,
        posts.author,
        posts.date,
        posts.category,
        posts.image
        FROM
        posts";

        // Prepare the statement
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        // Initialize an array to store the data
        $data = array();

        if ($result->num_rows === 0) {
            // Return an empty status if there are no rows
            echo json_encode(array("status" => "empty"));
        } else {
            $count = 1;
            while ($row = $result->fetch_assoc()) {
                // Create a row data array matching the DataTable columns
                $row_data = array(
                    "num" => $count++,
                    "postID" => $row['post_id'],
                    "title" => $row['title'],
                    "content" => $row['content'],
                    "author" => $row['author'],
                    "date" => $row['date'],
                    "category" => $row['category'],
                    "image" => $row['image']
                );
                $data[] = $row_data;
            }

            echo json_encode(array("status" => "success", "data" => $data));
        }
    }

    public function getCommentsData()
    {
        $sql = "SELECT
            comments.comment_id,
            comments.post_id,
            comments.userID,
            comments.name,
            comments.comment
        FROM
            comments";

        // Prepare the statement
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        // Initialize an array to store the data
        $data = array();

        if ($result->num_rows === 0) {
            // Return an empty status if there are no rows
            echo json_encode(array("status" => "empty"));
        } else {
            $count = 1;
            while ($row = $result->fetch_assoc()) {
                // Create a row data array matching the DataTable columns
                $row_data = array(
                    "num" => $count++,
                    "commentID" => $row['comment_id'],
                    "postID" => $row['post_id'],
                    "userID" => $row['userID'],
                    "name" => $row['name'],
                    "comment" => $row['comment']
                );
                $data[] = $row_data;
            }

            echo json_encode(array("status" => "success", "data" => $data));
        }
    }

}
