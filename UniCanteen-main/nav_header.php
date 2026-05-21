<header id="mainNav" class="navbar navbar-expand-lg fixed-top modern-nav">
  <div class="container-fluid px-4">

    <!-- LOGO -->
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="img/UniCanteen.png"
           alt="UniCanteen LOGO"
           width="55"
           class="me-2"
           onerror="this.onerror=null; this.src='images/logo-fallback.png';">
      <span class="fw-bold brand-text">UniCanteen</span>
    </a>

    <!-- TOGGLER -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarCollapse">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- NAV LINKS -->
    <div class="collapse navbar-collapse" id="navbarCollapse">

      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link nav-modern" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-modern" href="shop_list.php">Shops</a>
        </li>
        <?php if(isset($_SESSION['cid'])){ ?>
        <li class="nav-item">
          <a class="nav-link nav-modern" href="cust_order_history.php">Orders</a>
        </li>
        <?php } ?>
      </ul>

      <!-- RIGHT SIDE -->
      <div class="d-flex align-items-center gap-3 auth-buttons">

        <?php if(!isset($_SESSION['cid'])){ ?>

          <a href="cust_login.php" class="btn btn-modern-outline">Login</a>
          <a href="cust_regist.php"  class="btn btn-modern">Sign Up</a>

        <?php } else { ?>

          <!-- CART -->
          <?php
          $incart_query="SELECT SUM(ct_amount) AS incart_amt FROM cart WHERE c_id={$_SESSION['cid']}";
          $incart_result = $mysqli->query($incart_query)->fetch_array();
          $incart_amt = $incart_result["incart_amt"] ?? 0;
          ?>

          <a href="cust_cart.php" class="cart-btn">
            <i class="bi bi-bag"></i>
            <span class="cart-badge"><?php echo $incart_amt; ?></span>
          </a>

          <!-- USER DROPDOWN -->
          <div class="dropdown">
            <a class="user-profile dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i>
              <span class="d-none d-md-inline">Hi, <?=$_SESSION['firstname']?></span>
            </a>

            <ul class="dropdown-menu dropdown-menu-end modern-dropdown">
              <li><a class="dropdown-item" href="cust_profile.php">Profile</a></li>
              <li><a class="dropdown-item" href="cust_order_history.php">Orders</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
            </ul>
          </div>

        <?php } ?>

      </div>
    </div>
  </div>
</header>