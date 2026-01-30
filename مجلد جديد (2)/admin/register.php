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

    if (registerUser($username, $password)) {
        $message = "Admin account created successfully.";
    } else {
        $message = "Registration failed. Username may already exist.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register Admin - Al Tawfiq Store</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-auth">

<div class="auth-container">
    <h2>Register Admin</h2>

    <?php if ($message): ?>
        <div class="auth-info"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Create Username" required>

        <input type="password" name="password" placeholder="Create Password" required>

        <button type="submit">Register</button>
    </form>

    <a href="login.php" class="auth-link">Back to Login</a>
</div>

</body>
</html