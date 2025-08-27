<?php
session_start();
session_unset();
session_destroy();
header("Location: admin_login.php"); // Redirect to the new admin login page
exit();
?>