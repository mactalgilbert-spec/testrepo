<?php require dirname(__FILE__) . '/components/header.php'; ?>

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

    .bg-container {
        font-family: 'Montserrat';
        padding: 60px 60px;
        background: linear-gradient(135deg, #94b9ff, #000000);
        background-size: cover;
        color: white;
        padding: 2% 20%;
    }

    .bg-container img {
        width: 300px;
        height: auto;
    }

    .container-content{
        background-color: #051b40;
    }

    .form-label{
        font-family: 'MontserratBold';
        color: #1ac8db;
    }

    #updateBlogBtn,
    #cancelUpdate{
        font-family: 'MontserratBold';
        color: #fff;
        background-color: #035E87;
        border-radius: 20px;
    }

    .form-control{
        border: 0;
        color: white;
        background-color: #03132e;
    }

    .form-control::placeholder { 
        color: white;
    }

    .bold{
        font-family: 'MontserratBold';
        color: #1ac8db;
    }

    .updateFormBody label{
        font-family: 'MontserratBold';
    }
</style>

<main class="bg-container" id="updateBlog">
    <h1 class="bold mb-4 text-white">UPDATE BLOG</h1>
    <div class="container-content px-5 p-5 pb-4">
        <div class="row">
            <div class="col-xl-12">
                <form id="updateForm" class="updateFormBody">
                    <input type="hidden" id="post_id" name="post_id" value="<?php echo $_GET['postID']; ?>">
                    <input type="hidden" id="blogimage" name="blogimage" value="<?php echo $_GET['image']; ?>">
                    <div class="mb-3">
                        <label for="updatetitle">Title</label>
                        <textarea type="text" class="form-control" id="updatetitle" name="updatetitle"><?php echo $_GET['title']; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="updatecontent">Content</label>
                        <textarea type="text" class="form-control" id="updatecontent" name="updatecontent"><?php echo $_GET['content'];?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="updateauthor">Author</label>
                        <input type="text" class="form-control" id="updateauthor" name="updateauthor" value="<?php echo $_GET['author']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="updatedate">Date</label>
                        <input type="date" class="form-control" id="updatedate" name="updatedate" value="<?php echo $_GET['date']; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="updatecategory">Category</label>
                        <input class="form-control" id="updatecategory" name="updatecategory" value="<?php echo $_GET['category'];?>">
                    </div>
                    <div class="mb-3">
                        <label for="updateblogimage">Upload Picture</label>
                        <input type="file" name="picture" class="form-control" id="updateblogimage" value="<?php echo $_GET['image']; ?>" accept="image/*">
                    </div>
                    <button type="submit" class="custom-btn btn w-100" id="updateBlogBtn">Update Blog</button>
                </form>
                <button type="button" class="custom-btn btn w-100 mt-2" id="cancelUpdate" onclick="window.history.back();">Cancel</button>
            </div>
        </div>
    </div>
</main>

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

<script src="../includes/updateBlog.inc.js"></script>

