
<!--<link rel="stylesheet" type="text/css" href="../dist/css/signupmodal.css">!-->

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

  #ModalSignup .modal-content{
    background: linear-gradient(135deg, #94b9ff, #000000);
    font-family: 'Montserrat';
  }
  
  #ModalSignup .modal-header {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-bottom: 0;
  }

  #ModalSignup .modal-header p {
    color: #fff ;
    text-align: center;
    margin-top: 0.5rem;
  }

  #ModalSignup .modal-title {
    font-family: 'MontserratBold';
    font-size: 30px;
    color: #fff; 
    text-align: center;
    width: 100%;
  }

  #ModalSignup .input-group {
    width: 75%;
    margin: 0 auto;
  }

  #ModalSignup .form-control{
      background-color: #faf8e3; 
      border-radius: 10px ;
      width: 75%;
      color: black;
      margin: 0 auto;
  }

  #ModalSignup .input-group-text{
      background-color: #faf8e3;
      color: black;
      border-radius: 0 10px 10px 0;
  }

  #ModalSignup .input-group > .form-control:first-child {
    border-radius: 10px 0 0 10px;
  }

  #ModalSignup .input-group > .form-control:last-child {
    border-radius: 0 10px 10px 0;
  }

  #ModalSignup .custom-btn {
      border-radius: 10px;
      background-color: #035E87;
      border: 0;
      color: #fff;
      margin-top: -5px;
    }

  #ModalSignup .custom-btn:hover {
      background-color: #003D59; 
    }
</style>

<div class="modal fade" id="ModalSignup" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Welcome!</h5>
                    <p>We're thrilled you're joining with us!</p>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control" id="SignupName" placeholder="Enter Name"
                            required>
                    </div>

                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" id="SignupUsername"
                            placeholder="Enter Username">
                            <div id="username-note" class="text-danger" style="display: none;">
                            Username Already Taken.
                        </div>
                    </div>

                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" id="SignupEmail"
                            placeholder="Enter Email">
                        <div id="email-note" class="text-danger" style="display: none;">
                            Email Address Already Taken.
                        </div>
                    </div>

                    <div class="mb-3 position-relative">
                        <div class="input-group">
                            <input type="password" name="password" class="form-control" id="SignupPassword"
                                placeholder="Enter Password">
                            <span class="input-group-text bi-eye" id="togglePassword"></span>
                        </div>
                    </div>

                    <div class="mb-0 position-relative">
                        <div class="input-group">
                            <input type="password" name="confirm_password" class="form-control" id="ConfirmPassword"
                                placeholder="Confirm Password">
                            <span class="input-group-text bi-eye" id="toggleConfirmPassword"></span>
                        </div>
                    </div>

                    <div class="mb-0 text-center">
                        <input class="form-check-input mt-2" type="checkbox" value="" id="signupRemember" required>
                        <label class="form-check-label text-white mt-1" for="signupRemember">I agree to the terms and conditions</label>
                    </div>
                </div>
                <div class="modal-footer border-0 mt-0">
                    <button type="button" class="btn custom-btn mx-auto w-75" id="signupBtn"
                        name="signupBtn">Signup</button>
                </div>
                <p class="text-center text-white">Already have an account? <a href="#" data-bs-toggle="modal"
                        data-bs-target="#ModalForm">Login</a></p>
            </form>
        </div>
    </div>
</div>

<script src="../includes/signup.inc.js"></script>
