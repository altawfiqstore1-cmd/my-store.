<?php
require_once "../backend/auth.php";

if (isset($_SESSION["admin"])) {
    header("Location: dashboard.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if (login($username, $password)) {
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login - Al Tawfiq Store</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-auth">

<div class="auth-container">
    <h2>Admin Login</h2>

    <?php if ($message): ?>
        <div class="auth-error"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Login</button>
    </form>

    <a href="register.php" class="auth-link">Create Admin Account</a>
</div>

</body>
</html>