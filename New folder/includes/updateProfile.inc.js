$(document).ready(function () {

    $("#updateBtn").click(function (event) {
        event.preventDefault();

        var formData = $("#updateProfileForm").serialize();

        console.log(formData);
        $.ajax({
            type: "POST",
            url: "../controller/main.php",
            data: formData,
            success: function (response) {
                alert(response);
                if (response == "Profile updated successfully") {
                    window.location.href = "updateProfile.php";
                }
            },
            error: function (xhr, status, error) {
                // Handle error
                console.error(xhr.responseText);
                alert("Error updating profile. Please try again.");
            }
        });
    });
    

});
