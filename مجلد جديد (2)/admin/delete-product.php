<?php
require_once "../backend/auth.php";
requireLogin();
require_once "../backend/product-functions.php";

$id = $_GET["id"];
deleteProduct($id);

header("Location: products.php");
exit();
?>