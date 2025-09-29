<?php
session_start();
require dirname(__FILE__) . '/components/header.php'; 
require_once '../controller/class/classes.php';

$postID = $_GET['posts'];

$card = new PopulateCard();
$data = $card->getComment($postID);

?>

<style>

    @font-face {
        font-family: 'Montserrat';
        src: url('../fonts/Montserrat/Montserrat-Regular.otf') format('opentype');
        font-weight: normal;
        font-style: normal;
    }

    @font-face {
        font-family: 'MontserratBold';
        src: url('../fonts/Montserrat/Montserrat-Bold.otf');
        font-weight: 700;
        font-style: normal;
    }

    .bg-container {
        font-family: 'Montserrat';
        padding: 60px 60px;
        background: #A4E1FF;
        background-size: cover;
        color: white;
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

    .like-button {
        background-color: #fff;
        color: #000;
        border: 1px solid #0096FF;
        padding: 8px 16px;
        font-size: 16px;
        cursor: pointer;
        border-radius: 4px;
        transition: background-color 0.3s ease;
        margin-right: 1%;
    }

    .like-button.liked {
        background-color: #0096FF;
        color: #fff;
        border-color: #0096FF; 
    }

    .like-button:hover {
        background-color: #0096FF;
    }

    .button-container {
        display: flex;
        margin-top: 10px;
    }

    .leave-comment{
        background-color: transparent;
        color: ;
        border: 0;
        cursor: pointer;
        margin-right: 1%;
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
        echo            "<button class='like-button'>Like</button>";
        echo            "<button class='leave-comment'>Leave Comment</button>";
        
        echo        "</div>";
        echo    "</div>";
        echo "</div>";
    } else {
        echo "No comment data found.";
    }
    ?>

<script>
    $(document).ready(function () {
        $('.leave-comment').click(function() {
            $.ajax({
                url: '../controller/class/checkLogin.php',
                type: 'GET',
                success: function(response) {
                    if (response === 'loggedIn') {
                        window.location.href = 'comments.php?posts=<?php echo $postID; ?>';
                    } else {
                        $('#ModalForm').modal('show');
                    }
                },
                error: function() {
                    console.log('Error Check login');   
                }
            });
        });
        $('.like-button').click(function () {
            $.ajax({
                url: '../controller/class/checkLogin.php',
                type: 'GET',
                success: function(response) {
                    if (response === 'loggedIn') {
                        window.location.href = 'comments.php?posts=<?php echo $postID; ?>';
                    } else {
                        $('#ModalForm').modal('show');
                    }
                },
                error: function() {
                    console.log('Error Check login');   
                }
            });
        });
    });
</script>
</main>