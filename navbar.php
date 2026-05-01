<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Home Service Platform</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background: #f8f9fa; }

        .clean-navbar {
            background: #f8f9fa !important;
            padding: 12px 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        /* Logo Style */
        .logo-box { background: #2d3436; color: #ffdd57; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 6px; font-weight: 800; font-size: 18px; }
        .logo-text { font-size: 22px; font-weight: 700; color: #2d3436; margin-left: 10px; text-decoration: none; }
        .logo-text span { color: #ffc107; }

        /* Nav Links Styling */
        .navbar-nav .nav-link {
            color: #2d3436 !important;
            font-weight: 600;
            font-size: 15px;
            margin: 0 5px;
            padding: 10px 20px !important;
            border-radius: 50px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(142, 205, 247, 0.1);
            color: #78b4f5 !important;
        }

        /* Active Link (Blue Blur Button) */
        .navbar-nav .nav-link.active-link {
            font-weight: 700;
            color: #70c4f5 !important;
            background: rgba(142, 205, 247, 0.3); /* Blur effect background */
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 15px rgba(142, 205, 247, 0.2);
        }

        /* Auth Buttons */
        .login-text { text-decoration: none; color: #2d3436; font-weight: 700; font-size: 15px; }
        .register-pill {
            text-decoration: none;
            background: #198af3;
            color: #8ccddf !important;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 14px;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(255, 193, 7, 0.2);
        }

        /* Mobile Adjustments */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: #fff;
                margin-top: 15px;
                padding: 20px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                text-align: center;
            }
            .navbar-nav .nav-link { margin: 8px 0; width: 100%; }
            .nav-auth { margin-top: 15px; flex-direction: column; gap: 15px !important; }
            .register-pill { width: 100%; display: block; }
        }

        /* Custom Toggler */
        .custom-toggler-icon {
            width: 30px; height: 30px;
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 32 32' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba(45, 52, 54, 1)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 8h24M4 16h24M4 24h24'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: center; display: inline-block;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top clean-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <div class="logo-box">S</div>
            <span class="logo-text">Smart<span>Home</span></span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" id="manualToggler">
            <span class="custom-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="cleanNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link gap-2" href="index">
                        <span class="material-symbols-outlined fs-5">home</span> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link gap-2" href="services">
                        <span class="material-symbols-outlined fs-5">build</span> Services
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link gap-2" href="about">
                        <span class="material-symbols-outlined fs-5">info</span> About Us
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link gap-2" href="help">
                        <span class="material-symbols-outlined fs-5">help</span> Help
                    </a>
                </li>
            </ul>

            <div class="nav-auth d-flex align-items-center gap-4">
                <a href="login" class="login-text">Login</a>
                <a href="register" class="register-pill">Register Now</a>
            </div>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Mobile Menu Toggler Logic
    const toggler = document.getElementById('manualToggler');
    const menu = document.getElementById('cleanNav');
    const bsCollapse = new bootstrap.Collapse(menu, { toggle: false });

    toggler.addEventListener('click', () => {
        menu.classList.contains('show') ? bsCollapse.hide() : bsCollapse.show();
    });

    // 2. Active Link Highlighting Logic
    const currentPath = window.location.pathname.split("/").pop();
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {
        const linkPath = link.getAttribute('href');
        if (currentPath === linkPath || (currentPath === "" && linkPath === "index")) {
            link.classList.add('active-link');
        }
    });
});
</script>

</body>
</html>