<?php
require dirname(__FILE__) . '/components/header.php';

?>

<link rel="stylesheet" type="text/css" href="../dist/css/admin.css">

<main class="img-container container-fluid px-0">
    <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin"): ?>
        <div class="d-flex" id="wrapper">
            <?php require dirname(__FILE__) . '/components/adminheader.php'; ?>
            <div class="title container-fluid min-vh-100 justify-content-center">
                <div class="row d-flex flex-column flex-sm-row p-3 mt-3" style="--bs-bg-opacity: .2;">
                    <div class="col-md-10">
                        <h4 class="bold">Comments Dashboard</h4>
                        <small>List of all Comments.</small>
                    </div>
                    <div class="col-md-2 d-flex">
                    </div>
                </div>
                <div class="row m-3 border rounded-4 shadow p-2 ">
                    <div class="table-responsive">
                        <table class="table" id="myTable" class="display" cellspacing="0" width="100%">
                            <thead>
                                <tr class="table-responsive">
                                    <th></th>
                                    <th>ID</th>
                                    <th>Post ID</th>
                                    <th>User ID</th>
                                    <th>Name</th>
                                    <th>Content</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <?php //require dirname(__FILE__) . '/../modals/addNewBlog.php';
        //require dirname(__FILE__) . '/../modals/updateBlog.php';
        ?>
        <script>
            $(document).ready(function () {

                const empDataTable = new DataTable('#myTable', {
                    serverMethod: 'post',
                    ajax: {
                        type: 'POST',
                        data: { action: 'CommentsTableData' },
                        url: '../controller/main.php'
                    },
                    columns: [
                        { data: 'num' },
                        { data: 'commentID' }, 
                        { data: 'postID' }, 
                        { data: 'userID' }, 
                        { data: 'name' }, 
                        { data: 'comment' },
                        {
                            data: null,
                            defaultContent: '<div class="row row-cols-2"><div class="col"></div><div class="col"><button type="button" class="btn btn-danger me-5 deleteBtn" name="deleteBtn" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"><i class="bi bi-trash-fill"></i></button></div></div>'
                        }
                    ],
                    columnDefs: [
                        {
                            searchable: false,
                            orderable: false,
                            targets: [0, 6]
                        }
                    ],
                    order: [[1, 'asc']]
                });

                empDataTable.on('xhr', function (e, settings, json) {
        console.log(json); // Log the fetched data to the console
    });
            
                $('#myTable').on('click', '.deleteBtn', function (e) {
                    let data = empDataTable.row($(this).closest('tr')).data();
                    let id = data['commentID']; // Change to postID
                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: '../controller/main.php',
                                type: 'POST',
                                data: {
                                    action: 'adminDeleteComment',
                                    id: id
                                },
                                dataType: 'json',
                                success: function (response) {
                                    console.log(response);
                                    empDataTable.ajax.reload();
                                    Swal.fire({
                                        title: "Deleted!",
                                        text: "Comment has been deleted.",
                                        icon: "success"
                                    });
                                },
                                error: function (xhr, status, error) {
                                    console.error(xhr.responseText);
                                    Swal.fire({
                                        title: "Error!",
                                        text: "An error occurred while deleting the comment.",
                                        icon: "error"
                                    });
                                }
                            });
                        }
                    });
                });
            });
        </script>
    <?php endif; ?>
</main>
<?php require dirname(__FILE__) . '/components/footer.php' ?>