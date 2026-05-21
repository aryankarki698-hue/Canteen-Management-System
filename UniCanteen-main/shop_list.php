<!DOCTYPE html>
<html lang="en">

<head>
<?php 
session_start(); 
include("conn_db.php"); 
include('head.php'); 
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="css/main.css" rel="stylesheet">
<title>Shop List | UniCanteen</title>

<style>

/* === SHOP GRID STYLE (MATCH HOME PAGE) === */

.shopCard {
    border-radius: 25px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    transition: transform .2s ease, box-shadow .2s ease;
    height: 100%;
}

.shopCard:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 60px rgba(0,0,0,0.15);
}

.shopImage {
    aspect-ratio: 16 / 10;
    overflow: hidden;
}

.shopImage img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.shopBody {
    padding: 22px;
    text-align: center;
}

.shopBody h4 {
    font-weight: 700;
    margin-bottom: 15px;
}

.shopBtn {
    border-radius: 12px;
    padding: 8px 18px;
    border: 1px solid #111;
    background: #fff;
    transition: .2s ease;
}

.shopBtn:hover {
    background: #111;
    color: #fff;
}

</style>
</head>

<body class="d-flex flex-column min-vh-100">

<?php include('nav_header.php'); ?>

<div class="container py-5 flex-grow-1">

    <a class="text-decoration-none text-muted mb-4 d-inline-block" href="#" onclick="history.back();">
        <i class="bi bi-arrow-left me-2"></i>Go back
    </a>

    <h3 class="fw-bold mb-4">Available Shops</h3>

    <div class="row g-4">

        <?php
        $query = "SELECT s_id,s_name,s_pic FROM shop";
        $result = $mysqli->query($query);

        if($result && $result->num_rows > 0){
            while($row = $result->fetch_array()){

                $shop_img = "img/default.png";
                if(!empty($row["s_pic"])){
                    $shop_img = "img/".$row["s_pic"];
                }

                $link = "shop_menu.php?s_id=".$row["s_id"];
        ?>

        <div class="col-12 col-md-6 col-lg-4">

            <a href="<?php echo $link; ?>" class="text-decoration-none text-dark">

                <div class="shopCard">

                    <div class="shopImage">
                        <img src="<?php echo $shop_img; ?>" alt="<?php echo htmlspecialchars($row["s_name"]); ?>">
                    </div>

                    <div class="shopBody">
                        <h4><?php echo htmlspecialchars($row["s_name"]); ?></h4>
                        <button class="shopBtn">Visit Shop</button>
                    </div>

                </div>

            </a>

        </div>

        <?php
            }
        } else {
        ?>

        <div class="col-12">
            <div class="bg-danger text-white rounded text-center py-4">
                <i class="bi bi-x-circle-fill me-2"></i>
                No shop currently available for order!
            </div>
        </div>

        <?php } ?>

    </div>

</div>

<?php include('footer.php'); ?>

</body>
</html>