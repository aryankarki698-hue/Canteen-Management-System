<!DOCTYPE html>
<html lang="en">
<head>
<?php
session_start();
include("conn_db.php");
include("head.php");
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="css/main.css" rel="stylesheet">
<title>Order Success | UniCanteen</title>

<style>
.successWrapper {
    text-align: center;
    max-width: 600px;
    padding: 40px;
}

.successIcon {
    font-size: 70px;
    color: #198754;
    margin-bottom: 20px;
}

.successWrapper h2 {
    font-weight: 700;
    margin-bottom: 10px;
}

.successWrapper p {
    color: #6b7280;
    margin-bottom: 8px;
}

.successButtons {
    margin-top: 20px;
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}
</style>

</head>

<body class="d-flex flex-column min-vh-100">

<?php include('nav_header.php'); ?>

<main class="flex-grow-1 d-flex align-items-center justify-content-center">

    <div class="successWrapper">

        <i class="bi bi-cart-check successIcon"></i>

        <h2>Your order has been placed successfully.</h2>

        <p>We will notify the shop shortly.</p>
        <p>You can check the status in your order history.</p>

        <div class="successButtons">
            <a href="index.php" class="btn btn-outline-secondary">
                Return to Home
            </a>
            <a href="cust_order_history.php" class="btn btn-success">
                Go to Order History
            </a>
        </div>

    </div>

</main>

<?php include('footer.php'); ?>

</body>
</html>