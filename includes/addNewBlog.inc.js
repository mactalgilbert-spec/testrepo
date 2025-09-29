$(document).ready(function () {
    var selectedFileName;
    $("#addblogimage").change(function () {
      // Get the file name
      selectedFileName = $(this).val().split("\\").pop();
      console.log("Selected file name:", selectedFileName);
    });
  
    function resetValidationStyles() {
      $(".form-control").removeClass("is-invalid");
      $("label").css("color", "");
    }
  
    // Add click event listener to the "Add Talent" button
    $("#addNewBlogBtn").click(function (event) {
      event.preventDefault();
  
      // Reset any previous validation styles
      resetValidationStyles();
  
      // Get form values
  
      var title = tinymce.get('addtitle').getContent();
      var content = tinymce.get('addcontent').getContent();
      var author = $("#addauthor").val().trim();
      var date = $("#adddate").val().trim();
      var category = $("#addcategory").val().trim();
      var picture = $("#addblogimage").get(0).files[0];
  
      // Validation flags
      var isValid = true;
  
      // Check name
      if (title === "") {
        console.log(title);
        $("#addtitle").addClass("is-invalid");
        $("#addtitle").siblings("label").css("color", "red");
        isValid = false;
      }
  
      // Check date
      if (date === "") {
        $("#adddate").addClass("is-invalid");
        $("#adddate").siblings("label").css("color", "red");
        isValid = false;
      }
  
      // Check description
      if (author === "") {
        $("#addauthor").addClass("is-invalid");
        $("#addauthor").siblings("label").css("color", "red");
        isValid = false;
      }

      // Check description
      if (category === "") {
        $("#addcategory").addClass("is-invalid");
        $("#addcategory").siblings("label").css("color", "red");
        isValid = false;
      }
  
      // Check picture
      if (!picture) {
        $("#addblogimage").addClass("is-invalid");
        $("#addblogimage").siblings("label").css("color", "red");
        isValid = false;
      } else {
        // Validate file type
        if (!picture.type.startsWith("image/")) {
          $("#addblogimage").addClass("is-invalid");
          $("#addblogimage").siblings("label").css("color", "red");
          isValid = false;
        }
      }
  
      console.log(isValid);
      // If all validations pass, process the form data
      // If all validations pass, process the form data
      if (isValid) {
        var formData = new FormData();
        formData.append("action", "adminInsertBlogs");
        formData.append("title", title);
        formData.append("content", content);
        formData.append("author", author);
        formData.append("date", date);
        formData.append("category", category)
        formData.append("pictureName", selectedFileName);
  
        var fileField = document.querySelector("#addblogimage");
        formData.append("pictureFile", fileField.files[0]);
  
        $.ajax({
          url: "../controller/main.php", // Update this with the URL to your PHP script
          method: "POST",
          data: formData,
          processData: false,
          contentType: false,
          success: function (response) {
            console.log("Server response:", response);
            $("#ModalAddNewBlog form")[0].reset();
            resetValidationStyles();
            $("ModalAddNewBlog").hide();
            location.reload();
          },
          error: function (xhr, status, error) {
            console.error("AJAX concert add error:", status, error);
            alert("An error occurred. Please try again.");
          },
        });
        console.log(
          "Form is valid. You can proceed with form submission or further processing."
        );
      } else {
        console.log("Form is invalid. Please correct the highlighted fields.");
      }
    });
  });