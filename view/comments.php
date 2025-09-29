<?php
    require dirname(__FILE__) . '/components/header.php'; 
    require_once '../controller/class/classes.php';

    $postID = $_GET['posts'];

    $card = new PopulateCard();
    $data = $card->getComment($postID);
?>

<style>

.bg-container {
    padding: 60px 60px;
    background: #A4E1FF;
    background-size: cover;
    color: black;
    padding: 10% 10%;
}

.bg-container img {
    width: 40%;
    height: auto;
}

.bg-container h1 {
    font-weight: 700;
}

.media-body {
    color: black;
    padding-left: 5%;
}

.media-body .btn-dark {
    background: #0d0c42;
    border-radius: 50px;
    padding: 10px 60px;
    font-size: 18px;
    font-weight: 600;
}

.media-container {
    display: flex; 
    align-items: center; 
}

.media-container .media-body {
    flex: 1; 
}

.media-container p {
    margin-top: 0; 
    letter-spacing: 2px;
}

.bold{
    font-family: 'MontserratBold';
}

#publish{
        color: #fff;
        background-color: #03132e;
        border-radius: 20px;
    }

.comment-container {
    background-color: #73C2FB;
    border: 1px solid #fff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    margin-bottom: 20px;
    width: calc(100% - 20px); /* Adjust to have 3 cards per row */
    box-sizing: border-box;
}

.comment-container .comment{
    background-color: #fff;
    border-radius: 8px;
    border: 1px solid #000;
    padding: 10px;
    margin: 8px;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
}

.like-button {
    background-color: #fff;
    color: #000;
    border: 1px solid #0096FF;
    padding: 8px 16px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

.like-button.liked {
    background-color: #0096FF;
    color: #fff;
    border-color: #0096FF; 
}

.like-button:hover {
    background-color: #0096FF;
}


</style>

<main class="bg-container">
    <?php
    if (!empty($data)) {
        $row = $data[0];
        $postID = $row['post_id'];
        $title = $row['title'];
        $content = $row['content'];
        $author = $row['author'];
        $date = date("F j, Y", strtotime($row['date']));
        $category = $row['category'];
        $image = $row['image'];
        $name = $row['name'];
        $comment = $row['comment'];
        

        echo "<div class='media-container mb-5'>";
        echo    "<img class='align-self-center mr-3' src='../view/img/blogs/" . $image . "' alt='Generic placeholder image'>";
        echo    "<div class='media-body'>";
        echo        "<h1 class='mt-0 bold'>" . $title . "</h1>";
        echo        "<p>" . $date . " | " . $category . "</p>";
        echo        "<p>" . $content . " | ".$author."</p>";
        echo        "<div class='button-container'>";
                        $userID = $_SESSION['userID'];
                        $isLiked = $card->userLiked($postID, $userID);
                        $likeCount = $card->getLikeCount($postID);
                        $likeButtonClass = $isLiked ? 'liked' : '';
        echo            "<button class='like-button $likeButtonClass' data-liked='$isLiked'>Like <span class='like-count'>$likeCount</span></button>";
        echo        "</div>";
        echo    "</div>";
        echo "</div>";
    } else {
        echo "No comment data found.";
    }
    ?>
    
    <div class="commentform">
        <?php
            if (isset($_SESSION['username'])) {
                echo "<h3 class='mb-3 mt-2 bold'>Hello, " . $_SESSION['username'] . "!</h3>";
            } else {
                echo "<h3 class='mb-3 mt-2 bold'>Hello!</h3>";
            }
        ?>
        <!--<label class="mb-1" for="email">Username:</label>!-->
        <input type="username" id="username" class="form-control" name="text" value="<?php echo isset($_SESSION['username']) ? $_SESSION['username'] : ''; ?>" hidden>
        <!--<label class="mb-1" for="email">Email:</label>!-->
        <input type="email" id="email" class="form-control" name="email" placeholder="Enter your email" value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>" hidden>
        <label class="mb-1 mt-1" for="address">Leave your Comment here:</label>
        <textarea id="comment" class="form-control" name="comment" placeholder="Leave your Comment here" require></textarea>
        </div>
        <button type="button" class="btn mt-2 bold p-2 px-3" id="publish">Publish</button>

        <h2 class="mt-5 mb-0 bold">Comment Section</h2>
        <?php
            if (!empty($data)) {
                echo "<div class='comment-container'>";
                foreach ($data as $comment) {
                    echo "<div class='comment'>";
                    echo    "<strong>Comment from @" . htmlspecialchars($comment['name']) . ":</strong>";
                    echo    "<p>" . htmlspecialchars($comment['comment']) . "</p>";
                    echo "</div>";
                }
                echo "</div>";
            } else {
                echo "<p>No comments yet.</p>";
            }
        ?>   
    </div>
</div>

<script>
        $(document).ready(function () {

            $('.like-button').click(function () {
                var $button = $(this);
                var isLiked = $button.data('liked') === 'true';
                var action = isLiked ? 'removeLike' : 'addLike';
                var postID = <?php echo json_encode($postID); ?>;
                var userID = <?php echo json_encode($userID); ?>;

                console.log('Button clicked. isLiked:', isLiked);
                console.log('Action:', action);
                console.log('postID:', postID);
                console.log('userID:', userID);

                $.ajax({
                    url: "../controller/main.php",
                    data: {
                        action: 'likefunctionality',
                        post_id: postID,
                        user_id: userID,
                        like_action: action 
                    },
                    type: 'POST',
                    dataType: 'json',
                    success: function (response) {
                        console.log('Response from server:', response);
                        if (response.success) {
                            $button.toggleClass('liked');
                            var newIsLiked = $button.hasClass('liked');
                            $button.data('liked', newIsLiked ? 'true' : 'false');
                            $('.like-count').text(response.like_count);
                        
                            console.log('Like status toggled. newIsLiked:', newIsLiked);
                            console.log('Updated like count:', response.like_count);
                        } else {
                            console.log('Error:', response.error);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX error:', error);
                    }
                });
            });

            $('#publish').click(function () {
                var username = $('#username').val();
                var comment = $('#comment').val();

                    $.ajax({
                        url: "../controller/main.php",
                        data: {
                            action: "addComment",
                            post_id: <?php echo $postID; ?>,
                            name: username,
                            comment: comment,
                        },
                        method: 'POST',
                        dataType: 'json',
                        success: function (response) {
                            console.log(response);
                            if (response.success) {
                                swal.fire({
                                    title: "Comment Published Successfully!",
                                    text: "Thank you for your comment",
                                    icon: "success",
                                    confirmButtonText: "OK"
                                }).then(function () {
                                    window.location.href = "../view/comments.php?posts=<?php echo $postID; ?>";
                                });
                            } else {
                                swal.fire({
                                    title: "Comment publish failed",
                                    icon: "error",
                                    confirmButtonText: "OK"
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(error);
                        }
                    });
                });
        });

    </script>

    

</main>