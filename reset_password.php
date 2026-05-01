<?php
session_start(); // Session shuru karein taaki use khatam kar sakein

// Saare session variables ko saaf karein
session_unset(); 

// Session ko puri tarah khatam karein
session_destroy(); 

// Wapas Admin Login (index.php) par bhej dein
header("Location: index.php"); 
exit();
?>