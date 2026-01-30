<?php
session_start();
require_once "db.php";

function login($username, $password) {
    global $conn;

    $query = "SELECT * FROM users WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user) return false;

    if (password_verify($password, $user["password"])) {
        $_SESSION["admin"] = $user["id"];
        return true;
    }

    return false;
}

function registerUser($username, $password) {
    global $conn;

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $hash);

    return mysqli_stmt_execute($stmt);
}

function requireLogin() {
    if (!isset($_SESSION["admin"])) {
        header("Location: login.php");
        exit();
    }
}

function logout() {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>