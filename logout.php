<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "smarthomeservice");
if (!$conn) { die("Database connection failed"); }

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        // Naye hashed password aur purane simple password dono ke liye check
        if (password_verify($password, $row['password']) || $password == $row['password']) {
            $_SESSION['admin'] = $username;
            header("Location: dashboard.php");
            exit();
        } else { $error = "Invalid Password"; }
    } else { $error = "Invalid Username"; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Portal | Smart Home Service</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-color: #2563eb; /* Professional Royal Blue */
        --bg-light: #f8fafc;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
    }

    body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: var(--bg-light);
        font-family: 'Inter', sans-serif;
        margin: 0;
    }

    .login-container {
        width: 100%;
        max-width: 400px;
        padding: 20px;
        border-radius: 20px;
    }

    .login-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .brand-section {
        text-align: center;
        margin-bottom: 32px;
    }

    .brand-logo {
        width: 48px;
        height: 48px;
        background: var(--primary-color);
        color: white;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.25rem;
        margin-bottom: 16px;
    }

    .login-card h4 {
        color: var(--text-dark);
        font-weight: 700;
        font-size: 1.5rem;
        letter-spacing: -0.025em;
        margin-bottom: 8px;
    }

    .subtitle {
        color: var(--text-muted);
        font-size: 0.925rem;
    }

    .form-label {
        color: var(--text-dark);
        font-weight: 500;
        font-size: 0.875rem;
        margin-bottom: 6px;
    }

    .form-control {
        background: #fff;
        border: 1px solid var(--border-color);
        color: var(--text-dark);
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        outline: none;
    }

    .forgot-link {
        color: var(--primary-color);
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .forgot-link:hover {
        text-decoration: underline;
    }

    .btn-submit {
        background: var(--primary-color);
        color: white;
        border: none;
        padding: 12px;
        font-weight: 600;
        border-radius: 8px;
        width: 100%;
        margin-top: 8px;
        font-size: 0.95rem;
        transition: background 0.2s;
    }

    .btn-submit:hover {
        background: #1d4ed8;
    }

    .alert-custom {
        background: #fef2f2;
        border: 1px solid #fee2e2;
        color: #b91c1c;
        padding: 10px;
        border-radius: 8px;
        font-size: 0.875rem;
        margin-bottom: 20px;
        font-weight: 500;
    }

    .footer-note {
        margin-top: 24px;
        text-align: center;
        font-size: 0.825rem;
        color: var(--text-muted);
    }
</style>
</head>

<body>

<div class="login-container">
    <div class="login-card">
        <div class="brand-section">
            <div class="brand-logo">SH</div>
            <h4>Admin Login</h4>
            <p class="subtitle">Secure access for Smart Home Admin</p>
        </div>

        <?php if(isset($error)) { ?>
            <div class="alert-custom text-center">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label class="form-label">Password</label>
                    <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
                </div>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" name="login" class="btn-submit">
                Sign In
            </button>
        </form>
    </div>
    <div class="footer-note">
        Protected by Smart Home Security &copy; 2026
    </div>
</div>

</body>
</html>