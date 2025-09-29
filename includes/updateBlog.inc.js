$(document).ready(function () {
    $("#cancelUpdate").click(function () {
        window.location.href = '../view/adminBlogs.php';
    });

  $("#updateBlogBtn").click(function (event) {
      event.preventDefault();
      resetValidationStyles();

      var id = $("#post_id").val();
      var blogimage = $("#blogimage").val();
      var title = tinymce.get('updatetitle').getContent();
      var content = tinymce.get('updatecontent').getContent();
      var author = $("#updateauthor").val().trim();
      var date = $("#updatedate").val();
      var category = $("#updatecategory").val().trim();
      var picture = $("#updateblogimage").get(0).files[0];
      var selectedFileName = "";

      // Validation flags
      var isValid = true;

      // Check title
      if (title === "") {
          $("#updatetitle").addClass("is-invalid");
          $("#updatetitle").siblings("label").css("color", "red");
          isValid = false;
      }

      // Check content
      if (content === "") {
          $("#updatecontent").addClass("is-invalid");
          $("#updatecontent").siblings("label").css("color", "red");
          isValid = false;
      }

      // Check author
      if (author === "") {
          $("#updateauthor").addClass("is-invalid");
          $("#updateauthor").siblings("label").css("color", "red");
          isValid = false;
      }

      // Check date
      if (date === "") {
          $("#updatedate").addClass("is-invalid");
          $("#updatedate").siblings("label").css("color", "red");
          isValid = false;
      }

      // Check category
      if (category === "") {
          $("#updatecategory").addClass("is-invalid");
          $("#updatecategory").siblings("label").css("color", "red");
          isValid = false;
      }

      // Check picture type
      if (picture) {
          if (!picture.type.startsWith("image/")) {
              $("#updateblogimage").addClass("is-invalid");
              $("#updateblogimage").siblings("label").css("color", "red");
              isValid = false;
          }
      }

      // If all validations pass, process the form data
      if (isValid) {
          var formData = new FormData();
          formData.append("action", "adminupdateBlogs");
          formData.append("post_id", id);
          formData.append("title", title);
          formData.append("content", content);
          formData.append("author", author);
          formData.append("date", date);
          formData.append("category", category);
          formData.append("picture", selectedFileName);
          formData.append("blogimage", blogimage);

          if (picture) {
              var fileField = document.querySelector("#updateblogimage");
              formData.append("pictureFile", fileField.files[0]);
          }

          console.log("Form data:", formData);

          $.ajax({
              url: "../controller/main.php",
              method: "POST",
              data: formData,
              processData: false,
              contentType: false,
              success: function (response) {
                console.log("Server response:", response);
                  resetValidationStyles();
                  Swal.fire({
                      title: "Updated!",
                      text: "Blog has been updated.",
                      icon: "success"
                  }).then((result) => {
                      if (result.isConfirmed) {
                          window.location.href = '../view/adminBlogs.php';
                      }
                  });
              },
              error: function (xhr, status, error) {
                  console.error("AJAX update blog error:", status, error);
                  alert("An error occurred. Please try again.");
              }
          });
      } else {
          console.log("Form is invalid. Please correct the highlighted fields.");
      }
  });

  $("#updateblogimage").change(function () {
      selectedFileName = $(this).val().split("\\").pop();
      console.log("Selected file name:", selectedFileName);
  });

  function resetValidationStyles() {
      $(".form-control").removeClass("is-invalid");
      $("label").css("color", "");
  }
});
