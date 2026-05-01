<?php
session_start();

/* DATABASE CONNECTION */
$conn = mysqli_connect("localhost","root","","smarthomeservice");
if(!$conn){
    die("Database not connected");
}

$error = "";

if(isset($_POST['login'])){
    $password = $_POST['password'];

    if(!empty($_POST['email'])){
        $loginValue = mysqli_real_escape_string($conn,$_POST['email']);
        $sql = "SELECT * FROM user WHERE email='$loginValue'";
    }
    elseif(!empty($_POST['username'])){
        $loginValue = mysqli_real_escape_string($conn,$_POST['username']);
        $sql = "SELECT * FROM user WHERE name='$loginValue'";
    }
    else{
        $error = "Please enter Username or Email";
    }

    if($error==""){
        $result = mysqli_query($conn,$sql);

        if(mysqli_num_rows($result)==1){
            $row = mysqli_fetch_assoc($result);

            if(password_verify($password,$row['password'])){
                $_SESSION['user_name']  = $row['name'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['login_success'] = true; // Dashboard popup ke liye
                header("Location: dashboard.php");
                exit;
            }else{
                $error = "Invalid password";
            }
        }else{
            $error = "User not found";
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Professional Login | Smart Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fcfcfd;
            /* Subtle soft background blobs for professional look */
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(255, 221, 87, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(45, 52, 54, 0.05) 0%, transparent 40%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .login-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        /* --- THE PROFESSIONAL CARD --- */
        .login-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 24px;
            padding: 48px 40px;
            /* Thin elegant border and soft shadow */
            border: 1px solid #edf2f7;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.04), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            text-align: center;
        }

        .brand-icon {
            background: #1a1a1a;
            color: #ffc107;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 22px;
            font-weight: 800;
        }

        .login-card h2 {
            font-weight: 700;
            color: #111827;
            font-size: 28px;
            margin-bottom: 8px;
            letter-spacing: -0.025em;
        }

        .login-card p {
            color: #6b7280;
            font-size: 15px;
            margin-bottom: 32px;
        }

        /* Modern Tab Switch */
        .login-switch {
            display: flex;
            background: #f3f4f6;
            padding: 4px;
            border-radius: 12px;
            margin-bottom: 28px;
        }
        .login-switch button {
            flex: 1;
            padding: 10px;
            border: none;
            background: transparent;
            color: #4b5563;
            font-weight: 600;
            font-size: 14px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .login-switch .active {
            background: #ffffff;
            color: #111827;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        /* Clean Input Styling */
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }
        
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            z-index: 10;
            font-size: 16px;
        }

        .form-control {
            background: #ffffff !important;
            border: 1.5px solid #e5e7eb !important;
            padding: 14px 16px 14px 44px !important;
            border-radius: 12px !important;
            color: #111827;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.2s ease;
        }
        
        .form-control:focus {
            border-color: #111827 !important;
            box-shadow: 0 0 0 4px rgba(17, 24, 39, 0.05) !important;
        }

        /* --- THE NEW VISIBLE BUTTON --- */
        .btn-login-premium {
            background: linear-gradient(135deg, #6fd1f8 0%, #1f70cc 100%);
            color: white !important;
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
            display: block; /* Force Visibility */
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
        }

        .btn-login-premium:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(79, 70, 229, 0.4);
            filter: brightness(1.1);
        }

        .login-switch {
            display: flex;
            background: #f1f5f9;
            padding: 5px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .login-switch button {
            flex: 1;
            padding: 8px;
            border: none;
            background: transparent;
            font-weight: 600;
            color: #64748b;
            border-radius: 8px;
        }

        .login-switch .active {
            background: white;
            color: #1e293b;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
    /* Input Focus Border - Taaki user ko pata chale kahan type kar raha hai */
    .form-control:focus {
        border-color: #ffc107 !important;
        box-shadow: 0 0 0 4px rgba(255, 193, 7, 0.15) !important;
    }

    /* Card Shadow thodi dark ki hai taaki white background par uth kar dikhe */
    .login-card {
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        border: 1.5px solid #e5e7eb;
    }

        .alert {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            border-radius: 12px;
            color: #991b1b;
            font-weight: 500;
            font-size: 14px;
            padding: 12px;
        }

        .footer-link {
            margin-top: 24px;
            font-size: 14px;
            color: #6b7280;
        }
        .footer-link a {
            color: #111827;
            text-decoration: none;
            font-weight: 600;
        }
        .footer-link a:hover {
            text-decoration: underline;
        }
        .input-group-text {
    background-color: #f8fafc !important;
    border-color: #f1f5f9 !important;
}
.form-control:focus + .input-group-text {
    border-color: #1f70cc !important;
}
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="login-wrapper">
    <div class="login-card">
        <div class="brand-icon">S</div>
        
        <h2>Welcome back</h2>
        <p>Please enter your details to sign in.</p>

        <?php if($error != ""){ ?>
            <div class="alert text-center mb-4"><?php echo $error; ?></div>
        <?php } ?>

        <div class="login-switch">
            <button type="button" class="active" id="usernameBtn">Username</button>
            <button type="button" id="emailBtn">Email</button>
        </div>

        <form method="POST">
            <div id="usernameField" class="input-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="username" class="form-control" placeholder="Username">
            </div>

            <div id="emailField" class="input-group d-none">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" name="email" class="form-control" placeholder="Email address">
            </div>

             <div class="input-group mb-2 position-relative">
    <i class="fas fa-lock input-icon"></i>
    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required style="padding-right: 40px;">
    
    <span id="togglePassword" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; z-index: 10; color: #64748b;">
        <i class="fas fa-eye-slash" id="eyeIcon"></i>
    </span>
</div>
<div class="text-end mb-3">
    <a href="forgot_password.php" style="font-size: 13px; color: #6b7280; text-decoration: none; font-weight: 600;">Forgot Password?</a>
</div>

          <button type="submit" name="login" class="btn-login-premium">
                Login to Account <i class="fas fa-arrow-right ms-2"></i>
            </button>
            <div class="footer-link">
                Don't have an account? <a href="register.php">Create one</a>
            </div>
        </form>
    </div>
</div>

<?php include "footer.php"; ?>

<script>
    const uBtn = document.getElementById('usernameBtn'), eBtn = document.getElementById('emailBtn');
    const uField = document.getElementById('usernameField'), eField = document.getElementById('emailField');

    uBtn.onclick = () => {
        uBtn.classList.add('active'); eBtn.classList.remove('active');
        uField.classList.remove('d-none'); eField.classList.add('d-none');
    }
    eBtn.onclick = () => {
        eBtn.classList.add('active'); uBtn.classList.remove('active');
        eField.classList.remove('d-none'); uField.classList.add('d-none');
    }
</script>
<?php if(!empty($error)): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // PHP ka error message Javascript variable mein lena
        let errorMsg = "<?php echo $error; ?>";
        
        // Agar Invalid Password ka error hai
        if(errorMsg === "Invalid password") {
            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: 'Aapka password galat hai! Kripya dobara try karein.',
                confirmButtonColor: '#1f70cc',
                background: '#fff',
                confirmButtonText: 'OK'
            });
        } 
        else if(errorMsg === "User not found") {
    Swal.fire({
        icon: 'warning',
        title: 'Account Nahi Mila!',
        text: 'Hume is email/username se koi account nahi mila. Kya aapne sahi details dali hain?',
        showCancelButton: true,
        confirmButtonColor: '#1f70cc',
        cancelButtonColor: '#6e7881',
        confirmButtonText: '<i class="fa fa-user-plus"></i> Naya Account Banayein',
        cancelButtonText: 'Dobara Try Karein',
        footer: '<span style="color:#666">Pehli baar aaye hain? Register karein.</span>',
        background: '#fff',
        customClass: {
            title: 'fw-bold text-dark',
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "register.php"; // Aapka register page ka link
        }
    });
}
        // Agar koi aur error ho (jaise "Please enter Username or Email")
        else {
            Swal.fire({
                icon: 'info',
                title: 'Dhyan dein',
                text: errorMsg,
                confirmButtonColor: '#1f70cc'
            });
        }
    });
</script>
<?php endif; ?>
<script>
    const togglePassword = document.querySelector('#togglePassword');
    const passwordField = document.querySelector('#password');
    const eyeIcon = document.querySelector('#eyeIcon');

    togglePassword.addEventListener('click', function () {
        // Check karein ki abhi password dikh raha hai ya nahi
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        
        // Icon change karne ka logic
        this.classList.toggle('active'); // Optional styling ke liye
        if (type === 'password') {
            eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
</script>
</body>
</html>