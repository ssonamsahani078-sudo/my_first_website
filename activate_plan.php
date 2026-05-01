<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "smarthomeservice");

if(isset($_POST['plan_days'])){
    $u_email = $_SESSION['user_email'];
    $days = $_POST['plan_days'];
    $expiry = date('Y-m-d', strtotime("+$days days"));

    // Expiry date update karna aur online_status ko default 1 (Active) kar dena
    $sql = "UPDATE user SET plan_expiry='$expiry', online_status=1 WHERE email='$u_email'";
    
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Plan Activated! Now you are Online.'); window.location.href='dashboard.php';</script>";
    } else {
        header("Location: dashboard.php?error=failed");
    }
}
?>