<!DOCTYPE html>
<html lang="en">
<head>
<?php session_start(); include("conn_db.php"); include("head.php"); ?>
<meta charset="UTF-8">
<title>Welcome | UniCanteen</title>
<link href="css/main.css" rel="stylesheet">
</head>

<body>

<?php include('nav_header.php'); ?>

<!-- ================= HERO SECTION ================= -->
<section class="hero-clean">
    <div class="container text-center">
        <h1 class="hero-title">Welcome to UniCanteen</h1>
        <p class="hero-subtitle">
            Order your favorite food from campus shops instantly
        </p>
        <a href="#recommended-shop" class="btn btn-primary hero-cta">
            Explore Shops
        </a>
    </div>
</section>


<!-- ================= SHOP SECTION ================= -->
<section class="section-clean" id="recommended-shop">
    <div class="container">

        <div class="section-header">
            <h2>Recommended For You</h2>
            <p>Browse campus food shops</p>
        </div>

        <div class="row g-4">

        <?php
        $query = "SELECT s_id,s_name,s_pic FROM shop";
        $result = $mysqli->query($query);

        if($result && $result->num_rows > 0){
            while($row = $result->fetch_array()){
        ?>

            <div class="col-md-4">
                <div class="shop-clean-card">

                    <div class="shop-clean-img">
                        <img 
                        <?php
                            if(is_null($row["s_pic"])){
                                echo "src='img/default.png'";
                            } else {
                                echo "src=\"img/{$row['s_pic']}\"";
                            }
                        ?>
                        alt="<?php echo $row["s_name"]; ?>">
                    </div>

                    <div class="shop-clean-body">
                        <h5><?php echo $row["s_name"]; ?></h5>
                        <a href="shop_menu.php?s_id=<?php echo $row["s_id"]; ?>" 
                           class="btn btn-outline-dark btn-sm">
                           Visit Shop
                        </a>
                    </div>

                </div>
            </div>

        <?php
            }
        } else {
        ?>

            <div class="col-12 text-center">
                <div class="alert alert-danger">
                    No shops currently available.
                </div>
            </div>

        <?php } ?>

        </div>
    </div>
</section>

<?php include('footer.php'); ?>

</body>
</html>