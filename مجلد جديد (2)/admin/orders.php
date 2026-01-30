<?php
require_once "../backend/auth.php";
requireLogin();
require_once "../backend/order-functions.php";

$orders = getOrders();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Orders - Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard">

<?php include "sidebar.php"; ?>

<div class="dashboard-content">
    <h1>Customer Orders</h1>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Phone</th>
            <th>Total ($)</th>
            <th>Date</th>
        </tr>

        <?php foreach ($orders as $o): ?>
        <tr>
            <td><?php echo $o["id"]; ?></td>
            <td><?php echo $o["full_name"]; ?></td>
            <td><?php echo $o["phone"]; ?></td>
            <td><?php echo number_format($o["total_price"], 2); ?></td>
            <td><?php echo $o["created_at"]; ?></td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>