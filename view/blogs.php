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

    #blogmain {
        font-family: 'Montserrat';
        background-color: #A4E1FF;
        margin: 0;
        padding: 0;
    }

    .img-container {
        padding: 60px 60px;
        background: #A4E1FF;
        color: white;
    }

    .card-container {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        padding: 20px;
    }

    .card {
        background-color: #BFECFF;
        border: 1px solid #fff;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
        margin-bottom: 20px;
        width: calc(33.333% - 20px); /* Adjust to have 3 cards per row */
        box-sizing: border-box;
    }

    .card img {
        width: 100%;
        height: auto;
        border-bottom: 1px solid #fff;
    }

    .card-title {
        font-family: 'MontserratBold';
        font-size: 20px;
        color: #000;
        margin-bottom: 10px;
        padding: 10px;
    }

    .card-text{
        color: #000EEE;
    }

    .card-body {
        padding: 15px;
    }

    .info-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 10px;
    }

    .info-item {
        flex: 1;
        margin-right: 10px;
        margin-bottom: 10px;
        text-align: center;
        color: black;
        border: 2px solid #000D52;
        padding: 5px 0px;
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .card {
            width: calc(50% - 20px); 
        }
    }

    @media (max-width: 480px) {
        .card {
            width: 100%;
        }
    }

</style>

<?php require dirname(__FILE__) . '/components/header.php';
  require_once '../controller/class/classes.php';
  
  $card = new PopulateCard();
  $data = $card->getBlogData();  
?>

<main class="img-container container-fluid" id="blogmain">
    <div class="card-container">
        <?php 
            foreach ($data as $posts) { 
                $postID = $posts['post_id'];
                $title = $posts['title'];
                $content = $posts['content'];
                $author = $posts['author'];
                $date = date("F j, Y", strtotime($posts['date']));
                $category = $posts['category'];
                $image = $posts['image'];
                
                echo "<div class='card'>";
                echo    "<img class='card-img-top package-card-img' src='../view/img/blogs/" . $image . "' alt='" . $title . "'>";
                echo    "<div class='card-body'>";
                echo        "<h5 class='card-title'>$title</h5>";
                echo        "<a href='viewBlog.php?posts=$postID'><p class='card-text bold'>View Article</p></a>";
                echo        "<div class='info-container'>";
                echo            "<div class='info-item'>$date</div>";
                echo            "<div class='info-item'>$category</div>";
                echo            "<div class='info-item'>$author</div>";
                echo        "</div>";
                echo    "</div>";
                echo "</div>";
            } 
        ?>
    </div>
</main>

<?php require dirname(__FILE__) . '/components/footer.php' ?>
