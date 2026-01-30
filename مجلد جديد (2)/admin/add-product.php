<?php
require_once "../backend/auth.php";
requireLogin();
require_once "../backend/product-functions.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $description = $_POST["description"];

    $imgPath = "";
    if (!empty($_FILES["image"]["name"])) {
        $target = "../assets/images/" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target);
        $imgPath = "assets/images/" . basename($_FILES["image"]["name"]);
    }

    if (addProduct($name, $price, $description, $imgPath)) {
        $message = "Product added successfully!";
    } else {
        $message = "Failed to add product.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product - Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard">

<?php include "sidebar.php"; ?>

<div class="dashboard-content">
    <h1>Add Product</h1>

    <?php if ($message): ?>
        <div class="msg-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="form-admin">
        <input type="text" name="name" placeholder="Product Name" required>

        <input type="number" step="0.01" name="price" placeholder="Price" required>

        <textarea name="description" placeholder="Description" required></textarea>

        <label>Upload Image:</label>
        <input type="file" name="image">

        <button type="submit">Add Product</button>
    </form>
</div>

</body>
</html>