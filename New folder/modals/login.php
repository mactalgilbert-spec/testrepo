<!--<link rel="stylesheet" type="text/css" href="../dist/css/loginmodal.css">!-->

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

  #ModalForm .modal-content{
    background: linear-gradient(135deg, #94b9ff, #000000);
    font-family: 'Montserrat';
  }
  
  #ModalForm .modal-header {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-bottom: 0;
  }

  #ModalForm .modal-header p {
    color: #fff;
    text-align: center;
    margin-top: 0.5rem;
  }

  #ModalForm .modal-title {
    font-family: 'MontserratBold';
    font-size: 30px;
    color: #fff; 
    text-align: center;
    width: 100%;
  }

  #ModalForm .input-group {
    width: 75%;
    margin: 0 auto;
  }

  #ModalForm .form-control{
      background-color: #faf8e3; 
      border-radius: 10px ;
      width: 75%;
      color: black;
      margin: 0 auto;
  }

  #ModalForm .input-group-text{
      background-color: #faf8e3;
      color: black;
      border-radius: 0 10px 10px 0;
  }

  #ModalForm .input-group > .form-control:first-child {
    border-radius: 10px 0 0 10px;
  }

  #ModalForm .input-group > .form-control:last-child {
    border-radius: 0 10px 10px 0;
  }

  #ModalForm .custom-btn {
      border-radius: 10px;
      background-color: #035E87;
      border: 0;
      color: #fff;
      margin-top: -5px;
    }

  #ModalForm .custom-btn:hover {
      background-color: #003D59; 
    }

</style>

<div class="modal fade" id="ModalForm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="">
        <div class="modal-header border-0">
          <h5 class="modal-title mt-3">Hello!</h5>
          <p>We are happy to see you again!</p>
        </div>
        <div class="modal-body" >
          <div class="mb-3">
            <input type="text" name="username" class="form-control" id="Username" placeholder="Enter Username">
          </div>
          <div class="mb-0">
            <div class="input-group">
              <input type="password" name="Password" class="form-control" id="Password1" placeholder="Enter Password">
              <span class="input-group-text bi-eye" id="togglePassword1"></span>
            </div>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn custom-btn mx-auto w-75" id="loginBtn">Login</button>
        </div>
        <p class="text-center text-white">Don't have an account yet? <a href="#" data-bs-toggle="modal" data-bs-target="#ModalSignup">Signup</a></p>
      </form>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="../includes/login.inc.js"></script>
