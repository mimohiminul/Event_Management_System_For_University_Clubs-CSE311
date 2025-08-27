<?php
session_start();

// --- NEW: Add headers to prevent browser caching ---
// Tells HTTP 1.1 browsers not to cache
header("Cache-Control: no-cache, no-store, must-revalidate"); 
// Tells HTTP 1.0 browsers not to cache
header("Pragma: no-cache"); 
// Tells proxy servers not to cache
header("Expires: 0"); 

// --- Existing Security Check ---
// If the admin_id session variable is not set, the user is not logged in.
if (!isset($_SESSION['admin_id'])) {
    // Redirect them to the login page.
    header('Location: admin_login.php');
    // Stop the script from running further.
    exit();
}
?>