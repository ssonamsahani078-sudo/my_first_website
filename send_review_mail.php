<?php
session_start();
error_reporting(E_ALL); // Saare errors dikhane ke liye
ini_set('display_errors', 1);

require 'mail_config.php';

$conn = mysqli_connect("localhost", "root", "", "smarthomeservice");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['send_review_request'])){

    $provider_id = $_POST['provider_id'];
    $service = $_POST['service_name'];
    $email = $_POST['customer_email'];
    $msg = $_POST['message'];
    $provider_name = $_SESSION['user_name'] ?? 'Provider';

    // 1️⃣ Pehle check karein ki data aa bhi raha hai ya nahi
    if(empty($email) || empty($provider_id)){
        die("Error: Email ya Provider ID gayab hai!");
    }

    // 2️⃣ Insert Query
    $stmt = $conn->prepare("INSERT INTO provider_reviews (provider_id, service_name) VALUES (?, ?)");
    
    // Yahan check karein agar prepare fail hua ho (table name galat hone par hota hai)
    if($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("is", $provider_id, $service);
    
    if($stmt->execute()){
        $rid = $conn->insert_id;
        
        // Link with new ID
        $review_link = "https://unfriable-secretly-timika.ngrok-free.dev/smart_home_service/give_review.php?rid=".$rid;

        $subject = "Service Review Request from ".$provider_name;
        $email_content = "Hello,\n\n" . $provider_name . " has completed your service.\n\nMessage: " . $msg . "\n\nClick here: " . $review_link;

        // 3️⃣ Mail send karke result check karein
        $send = sendMail($email, $subject, $email_content);

        if($send === true){
            echo "Mail successfully sent to " . $email;
            // header("Location: dashboard.php?success=1"); // Test ke liye ise comment kiya hai
        } else {
            echo "Mail failed! Error details: " . $send; 
        }
    } else {
        echo "Database Insert failed: " . $stmt->error;
    }
}
?>