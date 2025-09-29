<style>
  #profileModal .modal-content{
    background: linear-gradient(315deg, #94b9ff, #000000);
    color: white;
  }

  #profileModal .list-group{
      border-radius: 20px;
  }

  #profileModal .list-group-item{
      background-color: #051b40;
      border-color: #fff;
      color: white;
  }

  #profileModal .stretched-link{
      color: #FFFFFF;
  }
</style>

<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
?>
<div class="modal fade" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title" id="profileModalLabel"></h5>
      </div>
      <div class="modal-body">
        <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "user"): ?>
          <h5 class="text-center my-4"><?= $_SESSION['name'] ?></h5>
          <p>Username: <?= $_SESSION['username'] ?></p>
          <p>Email: <?= $_SESSION['email'] ?></p>
        <?php elseif (isset($_SESSION["role"]) && $_SESSION["role"] == "admin"): ?>
          <img src="#" alt="" class="rounded-circle mx-auto d-block mb-2" width="120">
          <h5 class="text-center text-white my-4"><?= "Admin" ?></h5>
        <?php endif; ?>
      </div>
      <div class="modal-body">
        <ul class="list-group" id="profileList">
          <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "user"): ?>
            <li class="list-group-item text-center">
              <a href="../view/updateProfile.php" class="stretched-link text-decoration-none" id="openProfileModalBtn">Update Profile</a>
            </li>
          <?php elseif (isset($_SESSION["role"]) && $_SESSION["role"] == "admin"): ?>
            <li class="list-group-item text-center">
              <a href="adminBlogs.php" class="stretched-link text-decoration-none">Dashboard</a>
            </li>
          <?php endif; ?>
          <li class="list-group-item text-center">
            <a href="../controller/class/logout.php" class="stretched-link text-decoration-none">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>