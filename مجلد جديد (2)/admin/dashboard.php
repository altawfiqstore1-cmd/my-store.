<?php
require_once "../backend/auth.php";
requireLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Al Tawfiq</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard">

<?php include "sidebar.php"; ?>

<div class="dashboard-content">
    <h1>Welcome to Admin Dashboard</h1>

    <div class="quick-panels">
        <a href="products.php" class="panel">Manage Products</a>
        <a href="orders.php" class="panel">View Orders</a>
        <a href="analytics.php" class="panel">Analytics</a>
    </div>
</div>

</body>
</html>

