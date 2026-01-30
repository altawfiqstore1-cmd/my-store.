<?php
require_once "../backend/auth.php";
requireLogin();
require_once "../backend/order-functions.php";
require_once "../backend/product-functions.php";

$orders = getOrders();
$products = getProducts();

$totalRevenue = 0;
foreach ($orders as $o) $totalRevenue += $o["total_price"];
?>

<!DOCTYPE html>
<html>
<head>
<title>Analytics - Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard">

<?php include "sidebar.php"; ?>

<div class="dashboard-content">
    <h1>Analytics</h1>

    <div class="stats-container">
        <div class="stat-box">
            <h2>Total Orders</h2>
            <p><?php echo count($orders); ?></p>
        </div>

        <div class="stat-box">
            <h2>Total Revenue</h2>
            <p>$<?php echo number_format($totalRevenue, 2); ?></p>
        </div>

        <div class="stat-box">
            <h2>Products</h2>
            <p><?php echo count($products); ?></p>
        </div>
    </div>
</div>

</body>
</html>