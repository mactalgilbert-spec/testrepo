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
                        <h4 class="bold">Blogs Dashboard</h4>
                        <small>List of all Blogs.</small>
                    </div>
                    <div class="col-md-2 d-flex">
                        <a type="button" class="btn m-2 p-2 w-50 text-white" style="background-color: #051b40;" name="addBtn" id="addBtn"
                            data-bs-toggle="modal" data-bs-target="#ModalAddNewBlog">Add</a>
                    </div>
                </div>
                <div class="row m-3 border rounded-4 shadow p-2 ">
                    <div class="table-responsive">
                        <table class="table" id="myTable" class="display" cellspacing="0" width="100%">
                            <thead>
                                <tr class="table-responsive">
                                    <th></th>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Content</th>
                                    <th>Author</th>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th>Image</th>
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
        <?php require dirname(__FILE__) . '/../modals/addNewBlog.php';
        //require dirname(__FILE__) . '/../modals/updateBlog.php';
        ?>
        <script>
            var modal = document.getElementById("updateModalBlog");

            $(document).ready(function () {

                var selectedFileName;
            
                $('#myTable').on('click', '.updateBtn', function () {
                    alert('update button clicked');
                    console.log('modalclicked');
                    var rowData = empDataTable.row($(this).closest('tr')).data();
                    console.log(rowData);
                    var params = $.param({
                        postID: rowData.postID,
                        title: rowData.title,
                        content: rowData.content,
                        author: rowData.author,
                        date: rowData.date,
                        category: rowData.category,
                        image: rowData.image
                    });
                
                    // Show the modal
                    window.location.href = 'updateBlog.php?' +params;

                });
            
                // Update User Modal
                const empDataTable = new DataTable('#myTable', {
                    serverMethod: 'post',
                    ajax: {
                        type: 'POST',
                        data: { action: 'BlogsTableData' },
                        url: '../controller/main.php'
                    },
                    columns: [
                        { data: 'num' },
                        { data: 'postID' }, 
                        { data: 'title' }, 
                        { data: 'content' }, 
                        { data: 'author' }, 
                        { data: 'date' },
                        { data: 'category' },
                        { data: 'image' },
                        {
                            data: null,
                            defaultContent: '<div class="row row-cols-2"><div class="col"><button type="button" class="btn btn-primary mx-2 updateBtn" name="updateBtn" data-bs-toggle="tooltip" data-bs-placement="top" title="Update"><i class="bi bi-pencil-fill"></i></button></div><div class="col"><button type="button" class="btn btn-danger me-5 deleteBtn" name="deleteBtn" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"><i class="bi bi-trash-fill"></i></button></div></div>'
                        }
                    ],
                    columnDefs: [
                        {
                            searchable: false,
                            orderable: false,
                            targets: [0, 7]
                        }
                    ],
                    order: [[1, 'asc']]
                });
            
                $('#myTable').on('click', '.deleteBtn', function (e) {
                    let data = empDataTable.row($(this).closest('tr')).data();
                    let id = data['postID']; // Change to postID
                    let pictureName = data['image']; // Change to image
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
                                    action: 'adminDeleteBlog',
                                    id: id,
                                    pictureName: pictureName
                                },
                                dataType: 'json',
                                success: function (response) {
                                    console.log(response);
                                    empDataTable.ajax.reload();
                                    Swal.fire({
                                        title: "Deleted!",
                                        text: "Concert has been deleted.",
                                        icon: "success"
                                    });
                                },
                                error: function (xhr, status, error) {
                                    console.error(xhr.responseText);
                                    Swal.fire({
                                        title: "Error!",
                                        text: "An error occurred while deleting the concert.",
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