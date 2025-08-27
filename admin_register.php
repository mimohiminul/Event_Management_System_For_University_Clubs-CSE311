<?php
require 'db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $message = '<div class="card" style="border-left:4px solid var(--danger)">Username and password are required.</div>';
    } else {
        // Check if username already exists
        $stmt_check = $mysqli->prepare("SELECT AdminID FROM Admins WHERE Username = ?");
        $stmt_check->bind_param("s", $username);
        $stmt_check->execute();
        $stmt_check->store_result();
        
        if ($stmt_check->num_rows > 0) {
            $message = '<div class="card" style="border-left:4px solid var(--danger)">Username already taken. Please choose another.</div>';
        } else {
            // Username is available, proceed with registration
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt_insert = $mysqli->prepare("INSERT INTO Admins (Username, Password) VALUES (?, ?)");
            $stmt_insert->bind_param("ss", $username, $hashed_password);
            if ($stmt_insert->execute()) {
                $message = '<div class="card" style="border-left:4px solid var(--green)">Registration successful! You can now <a href="admin_login.php">log in</a>.</div>';
            } else {
                $message = '<div class="card" style="border-left:4px solid var(--danger)">Error: Could not register.</div>';
            }
            $stmt_insert->close();
        }
        $stmt_check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container" style="max-width: 500px; margin-top: 5rem;">
    <div class="card visible">
        <h2>Admin Registration</h2>
        <?php echo $message; ?>
        <form method="post" class="grid">
            <div><label>Username</label><input type="text" name="username" required></div>
            <div><label>Password</label><input type="password" name="password" required></div>
            <div class="btn-row"><button type="submit">Register</button></div>
            <p style="text-align: center; margin-top: 1rem;">Already have an account? <a href="admin_login.php">Login here</a></p>
        </form>
    </div>
</main>
</body>
</html>