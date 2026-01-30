<?php
require_once "../backend/auth.php";
requireLogin();
require_once "../backend/product-functions.php";

$id = $_GET["id"];
$product = getProduct($id);
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $description = $_POST["description"];

    $imgPath = null;
    if (!empty($_FILES["image"]["name"])) {
        $target = "../assets/images/" . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target);
        $imgPath = "assets/images/" . basename($_FILES["image"]["name"]);
    }

    updateProduct($id, $name, $price, $description, $imgPath);
    $message = "Product updated successfully.";
    $product = getProduct($id);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product - Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-dashboard">

<?php include "sidebar.php"; ?>

<div class="dashboard-content">
    <h1>Edit Product</h1>

    <?php if ($message): ?>
        <div class="msg-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="form-admin">
        <input type="text" name="name" value="<?php echo $product['name']; ?>" required>

        <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>

        <textarea name="description" required><?php echo $product['description']; ?></textarea>

        <label>Replace Image (optional):</label>
        <input type="file" name="image">

        <button type="submit">Save Changes</button>
    </form>
</div>

</body>
</html>