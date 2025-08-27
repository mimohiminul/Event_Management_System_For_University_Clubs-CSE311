<?php
$mysqli = new mysqli('localhost','root','','event_club_db');
if ($mysqli->connect_error) { die('Database connection failed: '.$mysqli->connect_error); }
$mysqli->set_charset('utf8mb4');
?>