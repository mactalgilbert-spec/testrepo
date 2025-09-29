<?php if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang='en'>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tech Dive</title>

    <link rel="stylesheet" href="../dist/css/styles.css">
    <link rel="stylesheet" href="../dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/css/sweetalert2.min.css">
    <link rel="stylesheet" href="../dist/icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../dist/DataTables/datatables.min.css">

    <script src="../dist/js/sweetalert2.all.js"></script>
    <script src="../dist/js/sweetalert2.all.min.js"></script>
    <script src="../dist/js/bootstrap.bundle.min.js"></script>
    <script src="../dist/js/jquery-3.7.1.min.js"></script>
    <script src="../dist/js/scripts.js"></script>
    <script src="https://cdn.tiny.cloud/1/pf8pntaqzegox4p2wh3qhp070ebxvfb3lyxt38gbozyqzeu4/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>


    <script src="../dist/DataTables/datatables.min.js"></script>
    <script src="../dist/js/dataTables.responsive.min.js"></script>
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
        html,
        body {
            font-family: 'Montserrat';
            height: 100%;
            overflow-x: hidden;
        }

        .bodycontainer {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .svgSize {
            height: 3svh;
        }

        main {
            flex-grow: 1;
        }
        
        .bold{
            font-family: 'MontserratBold';
        }
    </style>

</head>

<?php
require dirname(__FILE__) . '/../../modals/signup.php';
require dirname(__FILE__) . '/../../modals/login.php';
require dirname(__FILE__) . '/../../modals/profile.php';
?>

<body>
    <div class="container-fluid bodycontainer px-0">
        <?php if (!isset($_SESSION["role"]) || $_SESSION["role"] == "user"): ?>
        <header>
            <nav class="navbar navbar-user navbar-expand-lg border-bottom px-5">
                <div class="container-fluid">
                    <a class="navbar-brand primary-c" style="width:24px; height:auto;" href="blogs.php">
                        <img src="images/logo.png" class="header-logo-img me-2" alt="">
                        <span class="bold">Tech Dive</span>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation"><span
                            class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mt-2 mt-lg-0 mx-0 ">
                            <li class="nav-item mx-1"><a class="nav-link" href="blogs.php">Home</a></li>                            
                            <li class="nav-item ps-lg-2">
                                <?php if (isset($_SESSION["role"])): ?>
                                    <a class="nav-link text-center" data-bs-toggle="modal" data-bs-target="#profileModal">
                                        <i class="bi bi-person-circle"></i>
                                    </a>
                                <?php else: ?>
                                    <a class="nav-link text-center btn" data-bs-toggle="modal"
                                        data-bs-target="#ModalForm">Log in</a>
                                <?php endif; ?>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
        <?php endif; ?>