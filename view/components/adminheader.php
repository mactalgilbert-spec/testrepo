<style>
    @font-face {
        font-family: 'Montserrat';
        src: url('../dist/fonts/Montserrat/Montserrat-Regular.otf') format('opentype');
        /* Adjust the path and file format accordingly */
        font-weight: normal;
        font-style: normal;
    }

    #sidebar-wrapper {
        background: linear-gradient(180deg, #94b9ff, #000000);
        font-family: 'Montserrat';
        border: 1px solid black;
    }

    .list-group-item {
        background-color: transparent;
    }

    .list-group-item:hover {
        background-color: #051b40;
    }

    #adminList {
        color: black;
    }

    #adminList:hover {
        color: white;
    }
</style>

<div class="border-1" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom bg-light"><img src="img/admin.svg" class="img-fluid svgSize"
            alt="My SVG Image">&nbsp;&nbsp;&nbsp; Administrator</div>
    <div class="list-group list-group-flush" id="adminList">
        <a class="list-group-item list-group-item-action p-3" data-bs-toggle="modal"
            data-bs-target="#profileModal">&nbsp;&nbsp;Profile</a>
        <a class="list-group-item list-group-item-action p-3" href="adminBlogs.php">&nbsp;&nbsp;Blog</a>
        <a class="list-group-item list-group-item-action p-3" href="adminComments.php">&nbsp;&nbsp;Comments</a>
    </div>
</div>
<div id="page-content-wrapper" class="px-0 container-fluid">
    <nav class="row navbar navbar-expand-lg navbar-light bg-light border-bottom">
        <div class="container-fluid">
            <button class="btn" id="sidebarToggle"><span class="navbar-toggler-icon"></span></button>
        </div>
    </nav>
    <?php /*adminheader*/ ?>