<?php
session_start();
$error_message = '';

if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php"); // Redirect if already logged in
    exit();
}

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        $stmt = $mysqli->prepare("SELECT AdminID, Username, Password FROM Admins WHERE Username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['Password'])) {
                $_SESSION['admin_id'] = $user['AdminID'];
                $_SESSION['admin_username'] = $user['Username'];
                header("Location: admin_dashboard.php"); // Redirect to the new dashboard
                exit();
            }
        }
    }
    $error_message = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container" style="max-width: 500px; margin-top: 5rem;">
    <div class="card visible">
        <h2>Admin Login</h2>
        <?php if ($error_message): ?>
            <p style="color: red; text-align: center; margin-bottom: 1rem;"><?php echo $error_message; ?></p>
        <?php endif; ?>
        <form method="post" class="grid">
            <div><label>Username</label><input type="text" name="username" required></div>
            <div><label>Password</label><input type="password" name="password" required></div>
            <div class="btn-row"><button type="submit">Login</button></div>
            <p style="text-align: center; margin-top: 1rem;">Don't have an account? <a href="admin_register.php">Register here</a></p>
        </form>
    </div>
</main>
</body>
</html>