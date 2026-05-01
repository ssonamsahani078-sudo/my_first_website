<?php
$conn = mysqli_connect("localhost", "root", "", "smarthomeservice");

if(isset($_POST['verify_pin'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $pin = mysqli_real_escape_string($conn, $_POST['pin']);
    
    // Username aur Pin match check karein
    $sql = "SELECT * FROM admin WHERE username='$username' AND secret_pin='$pin'";
    $res = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($res) > 0) {
        $token = bin2hex(random_bytes(16));
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));
        
        // Token save karein taaki reset_password.php pe verify ho sake
        mysqli_query($conn, "UPDATE admin SET reset_token='$token', token_expiry='$expiry' WHERE username='$username'");
        
        header("Location: reset_password.php?token=$token");
        exit();
    } else {
        $error = "Username ya Pin galat hai!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Recovery</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 300px; text-align: center; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
<div class="card">
    <h3>Admin Recovery</h3>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="pin" placeholder="Secret Pin (Default: 1234)" required>
        <button type="submit" name="verify_pin">Verify & Reset</button>
    </form>
    <p><a href="login.php" style="text-decoration:none; font-size:14px; color:#666;">Back to Login</a></p>
</div>
</body>
</html>