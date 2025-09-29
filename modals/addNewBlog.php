<style>
    @font-face {
        font-family: 'Montserrat';
        src: url('../dist/fonts/Montserrat/Montserrat-Regular.otf') format('opentype');
        font-weight: normal;
        font-style: normal;
    }

    @font-face {
        font-family: 'MontserratBold';
        src: url('../dist/fonts/Montserrat/Montserrat-Bold.otf');
        font-weight: 700;
        font-style: normal;
    }

    #ModalAddNewBlog .modal-content {
        font-family: 'Montserrat';
        background-color: #051b40;
        background-size: cover;
        background-position: center;
        color: white;
    }

    #ModalAddNewBlog .custom-btn {
        border-radius: 10px;
        background-color: #035E87;
        border-color: #035E87;
        color: #fff;
    }
  
    #ModalAddNewBlog .custom-btn:hover {
        background-color: #02456a; 
        border-color: #02456a;
      }

    #ModalAddNewBlog .form-control{
        background-color: rgba(255, 255, 255, 0.25);
        border-radius: 10px ;
        color: #FFFFFF;
    }

    #ModalAddNewBlog .form-control::placeholder{
        color: #f0f0f0;
    }

    #ModalAddNewBlog .input-group-text{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        color: white;
    }

    #ModalAddNewBlog .btn-close:hover {
        color: #fff;
        background-color: #dc3545; /* Red color */
        border-color: #dc3545; /* Red color */
    }

    #ModalAddNewBlog .btn-close {
        background-color: red; /* Darker shade of red */
        border-color: red; /* Darker shade of red */
    }

    #ModalAddNewBlog .form-select{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
    }

    #ModalAddNewBlog .modal-body label, .modal-footer{
        font-family: 'MontserratBold';
    }
</style>

<div class="modal fade" id="ModalAddNewBlog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Add New Concert Form -->
            <form action="" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title bold">Add New Concert</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Name field -->
                    <div class="mb-3">
                        <label for="addtitle">Title:</label>
                        <textarea type="text" class="form-control" id="addtitle" name="addtitle" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="addcontent">Content:</label>
                        <textarea type="text" class="form-control" id="addcontent" name="addcontent" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="addauthor">Author:</label>
                        <input type="text" class="form-control" id="addauthor" name="addauthor" required>
                    </div>
                      <!-- Date field -->
                    <div class="mb-3">
                        <label for="adddate">Date:</label>
                        <input type="date" class="form-control" id="adddate" name="adddate" required>
                    <div class="mb-3">
                        <label for="addConcertName">Category:</label>
                        <input type="text" class="form-control" id="addcategory" name="addcategory" required>
                    </div>
                    <!-- Picture Upload field -->
                    <div class="mb-3">
                        <label for="addblogimage">Upload Picture:</label>
                        <input type="file" name="picture" class="form-control" id="addblogimage" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer pt-4">
                    <button type="submit" class="btn custom-btn mx-auto w-100" id="addNewBlogBtn" name="addNewBlogBtn">Add Blog</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
  tinymce.init({
    selector: 'textarea',
    plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount checklist mediaembed casechange export formatpainter pageembed linkchecker a11ychecker tinymcespellchecker permanentpen powerpaste advtable advcode editimage advtemplate ai mentions tinycomments tableofcontents footnotes mergetags autocorrect typography inlinecss markdown',
    toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
    tinycomments_mode: 'embedded',
    tinycomments_author: 'Author name',
    mergetags_list: [
      { value: 'First.Name', title: 'First Name' },
      { value: 'Email', title: 'Email' },
    ],
    ai_request: (request, respondWith) => respondWith.string(() => Promise.reject("See docs to implement AI Assistant")),
  });
</script>

<script src="../includes/addNewBlog.inc.js"></script>