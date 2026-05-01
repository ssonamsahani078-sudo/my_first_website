<?php
session_start();
$error = '';
$success = '';

$conn = mysqli_connect("localhost","root","","smarthomeservice");
if(!$conn){ die("Database not connected"); }

// AJAX EMAIL CHECK
if(isset($_POST['check_email'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $check = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){ echo "exists"; } 
    else { echo "available"; }
    exit();
}

// REGISTER LOGIC
if(isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $service = mysqli_real_escape_string($conn, $_POST['service']); 
    $password_raw = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password_raw != $confirm){
        $error = "Passwords do not match!";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
        if(mysqli_num_rows($check) > 0){
            $error = "Email already registered!";
        } else {
            $hashed_password = password_hash($password_raw, PASSWORD_DEFAULT);
            $sql = "INSERT INTO user(name, email, select_services, password) 
                    VALUES('$name', '$email', '$service', '$hashed_password')";
            if(mysqli_query($conn, $sql)){ $success = "Registration Successful!"; } 
            else { $error = "Registration failed!"; }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration - SmartHome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-blue: #3b82f6;
            --primary-dark: #1e3a8a;
            --text-main: #0f172a;
            --bg-body: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            margin: 0;
        }

        /* Form ko center karne ke liye special wrapper */
        .page-wrapper {
            min-height: calc(100vh - 150px); /* Navbar/Footer ki jagah chhod kar */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 15px;
        }

        .register-card {
            background: #ffffff;
            border-radius: 28px;
            padding: 30px 40px;
            width: 100%;
            max-width: 480px; 
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .logo-wrapper { text-align: center; margin-bottom: 20px; }
        .logo-icon {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-dark));
            border-radius: 14px; display: inline-flex;
            align-items: center; justify-content: center;
            margin-bottom: 8px; color: white; font-size: 20px;
        }

        .header-text h1 { font-weight: 800; color: var(--text-main); font-size: 22px; margin-bottom: 2px; }

        .social-container { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px; }
        .btn-social {
            background: white; border: 1.5px solid #e2e8f0;
            padding: 8px; border-radius: 10px; font-size: 12px;
            font-weight: 600; color: var(--text-main);
            display: flex; align-items: center; justify-content: center; gap: 8px; cursor: pointer;
        }

        .divider {
            display: flex; align-items: center; text-align: center; margin: 15px 0;
            color: #64748b; font-size: 10px; font-weight: 700; text-transform: uppercase;
        }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid #e2e8f0; }
        .divider:not(:empty)::before { margin-right: 1em; }
        .divider:not(:empty)::after { margin-left: 1em; }

        .form-group-custom { position: relative; margin-bottom: 18px; }
        .category-tag {
            position: absolute; top: -9px; left: 15px;
            background: var(--text-main); color: #fff;
            padding: 1px 8px; font-size: 8px; font-weight: 800;
            border-radius: 4px; text-transform: uppercase; z-index: 5;
        }

        .form-control-white {
            width: 100%; background: #ffffff; border: 1.5px solid #e2e8f0;
            border-radius: 12px; padding: 11px 16px; font-size: 13.5px;
            color: var(--text-main); outline: none; transition: 0.3s;
        }
        .form-control-white:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.08); }

        .eye-icon { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #64748b; cursor: pointer; font-size: 13px; }

        .btn-register {
            width: 100%; background: linear-gradient(to right, var(--primary-blue), var(--primary-dark));
            color: white; border: none; padding: 14px; border-radius: 12px;
            font-weight: 700; font-size: 15px; cursor: pointer;
        }

        .footer-text { text-align: center; margin-top: 20px; font-size: 13px; color: #64748b; }
        .footer-text a { color: var(--primary-blue); font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-wrapper">
    <div class="register-card">
        <div class="logo-wrapper">
            <div class="logo-icon"><i class="fa-solid fa-house-chimney-window"></i></div>
            <div class="header-text">
                <h1>Create Account</h1>
                <p style="font-size: 10px; font-weight: 700; color: var(--primary-blue); text-transform: uppercase;">Smart Home Services</p>
            </div>
        </div>

        <div class="social-container">
            <div class="btn-social"><img src="https://cdn-icons-png.flaticon.com/128/300/300221.png" width="14"> Google</div>
            <div class="btn-social"><i class="fa-brands fa-apple" style="font-size: 15px;"></i> Apple</div>
        </div>

        <div class="divider">Email Signup</div>

        <form action="" method="POST">
            <div class="form-group-custom">
                <input type="text" name="username" class="form-control-white" placeholder="Full Name" required>
            </div>

            <div class="form-group-custom">
                <input type="email" name="email" id="email" class="form-control-white" placeholder="Email Address" required>
            </div>

            <div class="form-group-custom">
                <span class="category-tag">Service Category</span>
                <select name="service" class="form-control-white" required>
                    <option value="" disabled selected>Select a Service</option>
                    <option value="Home Cleaning">Home Cleaning</option>
                    <option value="Plumbing">Plumbing</option>
                    <option value="Electrician">Electrician</option>
                    <option value="AC Repair">AC Repair & Service</option>
                    <option value="Home Improvement">Home Improvement</option>
                    <option value="Cooking">Cooking / Chef</option>
                    <option value="Painting">House Painting</option>
                    <option value="Pest Control">Pest Control</option>
                </select>
            </div>

            <div class="form-group-custom">
                <input type="password" name="password" id="pass1" class="form-control-white" placeholder="Password" required>
                <i class="fa-regular fa-eye eye-icon" onclick="togglePass('pass1', this)"></i>
            </div>

            <div class="form-group-custom">
                <input type="password" name="confirm_password" id="pass2" class="form-control-white" placeholder="Confirm Password" required>
                <i class="fa-regular fa-eye eye-icon" onclick="togglePass('pass2', this)"></i>
            </div>

            <button type="submit" name="register" id="registerBtn" class="btn-register">Register Now</button>
        </form>

        <div class="footer-text">
            Already a member? <a href="login.php">Sign In</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
    function togglePass(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = "password";
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    // Email Check Logic
    document.getElementById("email").addEventListener("blur", function() {
        var email = this.value;
        if(email.length > 5){
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onload = function(){
                if(this.responseText.trim() == "exists"){
                    Swal.fire({ icon: 'error', title: 'Oops...', text: 'Email already registered!' });
                    document.getElementById("registerBtn").disabled = true;
                } else {
                    document.getElementById("registerBtn").disabled = false;
                }
            };
            xhr.send("check_email=1&email=" + encodeURIComponent(email));
        }
    });
    document.addEventListener("DOMContentLoaded", function() {
    const toggler = document.querySelector('.navbar-toggler');
    const collapse = document.querySelector('.navbar-collapse');

    if (toggler && collapse) {
        toggler.addEventListener('click', function() {
            // Check karega ki 'show' class hai ya nahi, aur toggle karega
            if (collapse.classList.contains('show')) {
                collapse.classList.remove('show');
            } else {
                collapse.classList.add('show');
            }
        });

        // Optional: Agar bahar click kare toh menu band ho jaye
        document.addEventListener('click', function(event) {
            const isClickInside = toggler.contains(event.target) || collapse.contains(event.target);
            if (!isClickInside && collapse.classList.contains('show')) {
                collapse.classList.remove('show');
            }
        });
    }
});
</script>

<?php if($error): ?>
<script>Swal.fire({ icon: 'error', title: 'Error', text: '<?php echo $error; ?>' });</script>
<?php endif; ?>

<?php if($success): ?>
<script>
Swal.fire({ icon: 'success', title: 'Success', text: '<?php echo $success; ?>' })
.then(() => { window.location.href = "login.php"; });
</script>
<?php endif; ?>

</body>
</html>