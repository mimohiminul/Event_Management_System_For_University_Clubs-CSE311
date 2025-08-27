<?php
// --- CHOOSE YOUR ADMIN USERNAME AND PASSWORD HERE ---
$username = 'admin';
$password = 'your_strong_password_123';

// This part securely hashes the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// This will show you the exact SQL command you need to run
echo "<h3>Run this command in phpMyAdmin's SQL tab:</h3>";
echo "<textarea rows='4' cols='80' readonly>";
echo "INSERT INTO Admins (Username, Password) VALUES ('$username', '$hashed_password');";
echo "</textarea>";
?>