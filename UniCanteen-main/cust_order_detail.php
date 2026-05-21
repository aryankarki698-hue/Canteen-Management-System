<!DOCTYPE html>
<html lang="en">
<head>
<?php 
session_start();
if(!isset($_SESSION["cid"])||!isset($_GET["orh_id"])){
    header("location: restricted.php");
    exit(1);
}
include("conn_db.php");
include('head.php');
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="css/main.css" rel="stylesheet">
<link href="css/menu.css" rel="stylesheet">
<title>Order Detail | UNICANTEEN</title>
</head>

<body class="d-flex flex-column h-100">
<?php include('nav_header.php')?>

<div class="container px-5 py-4" id="cart-body">

<?php
$orh_id = $_GET["orh_id"];
$orh_query = "SELECT * FROM order_header WHERE orh_id = {$orh_id}";
$orh_arr = $mysqli -> query($orh_query) -> fetch_array();

$order_time = new DateTime($orh_arr["orh_ordertime"]);
$shop_id = $orh_arr["s_id"];
?>

<div class="row my-4 border-bottom">
<a class="nav nav-item text-decoration-none text-muted mb-2" href="#" onclick="history.back();">
<i class="bi bi-arrow-left-square me-2"></i>Go back
</a>

<h2 class="pt-3 display-6">Order Detail</h2>

<div class="row row-cols-1 row-cols-md-2">
<div class="col">

<?php
// =====================
// CALCULATE THIS ORDER PREP TIME
// =====================
$this_order_time_query = "
SELECT SUM(f.prep_time * ord.ord_amount) AS total_prep
FROM order_detail ord
INNER JOIN food f ON ord.f_id = f.f_id
WHERE ord.orh_id = {$orh_id}
";
$this_order_time = $mysqli->query($this_order_time_query)->fetch_array();
$this_order_minutes = $this_order_time["total_prep"] ?? 0;

// =====================
// CALCULATE QUEUE TIME
// =====================
$queue_query = "
SELECT SUM(f.prep_time * od.ord_amount) AS queue_time
FROM order_header oh
INNER JOIN order_detail od ON oh.orh_id = od.orh_id
INNER JOIN food f ON od.f_id = f.f_id
WHERE oh.s_id = {$shop_id}
AND oh.orh_id != {$orh_id}
AND oh.orh_ordertime < '{$orh_arr["orh_ordertime"]}'
AND oh.orh_orderstatus IN ('VRFY','ACPT','PREP')
";

$queue_result = $mysqli->query($queue_query)->fetch_array();
$queue_minutes = $queue_result["queue_time"] ?? 0;

$total_wait_minutes = $queue_minutes + $this_order_minutes;

// Calculate estimated ready time
$estimated_ready = clone $order_time;
$estimated_ready->modify("+{$total_wait_minutes} minutes");
?>

<ul class="list-unstyled fw-light">
<li class="mb-2">
<?php
$status = $orh_arr["orh_orderstatus"];
$badges = [
"VRFY" => "info",
"ACPT" => "secondary",
"PREP" => "warning",
"RDPK" => "primary",
"FNSH" => "success",
"CNCL" => "danger"
];

$labels = [
"VRFY" => "Verifying",
"ACPT" => "Accepted",
"PREP" => "Preparing",
"RDPK" => "Ready to pick up",
"FNSH" => "Completed",
"CNCL" => "Cancelled"
];

echo "<h5><span class='fw-bold badge bg-{$badges[$status]}'>{$labels[$status]}</span></h5>";
?>
</li>

<li>Estimated Wait Time: 
<strong><?php echo $total_wait_minutes; ?> minutes</strong>
</li>

<li>Estimated Ready At: 
<strong><?php echo $estimated_ready->format("F j, Y H:i"); ?></strong>
</li>

<li>From 
<?php
$shop_query = "SELECT s_name FROM shop WHERE s_id = {$shop_id}";
$shop_arr = $mysqli -> query($shop_query) -> fetch_array();
echo $shop_arr["s_name"];
?>
</li>

</ul>
</div>

<div class="col">
<ul class="list-unstyled fw-light">
<li>Placed on <?php echo $order_time->format("F j, Y H:i");?></li>

<?php if($status=="FNSH"){ 
$finish = new DateTime($orh_arr["orh_finishedtime"]);
?>
<li>Finished on <?php echo $finish->format("F j, Y H:i");?></li>
<?php } ?>
</ul>
</div>
</div>
</div>

<!-- MENU ITEMS -->
<div class="row mb-5">
<div class="col">
<h5 class="fw-light">Menu</h5>

<?php 
$ord_query = "
SELECT f.f_name,f.f_pic,ord.ord_amount,ord.ord_buyprice,ord_note
FROM order_detail ord
INNER JOIN food f ON ord.f_id = f.f_id
WHERE ord.orh_id = {$orh_id}
";

$ord_result = $mysqli -> query($ord_query);

while($ord_row = $ord_result -> fetch_array()){
?>

<div class="d-flex border-bottom py-3">
<img 
<?php
if(is_null($ord_row["f_pic"])) echo "src='img/default.png'";
else echo "src='img/{$ord_row['f_pic']}'";
?>
class="img-fluid rounded"
style="width:100px;height:100px;object-fit:cover;"
>
<div class="ms-3">
<h5><?php echo $ord_row["ord_amount"]?>x <?php echo $ord_row["f_name"]?></h5>
<p>
<?php
printf("%.2f Rs (%.2f Rs each)",
$ord_row["ord_buyprice"]*$ord_row["ord_amount"],
$ord_row["ord_buyprice"]
);
?>
</p>
</div>
</div>

<?php } ?>

<?php
$gt_query = "SELECT SUM(ord_amount*ord_buyprice) AS gt FROM order_detail WHERE orh_id = {$orh_id}";
$gt_arr = $mysqli -> query($gt_query)->fetch_array();
?>

<h4 class="mt-3">Grand Total: <?php printf("%.2f Rs",$gt_arr["gt"]); ?></h4>

</div>
</div>

</div>
<?php include('footer.php')?>
</body>
</html>