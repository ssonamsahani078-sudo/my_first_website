<?php
$conn = mysqli_connect("localhost","root","","smarthomeservice");
if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}

session_start();
$viewer = $_SESSION['user_id'];
$profile = $_POST['profile_id'];
$name = $_POST['name'];
$phone = $_POST['phone'];

if($name && $phone){
    mysqli_query($conn,"INSERT INTO profile_unlock
    (viewer_id,profile_id,viewer_name,viewer_phone)
    VALUES('$viewer','$profile','$name','$phone')");
}

echo "success";
?>