<?php require dirname(__FILE__) . '/components/header.php'; ?>

<style>
    @font-face {
        font-family: 'Montserrat';
        src: url('../dist/fonts/Montserrat/Montserrat-Regular.otf') format('opentype'); /* Adjust the path and file format accordingly */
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
        padding: 10% 20%;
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

    #updateBtn{
        font-family: 'MontserratBold';
        color: #1ac8db;
        background-color: #03132e;
        border-radius: 20px;
    }

    .form-control{
        border: 0;
        color: white;
        background-color: #03132e;
    }

    .form-control::placeholder { /* WebKit/Blink browsers */
        color: white;
    }

    .bold{
        font-family: 'MontserratBold';
        color: #1ac8db;
    }
</style>

<main class="bg-container">
    <?php echo $_SESSION['userID']; ?>
    <h1 class="bold mb-4">Update Profile</h1>
    <div class="container-content px-5 p-5 pb-4">
        <div class="row">
            <div class="col-xl-12">
                <form id="updateProfileForm">
                        <input type="hidden" name="action" value="updateProfile">
                        <div class="mb-3">
                            <label for="updateName" class="form-label">Name:</label>
                            <input type="text" class="form-control" id="updatecustomerName" name="updateName" value="<?php echo $_SESSION['name']; ?> "placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3">
                            <label for="updateEmail" class="form-label">Email:</label>
                            <input type="email" class="form-control" id="updateEmail" value="<?php echo $_SESSION['email']; ?>"name="updateEmail" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label for="updateUsername" class="form-label">Username:</label>
                            <input type="text" class="form-control" id="updateUsername" value="<?php echo $_SESSION['username']; ?>" name="updateUsername" placeholder="Enter your username" required>
                        </div>
                        <div class="mb-3">
                            <label for="updatePassword" class="form-label">Password:</label>
                            <input type="password" class="form-control" id="updatePassword" name="updatePassword" placeholder="Enter your password" required>
                        </div>
                        <button type="button" class="btn mt-3 bold p-3 px-4" id="updateBtn">Update Profile</button>
                </form>
            </div>
        </div>
    </div>                    
</main>
<script src="../includes/updateProfile.inc.js"></script>

<?php require dirname(__FILE__) . '/components/footer.php'; ?>
