<?php
require_once "../backend/auth.php";
requireLogin();
require_once "../backend/product-functions.php";

$products = getProducts();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Products - Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard">

<?php include "sidebar.php"; ?>

<div class="dashboard-content">
    <h1>Products</h1>

    <a href="add-product.php" class="add-btn">+ Add New Product</a>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price ($)</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($products as $p): ?>
        <tr>
            <td><?php echo $p["id"]; ?></td>
            <td><img src="../<?php echo $p["image"]; ?>" class="table-img"></td>
            <td><?php echo $p["name"]; ?></td>
            <td><?php echo number_format($p["price"], 2); ?></td>
            <td>
                <a href="edit-product.php?id=<?php echo $p['id']; ?>" class="edit-btn">Edit</a>
                <a href="delete-product.php?id=<?php echo $p['id']; ?>" class="delete-btn">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>