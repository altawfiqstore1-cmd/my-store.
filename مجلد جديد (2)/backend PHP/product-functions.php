<?php
require_once "db.php";

function getProducts() {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC");
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getProduct($id) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function addProduct($name, $price, $description, $imagePath) {
    global $conn;

    $query = "INSERT INTO products (name, price, image, description) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);

    mysqli_stmt_bind_param($stmt, "sdss", $name, $price, $imagePath, $description);
    return mysqli_stmt_execute($stmt);
}

function updateProduct($id, $name, $price, $description, $imagePath = null) {
    global $conn;

    if ($imagePath) {
        $query = "UPDATE products SET name=?, price=?, description=?, image=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sdssi", $name, $price, $description, $imagePath, $id);
    } else {
        $query = "UPDATE products SET name=?, price=?, description=? WHERE id=?";
        $stmt = mysqli_prepare($conn, "UPDATE products SET name=?, price=?, description=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sdsi", $name, $price, $description, $id);
    }

    return mysqli_stmt_execute($stmt);
}

function deleteProduct($id) {
    global $conn;

    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    return mysqli_stmt_execute($stmt);
}
?>