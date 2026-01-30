<?php
require_once "db.php";

function createOrder($fullName, $phone, $address, $notes, $totalPrice, $cartItems) {
    global $conn;

    $query = "INSERT INTO orders (full_name, phone, address, notes, total_price)
              VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ssssd", $fullName, $phone, $address, $notes, $totalPrice);
    mysqli_stmt_execute($stmt);

    $orderId = mysqli_insert_id($conn);

    foreach ($cartItems as $item) {
        $productId = $item["id"];
        $quantity = $item["quantity"];

        $queryItem = "INSERT INTO order_items (order_id, product_id, quantity)
                      VALUES (?, ?, ?)";
        $stmt2 = mysqli_prepare($conn, $queryItem);
        mysqli_stmt_bind_param($stmt2, "iii", $orderId, $productId, $quantity);
        mysqli_stmt_execute($stmt2);
    }

    return $orderId;
}

function getOrders() {
    global $conn;

    $query = "SELECT * FROM orders ORDER BY created_at DESC";
    $result = mysqli_query($conn, $query);

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getOrderItems($orderId) {
    global $conn;

    $query = "
        SELECT order_items.*, products.name, products.price
        FROM order_items
        JOIN products ON order_items.product_id = products.id
        WHERE order_id = ?
    ";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $orderId);
    mysqli_stmt_execute($stmt);

    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}
?>