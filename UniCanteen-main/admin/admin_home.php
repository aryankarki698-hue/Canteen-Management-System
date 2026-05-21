<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
<?php 
    session_start(); 
    include("../conn_db.php"); 
    include('../head.php');
    if($_SESSION["utype"]!="ADMIN"){
        header("location: ../restricted.php");
        exit(1);
    }
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="../img/Color Icon with background.png" rel="icon">
<link href="../css/main.css" rel="stylesheet">
<link href="../css/main1.css" rel="stylesheet">

<title>Admin Dashboard | UNICANTEEN</title>

<style>

/* Proper offset for fixed navbar */
.admin-page {
    padding-top: 70px; /* adjust if your navbar height differs */
}

/* HERO SECTION */
.admin-hero {
    position: relative;
    background: url('../img/admin-bg.png') center center / cover no-repeat;
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
}

.admin-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, rgba(0,0,0,0.6), rgba(0,0,0,0.8));
}

.admin-hero-content {
    position: relative;
    z-index: 2;
}

.admin-hero h1 {
    font-weight: 700;
    letter-spacing: 1px;
}

.admin-hero p {
    opacity: 0.9;
}

</style>
</head>

<body class="d-flex flex-column admin-page">

<?php include('nav_header_admin.php')?>

<!-- HERO -->
<div class="admin-hero">
    <div class="admin-hero-content">
        <h1 class="display-4 fw-bold"></h1>
        <p class="lead">Food Ordering System of Lalitpur Engineering College</p>
    </div>
</div>

<!-- MAIN CONTENT -->
<div class="container p-5" id="admin-dashboard">
    <h2 class="border-bottom pb-2">
        <i class="bi bi-graph-up"></i> System Status
    </h2>

    <div class="row row-cols-1 row-cols-lg-2 align-items-stretch g-4 py-3">

        <!-- CUSTOMER -->
        <div class="col">
            <a href="admin_customer_list.php" class="text-decoration-none text-dark">
                <div class="card rounded-5 border-danger p-2 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title">
                            <i class="bi bi-person-fill"></i> Customer
                        </h4>
                        <p class="card-text my-2">
                            <span class="h5">
                                <?php
                                $cust_query = "SELECT COUNT(*) AS cnt FROM customer;";
                                $cust_arr = $mysqli->query($cust_query)->fetch_array();
                                echo $cust_arr["cnt"];
                                ?>
                            </span>
                            customer(s) in the system
                        </p>
                        <div class="text-end">
                            <span class="btn btn-sm btn-outline-dark">
                                Go to Customer List
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- SHOP -->
        <div class="col">
            <a href="admin_shop_list.php" class="text-decoration-none text-dark">
                <div class="card rounded-5 border-success p-2 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title">
                            <i class="bi bi-shop"></i> Food Shop
                        </h4>
                        <p class="card-text my-2">
                            <span class="h5">
                                <?php
                                $cust_query = "SELECT COUNT(*) AS cnt FROM shop;";
                                $cust_arr = $mysqli->query($cust_query)->fetch_array();
                                echo $cust_arr["cnt"];
                                ?>
                            </span>
                            food shop(s) in the system
                        </p>
                        <div class="text-end">
                            <span class="btn btn-sm btn-outline-dark">
                                Go to Food Shop List
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- FOOD -->
        <div class="col">
            <a href="admin_food_list.php" class="text-decoration-none text-dark">
                <div class="card rounded-5 border-primary p-2 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title">
                            <i class="bi bi-card-list"></i> Menu
                        </h4>
                        <p class="card-text my-2">
                            <span class="h5">
                                <?php
                                $cust_query = "SELECT COUNT(*) AS cnt FROM food;";
                                $cust_arr = $mysqli->query($cust_query)->fetch_array();
                                echo $cust_arr["cnt"];
                                ?>
                            </span>
                            menu(s) in the system
                        </p>
                        <div class="text-end">
                            <span class="btn btn-sm btn-outline-dark">
                                Go to Menu List
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- ORDER -->
        <div class="col">
            <a href="admin_order_list.php" class="text-decoration-none text-dark">
                <div class="card rounded-5 border-warning p-2 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title">
                            <i class="bi bi-receipt"></i> Order
                        </h4>
                        <p class="card-text my-2">
                            <span class="h5">
                                <?php
                                $cust_query = "SELECT COUNT(*) AS cnt FROM order_header;";
                                $cust_arr = $mysqli->query($cust_query)->fetch_array();
                                echo $cust_arr["cnt"];
                                ?>
                            </span>
                            order(s) in the system
                        </p>
                        <div class="text-end">
                            <span class="btn btn-sm btn-outline-dark">
                                Go to Order List
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<?php include('admin_footer.php')?>

</body>
</html>