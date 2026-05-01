<?php
include "connection.php";

// Connection create karein
$conn = new mysqli($host, $user, $pass, $dbname);

// Connection check
if ($conn->connect_error) {
    // Agar connection fail ho toh error dikhaye
    error_log("Connection failed: " . $conn->connect_error);
    return; 
}

// Visitor details nikalna
$ip_address = $_SERVER['REMOTE_ADDR'];
$browser = $_SERVER['HTTP_USER_AGENT'];
$page_visited = $_SERVER['REQUEST_URI'];

// SQL Injection se bachne ke liye prepare statement use karein
$stmt = $conn->prepare("INSERT INTO visitors (ip_address, browser, page_visited) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $ip_address, $browser, $page_visited);

if ($stmt->execute()) {
    // Success: Data store ho gaya
} else {
    // Agar table nahi bani toh error yahan dikhega
    error_log("Error saving visitor: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>