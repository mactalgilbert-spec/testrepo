<style>
    #updateModalBlog .modal-content {
        visibility: visible !important;
        background-size: cover;
        background-position: center;
        color: white;
    }

    #updateModalBlog .custom-btn {
        border-radius: 10px;
        background-color: #035E87;
        border-color: #035E87;
        color: #fff;
    }
  
    #updateModalBlog .custom-btn:hover {
        background-color: #02456a; 
        border-color: #02456a;
      }

    #updateModalBlog .form-control{
        background-color: rgba(255, 255, 255, 0.25);
        border-radius: 10px ;
        color: #FFFFFF;
    }

    #updateModalBlog .form-control::placeholder{
        color: #f0f0f0;
    }

    #updateModalBlog .input-group-text{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        color: white;
    }

    #updateModalBlog .btn-close:hover {
        color: #fff;
        background-color: #dc3545; /* Red color */
        border-color: #dc3545; /* Red color */
    }

    #updateModalBlog .btn-close {
        background-color: red; /* Darker shade of red */
        border-color: red; /* Darker shade of red */
    }

    #updateModalBlog .form-select{
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
    }
</style>

<div class="modal fade" id="updateModalBlog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="updateForm" action="" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Update Blog Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="post_id" name="post_id">
                    <input type="hidden" id="blogimage" name="blogimage">
                    <div class="mb-3">
                        <label for="updatetitle">Title</label>
                        <input type="text" class="form-control" id="updatetitle" name="updatetitle">
                    </div>
                    <div class="mb-3">
                        <label for="updatecontent">Content</label>
                        <input type="text" class="form-control" id="updatecontent" name="updatecontent">
                    </div>
                    <div class="mb-3">
                        <label for="updateauthor">Date</label>
                        <input type="text" class="form-control" id="updateauthor" name="updateauthor">
                    </div>
                    <div class="mb-3">
                        <label for="updatedate">Date</label>
                        <input type="date" class="form-control" id="updatedate" name="updatedate">
                    </div>
                    <div class="mb-3">
                        <label for="updatecategory">Category</label>
                        <textarea class="form-control" id="updatecategory" name="updatecategory"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="updateblogimage">Upload Picture<span class="text-danger">*</span></label>
                        <input type="file" name="picture" class="form-control" id="updateblogimage" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="custom-btn btn" id="updateBlogBtn">Update Blog</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../includes/updateBlog.inc.js"></script>
