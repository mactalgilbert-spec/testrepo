$(document).ready(function() {
    // Toggle password visibility
    $('#togglePassword').click(function() {
        var passwordInput = $('#SignupPassword');
        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
            $(this).removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            passwordInput.attr('type', 'password');
            $(this).removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });

    // Toggle confirm password visibility
    $('#toggleConfirmPassword').click(function() {
        var confirmPasswordInput = $('#ConfirmPassword');
        if (confirmPasswordInput.attr('type') === 'password') {
            confirmPasswordInput.attr('type', 'text');
            $(this).removeClass('bi-eye').addClass('bi-eye-slash');
        } else {
            confirmPasswordInput.attr('type', 'password');
            $(this).removeClass('bi-eye-slash').addClass('bi-eye');
        }
    });

    // Add click event listener to the signup button
    $('#signupBtn').click(async function(event) {
        event.preventDefault();

        
        // Reset any previous validation styles
        resetValidationStyles();

        // Get form values
        var name = $('#SignupName').val().trim();
        var username = $('#SignupUsername').val().trim();
        var email = $('#SignupEmail').val().trim();
        var password = $('#SignupPassword').val().trim();
        var confirmPassword = $('#ConfirmPassword').val().trim();
        var agreeToTerms = $('#signupRemember').is(':checked');

        // Validation flags
        var isValid = true;
        console.log(uniqueEmail(email));
        // Check name
        if (name === '') {
            $('#SignupName').addClass('is-invalid');
            $('#SignupName').siblings('label').css('color', 'red');
            isValid = false;
        }

        // Check username
        if (username === '') {
            $('#SignupUsername').addClass('is-invalid');
            $('#SignupUsername').siblings('label').css('color', 'red');
            isValid = false;
        } else {
            try {
                const isUsernameUnique = await uniqueUsername(username);
                if (!isUsernameUnique) {
                    $('#SignupUsername').addClass('is-invalid');
                    $('#SignupUsername').siblings('label').css('color', 'red');
                    $('#username-note').show();
                    isValid = false;
                } else {
                    $('#SignupUsername').removeClass('is-invalid');
                    $('#SignupUsername').siblings('label').css('color', 'white');
                    $('#username-note').hide();
                }
            } catch (error) {
                console.error('Error checking username uniqueness:', error);
                alert('An error occurred. Please try again.');
                isValid = false;
            }
        }


        if (email === '') {
            $('#SignupEmail').addClass('is-invalid');
            $('#SignupEmail').siblings('label').css('color', 'red');
            $('#email-note').hide(); // Hide the note when the input is empty
            isValid = false;
        } else {
            try {
                const isEmailUnique = await uniqueEmail(email);
                if (!isEmailUnique) {
                    $('#SignupEmail').addClass('is-invalid');
                    $('#SignupEmail').siblings('label').css('color', 'red');
                    $('#email-note').show(); // Show the note when the email is not unique
                    isValid = false;
                } else {
                    $('#SignupEmail').removeClass('is-invalid');
                    $('#SignupEmail').siblings('label').css('color', 'white');
                    $('#email-note').hide();
                }
            } catch (error) {
                console.error('Error checking email uniqueness:', error);
                alert('An error occurred. Please try again.');
                isValid = false;
            }

        }

        // Check password
        if (password === '') {
            $('#SignupPassword').addClass('is-invalid');
            $('#SignupPassword').siblings('label').css('color', 'red');
            isValid = false;
        } else if (password.length < 6) {
            $('#SignupPassword').addClass('is-invalid');
            $('#SignupPassword').siblings('label').css('color', 'red');
            isValid = false;
        }

        // Check confirm password
        if (confirmPassword === '') {
            $('#ConfirmPassword').addClass('is-invalid');
            $('#ConfirmPassword').siblings('label').css('color', 'red');
            isValid = false;
        } else if (password !== confirmPassword) {
            $('#ConfirmPassword').addClass('is-invalid');
            $('#ConfirmPassword').siblings('label').css('color', 'red');
            isValid = false;
        }

        // Check terms and conditions
        if (!agreeToTerms) {
            $('#signupRemember').siblings('label').css('color', 'red');
            isValid = false;
        }
        if (isValid) {
            $.ajax({
                url: '../controller/main.php', // Update this with the URL to your PHP script
                method: 'POST',
                data: {
                    action: "signupUser",
                    name: name,
                    username: username,
                    email: email,
                    password: password
                },
                success: function(response) {
                    // Handle the response from the PHP script
                    alert('Form submitted successfully!');
                    console.log('Server response:', response);
                    // Optionally reset the form
                    $('#ModalSignup form')[0].reset();
                    resetValidationStyles();
                    
                },
                error: function(xhr, status, error) {
                    // Handle errors from the AJAX request
                    console.error('AJAX signup error:', status, error);
                    alert('An error occurred. Please try again.');
                }
            }); 
        }
    });

    // Function to validate email
    function validateEmail(email) {
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailPattern.test(email);
    }

    // Function to reset validation styles
    function resetValidationStyles() {
        $('.form-control').removeClass('is-invalid');
        $('label').css('color', '');
    }

    function uniqueEmail(email) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: '../controller/main.php',
                type: 'POST',
                data: {
                    action: 'checkEmail',
                    email: email
                },
                success: function(response) {
                    console.log(response + ' is the response');
                    // Parse the response and resolve the Promise accordingly
                    if (response === 'true') {
                        resolve(true);
                    } else {
                        resolve(false);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX uniqueEmail error:', status, error);
                    // Reject the Promise with the error information
                    reject(new Error('An error occurred. Please try again.'));
                }
            });
        });
    }

    function uniqueUsername(username) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: '../controller/main.php',
                type: 'POST',
                data: {
                    action: 'checkUsername',
                    username: username
                },
                success: function(response) {
                    console.log(response + ' is the response');
                    // Parse the response and resolve the Promise accordingly
                    if (response === 'true') {
                        resolve(true);
                    } else {
                        resolve(false);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX uniqueUsername error:', status, error);
                    // Reject the Promise with the error information
                    reject(new Error('An error occurred. Please try again.'));
                }
            });
        });
    }
    
});
