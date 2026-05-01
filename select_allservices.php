<?php
$conn = mysqli_connect("localhost", "root", "", "smarthomeservice");
if (!$conn) { die("Connection failed"); }

$msg = "";
$show_form = false;

if(isset($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);
    $sql = "SELECT * FROM admin WHERE reset_token='$token' AND token_expiry > NOW()";
    $check = mysqli_query($conn, $sql);
    
    if($check && mysqli_num_rows($check) > 0) { $show_form = true; } 
    else { $msg = "<div style='color:red;'>Link is invalid or expired!</div>"; }
}

if(isset($_POST['update'])) {
    $token = $_POST['token'];
    $new_pass = password_hash($_POST['pass'], PASSWORD_BCRYPT);
    $update = "UPDATE admin SET password='$new_pass', reset_token=NULL, token_expiry=NULL WHERE reset_token='$token'";
    if(mysqli_query($conn, $update)) {
        $msg = "<div style='color:green;'>Password updated successfully! <a href='login.php'>Login Now</a></div>";
        $show_form = false;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Reset Password</title>
<style>
    body { font-family: Arial; background: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
    .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 350px; text-align: center; }
</style>
</head>
<body>
<div class="card">
    <h3>Set New Password</h3>
    <?php echo $msg; ?>
    <?php if($show_form) { ?>
    <form method="POST">
        <input type="hidden" name="token" value="<?php echo $_GET['token']; ?>">
        <input type="password" name="pass" style="width:100%; padding:10px; margin:15px 0; border:1px solid #ddd; border-radius:5px; box-sizing: border-box;" placeholder="Enter New Password" required minlength="6">
        <button type="submit" name="update" style="width:100%; padding:10px; background:#28a745; color:white; border:none; border-radius:5px; cursor:pointer;">Update Password Now</button>
    </form>
    <?php } ?>
</div>
</body>
</html>