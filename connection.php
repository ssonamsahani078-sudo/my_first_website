<?php
session_start();
// Database connection
$conn = mysqli_connect("localhost", "root", "", "smarthomeservice");

if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Providers Directory | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    
  <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            --glass-bg: rgba(255, 255, 255, 0.7);
        }
        body { 
            background: #f3f4f6; 
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 20px 20px;
            font-family: 'Outfit', sans-serif; 
            overflow-x: hidden;
        }

        /* SIDEBAR STYLING */
        .sidebar { 
            width: 260px; height: 100vh; background: #1e293b; color: white; 
            position: fixed; left: 0; top: 0; z-index: 2000; 
            transition: 0.3s ease;
        }
        .nav-link { color: #94a3b8; padding: 12px 25px; display: block; text-decoration: none; transition: 0.3s; border-left: 4px solid transparent; }
        .nav-link:hover, .nav-link.active { background: #334155; color: white; border-left: 4px solid #38bdf8; }
        .main-wrapper { margin-left: 260px; padding: 40px; transition: 0.3s ease; }

        /* MOBILE TOGGLE & CLOSE BUTTON */
        .menu-btn {
            display: none; position: fixed; top: 20px; left: 20px; 
            z-index: 1500; background: #1e293b; color: white; 
            border: none; padding: 10px 15px; border-radius: 8px;
        }
        .close-sidebar {
            display: none; position: absolute; top: 20px; right: 20px;
            font-size: 20px; cursor: pointer; color: #94a3b8;
        }

        /* OVERLAY */
        .sidebar-overlay {
            display: none; position: fixed; top: 0; left: 0; 
            width: 100%; height: 100%; background: rgba(0,0,0,0.5); 
            z-index: 1900; backdrop-filter: blur(3px);
        }

        /* RESPONSIVE LOGIC */
        @media (max-width: 992px) {
            .sidebar { left: -260px; }
            .sidebar.active { left: 0; }
            .main-wrapper { margin-left: 0; padding: 80px 20px 20px 20px; }
            .menu-btn, .close-sidebar { display: block; }
            .sidebar-overlay.active { display: block; }
        }

        /* YOUR REMAINING STYLES (NO CHANGES) */
        .glass-header {
            background: var(--glass-bg); backdrop-filter: blur(10px);
            border-radius: 20px; padding: 25px; border: 1px solid white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 40px;
        }
        .premium-card {
            background: white; border-radius: 24px; border: none;
            position: relative; transition: all 0.4s ease;
            box-shadow: 0 10px 20px rgba(0,0,0,0.02); overflow: hidden; height: 100%;
        }
        .premium-card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 30px 60px rgba(0,0,0,0.1); }
        .card-accent { height: 8px; background: var(--primary-gradient); }
        .avatar-circle {
            width: 85px; height: 85px; background: #f8fafc; border-radius: 50%;
            margin: 30px auto 15px; display: flex; align-items: center; justify-content: center;
            border: 4px solid #f1f5f9; color: #6366f1; font-size: 30px; transition: 0.3s;
        }
        .service-tag {
            background: #eef2ff; color: #4338ca; font-size: 10px; font-weight: 800;
            text-transform: uppercase; padding: 5px 15px; border-radius: 50px;
            letter-spacing: 1px; margin-bottom: 10px; display: inline-block;
        }
        .contact-pill {
            background: #f8fafc; border-radius: 12px; padding: 10px; margin-bottom: 8px;
            font-size: 13px; color: #475569; display: flex; align-items: center; transition: 0.3s;
        }
        .contact-pill i { width: 30px; color: #6366f1; }
        .btn-action {
            background: #1e293b; color: white; border: none; border-radius: 15px; padding: 12px;
            font-weight: 600; width: 100%; margin-top: 15px; transition: 0.3s;
            display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none;
        }
        
        /* BACK BUTTON STYLE */
        .btn-back {
            background: #f1f5f9; color: #475569; border: none; border-radius: 12px; 
            padding: 8px 18px; font-weight: 600; text-decoration: none; transition: 0.3s;
            display: inline-flex; align-items: center; gap: 8px; margin-bottom: 15px;
        }
        .btn-back:hover { background: #e2e8f0; color: #1e293b; }
    </style>
</head>
<body>
<?php include "sidebar.php";?>

    <div class="main-wrapper">
        <div class="container-fluid">
            <a href="dashboard.php" class="btn-back">
               <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>

            <div class="glass-header d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="text-center text-md-start">
                    <h1 class="fw-800 mb-0" style="color: #1e293b; letter-spacing: -1px;">Providers <span style="color: #6366f1;">Directory</span></h1>
                    <p class="text-muted small mb-0 mt-1">Manage your verified service partners</p>
                </div>
                <div class="text-center text-md-end mt-3 mt-md-0">
                    <div class="fw-600 text-muted mb-1">Live Status</div>
                    <h5 class="mb-0">
                        <?php 
                            $active_c = mysqli_query($conn, "SELECT COUNT(*) as t FROM user WHERE status=1");
                            $busy_c = mysqli_query($conn, "SELECT COUNT(*) as t FROM user WHERE status=0");
                            $active_count = mysqli_fetch_assoc($active_c)['t'];
                            $busy_count = mysqli_fetch_assoc($busy_c)['t'];
                            echo '<span class="text-success">' . $active_count . ' Active</span>';
                            echo ' / <span class="text-danger">' . $busy_count . ' Busy</span>';
                        ?>
                    </h5>
                </div>
            </div>

            <div class="row g-4">
                <?php
                $q = mysqli_query($conn, "SELECT * FROM user ORDER BY id DESC");
                while($row = mysqli_fetch_assoc($q)) {
                ?>
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="premium-card">
                        <div class="card-accent"></div>
                        <div class="avatar-circle">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="card-body px-4 pb-4 pt-0 text-center">
                            <div class="service-tag"><?php echo $row['select_services']; ?></div>
                            
                            <div class="mb-2">
                                <?php if($row['status'] == 1): ?>
                                    <span class="badge bg-success-subtle text-success status-badge">● Online</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger status-badge">● Offline</span>
                                <?php endif; ?>
                            </div>

                            <h4 class="fw-800 mb-1" style="color: #1e293b;"><?php echo $row['name']; ?></h4>
                            <p class="small text-muted mb-4"><i class="fas fa-check-circle text-success me-1"></i> Verified Partner</p>
                            
                            <div class="contact-pill"><i class="far fa-envelope"></i><span><?php echo $row['email']; ?></span></div>
                            <div class="contact-pill"><i class="fas fa-phone-alt"></i><span><?php echo $row['mobile']; ?></span></div>

                            <a href="../service_provider.php?id=<?php echo $row['id']; ?>" class="btn-action">
                                View Profile <i class="fas fa-chevron-right small"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('overlay').classList.toggle('active');
        }
    </script>

</body>
</html>