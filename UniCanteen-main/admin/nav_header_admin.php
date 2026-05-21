<!-- NAV HEADER FOR ADMIN SIDE PAGE -->

<style>
.admin-navbar {
    backdrop-filter: blur(10px);
    background: rgba(17, 24, 39, 0.92) !important;
}

.admin-navbar .nav-link {
    color: #d1d5db !important;
    font-weight: 500;
    transition: 0.2s ease;
}

.admin-navbar .nav-link:hover {
    color: #ffffff !important;
}

.admin-navbar .nav-link.active {
    color: #ffffff !important;
    position: relative;
}

.admin-navbar .nav-link.active::after {
    content: "";
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 100%;
    height: 2px;
    background: #22c55e;
    border-radius: 4px;
}

.admin-brand {
    font-weight: 700;
    font-size: 1.2rem;
    color: white;
    text-decoration: none;
}

.admin-brand span {
    color: #22c55e;
}
</style>

<header class="navbar navbar-expand-md navbar-dark fixed-top admin-navbar shadow-sm">
    <div class="container-fluid px-4">

        <!-- BRAND -->
        <a href="admin_home.php" class="admin-brand d-flex align-items-center">
            <img src="../img/UniCanteen.png" width="45" class="me-2" alt="UNICANTEEN Logo">
            Admin<span>Panel</span>
        </a>

        <!-- TOGGLER -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#adminNavbar" aria-controls="adminNavbar"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- NAV LINKS -->
        <div class="collapse navbar-collapse" id="adminNavbar">

            <ul class="navbar-nav me-auto mb-2 mb-md-0 ms-4">

                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='admin_home.php'?'active':'' ?>" href="admin_home.php">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='admin_customer_list.php'?'active':'' ?>" href="admin_customer_list.php">
                        <i class="bi bi-people me-1"></i> Customers
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='admin_shop_list.php'?'active':'' ?>" href="admin_shop_list.php">
                        <i class="bi bi-shop me-1"></i> Shops
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='admin_food_list.php'?'active':'' ?>" href="admin_food_list.php">
                        <i class="bi bi-list-ul me-1"></i> Menu
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='admin_order_list.php'?'active':'' ?>" href="admin_order_list.php">
                        <i class="bi bi-receipt me-1"></i> Orders
                    </a>
                </li>

            </ul>

            <!-- RIGHT SIDE -->
            <ul class="navbar-nav mb-2 mb-md-0">

                <li class="nav-item d-flex align-items-center me-3">
                    <span class="text-light small">
                        <i class="bi bi-person-circle me-1"></i>
                        <?=$_SESSION['firstname'] ?? 'Admin'?>
                    </span>
                </li>

                <li class="nav-item">
                    <a class="btn btn-outline-light btn-sm" href="../logout.php">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </a>
                </li>

            </ul>

        </div>
    </div>
</header>

<!-- Push content below fixed navbar -->
<div style="height:70px;"></div>