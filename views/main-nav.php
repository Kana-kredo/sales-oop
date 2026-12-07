<nav class="navbar navbar-expand" style="margin-bottom: 20px">
    <div class="container">
        <!-- Brand -->
         <a href="dashboard.php" class="navbar-brand">
            <h1 class="h4 mb-0 "><i class="fa-solid fa-house"></i></h1>
         </a>

         <!-- center -->
          <span class="navbar-text mx-auto fw-bold">
            Welcome, <?= $_SESSION['username'] ?></a>
          </span>
         
          <!-- right -->
          <a href="../actions/logout.php" class="nav-link text-danger fs-3">
            <i class="fa-solid fa-user-xmark"></i>
        </a>
    </div>
</nav>