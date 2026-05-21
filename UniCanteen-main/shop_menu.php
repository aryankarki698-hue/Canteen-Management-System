<!DOCTYPE html>
<html lang="en">
<head>
<?php
    session_start();
    include("conn_db.php");
    include("head.php");

    if(!isset($_GET["s_id"])){
        header("location: restricted.php");
        exit(1);
    }

    $s_id = intval($_GET["s_id"]);
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="css/main.css" rel="stylesheet">
<title>Shop Menu | UniCanteen</title>

<style>

/* ================= HERO ================= */

#shopMenuHero {
  border-radius: 24px;
  overflow: hidden;
  position: relative;
  aspect-ratio: 16 / 6;
  box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

#shopMenuHero img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

#shopMenuHero::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(0,0,0,0.75), rgba(0,0,0,0.25));
}

#shopMenuHero .hero-content {
  position: absolute;
  left: 40px;
  bottom: 40px;
  z-index: 2;
  color: #fff;
}

#shopMenuHero h1 {
  font-weight: 800;
  font-size: 2.2rem;
}

.hero-chip {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin-top: 10px;
  padding: 8px 14px;
  border-radius: 999px;
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(8px);
}

/* ================= MENU GRID ================= */

.foodCard {
  border: 0;
  border-radius: 20px;
  overflow: hidden;
  background: #fff;
  box-shadow: 0 12px 30px rgba(0,0,0,0.08);
  transition: transform .2s ease, box-shadow .2s ease;
  height: 100%;
}

.foodCard:hover {
  transform: translateY(-8px);
  box-shadow: 0 25px 60px rgba(0,0,0,0.15);
}

.foodThumb {
  aspect-ratio: 1 / 1;
  background: #f3f4f6;
  overflow: hidden;
}

.foodThumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.foodBody {
  padding: 16px;
}

.foodName {
  font-weight: 700;
  margin-bottom: 12px;
  min-height: 40px;
}

.foodRow {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.foodPrice {
  font-weight: 800;
  color: #ff7a18;
}

.foodBtn {
  border-radius: 999px;
  padding: 8px 12px;
  border: 1px solid rgba(0,0,0,0.12);
  background: #fff;
  transition: .2s ease;
}

.foodBtn:hover {
  border-color: #ff7a18;
  color: #ff7a18;
}

.backLink {
  text-decoration: none;
  color: #6b7280;
}
.backLink:hover { color: #111827; }

</style>
</head>

<body class="d-flex flex-column min-vh-100">
<?php include("nav_header.php"); ?>

<?php
    $shop_q = "SELECT s_name,s_location,s_phoneno,s_pic FROM shop WHERE s_id={$s_id} LIMIT 1";
    $shop_r = $mysqli->query($shop_q);
    $shop_row = $shop_r->fetch_array();

    $hero_img = "img/default.png";
    if(!empty($shop_row["s_pic"])){
        $hero_img = "img/".$shop_row["s_pic"];
    }
?>

<div class="container py-4 flex-grow-1">

  <a class="backLink d-inline-block mb-3" href="#" onclick="history.back();">
    <i class="bi bi-arrow-left me-2"></i>Go back
  </a>

  <!-- HERO -->
  <div id="shopMenuHero" class="mb-4">
    <img src="<?php echo $hero_img; ?>" alt="Shop image">
    <div class="hero-content">
      <h1><?php echo htmlspecialchars($shop_row["s_name"]); ?></h1>
      <p class="mb-1"><?php echo htmlspecialchars($shop_row["s_location"]); ?></p>
      <div class="hero-chip">
        <i class="bi bi-telephone"></i>
        <span>(+977) <?php echo htmlspecialchars($shop_row["s_phoneno"]); ?></span>
      </div>
    </div>
  </div>

  <!-- MENU TITLE -->
  <h3 class="mb-4 fw-bold">Menu</h3>

  <!-- GRID -->
  <div class="row g-4">
    <?php
      $food_q = "SELECT f_id, s_id, f_name, f_price, f_pic FROM food WHERE s_id={$s_id}";
      $food_r = $mysqli->query($food_q);

      if($food_r && $food_r->num_rows > 0){
        while($food = $food_r->fetch_array()){
          $food_img = "img/default.png";
          if(!empty($food["f_pic"])){
            $food_img = "img/".$food["f_pic"];
          }

          $link = "food_item.php?s_id=".$food["s_id"]."&f_id=".$food["f_id"];
    ?>
      <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
        <a href="<?php echo $link; ?>" class="text-decoration-none text-dark">
          <div class="foodCard">
            <div class="foodThumb">
              <img src="<?php echo $food_img; ?>" alt="<?php echo htmlspecialchars($food["f_name"]); ?>">
            </div>
            <div class="foodBody">
              <div class="foodName"><?php echo htmlspecialchars($food["f_name"]); ?></div>
              <div class="foodRow">
                <div class="foodPrice"><?php echo number_format((float)$food["f_price"], 0); ?> Rs</div>
                <span class="foodBtn"><i class="bi bi-cart-plus"></i></span>
              </div>
            </div>
          </div>
        </a>
      </div>
    <?php
        }
      } else {
    ?>
      <div class="col-12 text-center text-muted py-5">
        No items available in this shop.
      </div>
    <?php } ?>
  </div>

</div>

<?php include("footer.php"); ?>
</body>
</html>