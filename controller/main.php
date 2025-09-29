<?php
require_once 'class/classes.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action"])) {
    $action = $_POST["action"];

    switch ($action) {

        case 'checkEmail':
            $checkEmail = new EmailChecker();
            $email = $_POST['email'] ?? '';
            $result = $checkEmail->emailExists($email);
            echo $result;
            break;

        case 'checkUsername':
            $checkUsername = new UsernameChecker();
            $username = $_POST['username'] ?? '';
            $result = $checkUsername->usernameExists($username);
            echo $result;
            break;

        case 'signupUser':
            $signupUser = new Signup();
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            $signupUser->insertData($name, $email, $username, $password);
            break;

        case 'userLogin':
            $Userlogin = new LoginManager();
            $login = $_POST['login'] ?? '';
            $password = $_POST['password'] ?? '';
            $Userlogin->authenticate($login, $password);
            break;

        case 'BlogsTableData':
            $dataTable = new TableData();
            $dataTable->getBlogData();
            break;

        case 'CommentsTableData':
            $dataTable = new TableData();
            $dataTable->getCommentsData();
            break;

        case 'addComment':
            $postID = $_POST['post_id'] ?? '';
            $name = $_POST['name'] ?? '';
            $comment = $_POST['comment'] ?? '';
            $addComment = new addComment();
            $addComment->insertData($postID, $name, $comment);
            break;

        case 'updateProfile':
            $userID = $_SESSION['userID'] ?? '';
            $name = $_POST['updateName'] ?? '';
            $email = $_POST['updateEmail'] ?? '';
            $username = $_POST['updateUsername'] ?? '';
            $password = $_POST['updatePassword'] ?? '';
            $updateManager = new updateManager();
            $updateManager->updateProfile($userID, $name, $email, $username, $password);
            break;

        case 'adminInsertBlogs':
            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';
            $author = $_POST['author'] ?? '';
            $date = $_POST['date'] ?? '';
            $category = $_POST['category'] ?? '';
            $pictureName = $_POST['pictureName'] ?? '';
            $targetDir = '../view/img/blogs/';

            if ($pictureName) {
                $targetFilePath = $targetDir . $pictureName;
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                // Check if the file already exists
                if (file_exists($targetFilePath)) {
                    $fileInfo = pathinfo($pictureName);
                    $fileName = $fileInfo['filename'];
                    $fileExtension = $fileInfo['extension'];
                    $counter = 1;
                    // Generate a new unique filename
                    while (file_exists($targetDir . $fileName . '_' . $counter . '.' . $fileExtension)) {
                        $counter++;
                    }
                    $newFileName = $fileName . '_' . $counter . '.' . $fileExtension;
                    $targetFilePath = $targetDir . $newFileName;
                    $pictureName = $newFileName; // Update the pictureName variable
                }
                move_uploaded_file($_FILES["pictureFile"]["tmp_name"], $targetFilePath);
            } else {
                // Handle the error when pictureName is not provided
                echo "Error: pictureName is not provided.";
            }
            $insertDataTalent = new insertManager();
            $insertDataTalent->insertBlogs($title, $content, $author, $date, $category, $pictureName);
            break;

        case 'adminupdateBlogs':
            $id = $_POST['post_id'] ?? '';
            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';
            $author = $_POST['author'] ?? '';
            $date = $_POST['date'] ?? '';
            $category = $_POST['category'] ?? '';
            $blogimage = $_POST['blogimage'] ?? '';
            $pictureName = $_POST['pictureName'] ?? '';
            $targetDir = '../view/img/blogs/';

            if ($pictureName) {
                $targetFilePath = $targetDir . $pictureName;
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                // Check if the file already exists
                if (file_exists($targetFilePath)) {
                    $fileInfo = pathinfo($pictureName);
                    $fileName = $fileInfo['filename'];
                    $fileExtension = $fileInfo['extension'];
                    $counter = 1;
                    // Generate a new unique filename
                    while (file_exists($targetDir . $fileName . '_' . $counter . '.' . $fileExtension)) {
                        $counter++;
                    }
                    $newFileName = $fileName . '_' . $counter . '.' . $fileExtension;
                    $targetFilePath = $targetDir . $newFileName;
                    $pictureName = $newFileName; // Update the pictureName variable
                }
                move_uploaded_file($_FILES["pictureFile"]["tmp_name"], $targetFilePath);
                $blogimageFilePath = $targetDir . $blogimage;
                unlink($blogimageFilePath);
            } else {
                $pictureName = $blogimage;
            }
            $insertDataTalent = new updateManager();
            $insertDataTalent->updateblogs($id, $title, $content, $author, $date, $category, $pictureName);
            break;

        case 'adminDeleteBlog':
            $id = $_POST['id'] ?? '';
            $pictureName = $_POST['pictureName'] ?? '';
            $targetDir = '../view/img/blogs/';
            $targetFilePath = $targetDir . $pictureName;
            unlink($targetFilePath);

            $deleteDataConcert = new deleteManager();
            $deleteDataConcert->deleteBlog($id);
            break;
            
        case 'adminInsertComment':
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $message = $_POST['message'] ?? '';
            $created = $_POST['created_at'] ?? '';

            $insertDataTalent = new insertManager();
            $insertDataTalent->insertComment($name, $email, $subject, $message, $created);
            break;

        case 'adminDeleteComment':
            $id = $_POST['id'] ?? '';

            $deleteDataConcert = new deleteManager();
            $deleteDataConcert->deleteComment($id);
            break;

        case 'likefunctionality':
            $postID = $_POST['post_id'] ?? null;
            $userID = $_POST['user_id'] ?? null;
            $likeAction = $_POST['like_action'] ?? '';
                
            if ($postID && $userID) {
                $card = new PopulateCard();
                if ($likeAction === 'addLike') {
                    $card->addLike($postID, $userID);
                } elseif ($likeAction === 'removeLike') {
                    $card->removeLike($postID, $userID);
                }
                $likeCount = $card->getLikeCount($postID);
                $response['success'] = true;
                $response['like_count'] = $likeCount;
            } else {
                $response['error'] = 'Invalid post ID or user ID.';
            }
            echo json_encode($response);
            exit;
            }   
}