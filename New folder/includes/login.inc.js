$(document).ready(function() {
    
    $('#togglePassword1').click(function() {
        var loginPasswordInput = $('#Password1');
        if(loginPasswordInput.attr('type') === 'password') {
            loginPasswordInput.attr('type', 'text');
            $(this).removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            loginPasswordInput.attr('type', 'password');
            $(this).removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });

    $('#loginBtn').click(function(event) {
        event.preventDefault(); 
        
        var login = $('#Username').val();
        var password = $('#Password1').val();
        
        console.log("hello im inside the loginBtn");
        $.ajax({
            url: '../controller/main.php', 
            type: 'POST',
            data: {
                action: "userLogin",
                login: login,
                password: password
            },
            success: function(response) {
                console.log(response);
                if(response == "admin") {
                    window.location.href = "adminblogs.php";
                }else{
                    window.location.href = "../index.php";
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
            }
        });
    });

    
});