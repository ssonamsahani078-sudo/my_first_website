<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "smarthomeservice");

// Security Check
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

// Plan Save Logic
if(isset($_POST['save_plan'])){
    $name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $price = $_POST['p_price'];
    $days = $_POST['p_days'];
    $desc = mysqli_real_escape_string($conn, $_POST['p_desc']); 
    
    $sql = "INSERT INTO plans (plan_name, plan_price, plan_duration, plan_description) VALUES ('$name', '$price', '$days', '$desc')";
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Premium Plan Added!'); window.location.href='add_plan.php';</script>";
    }
}

// Delete Logic
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM plans WHERE id='$id'");
    header("Location: add_plan.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root { 
            --sidebar-bg: #1e293b; 
            --accent: #38bdf8; 
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
        }
        body { background: #f0f2f5; font-family: 'Inter', sans-serif; overflow-x: hidden; }
       
        /* Main Wrapper - Responsive Fix */
        .main-wrapper { margin-left: 260px; padding: 0; transition: all 0.3s; width: calc(100% - 260px); }
        
        /* Premium Header */
        .admin-header { background: var(--primary-gradient); color: white; padding: 40px 30px; border-radius: 0 0 30px 30px; margin-bottom: 30px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        
        /* Glass Cards */
        .glass-card { background: white; border-radius: 20px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; }
        .form-label { font-weight: 600; color: #444; font-size: 0.9rem; }
        .form-control, .form-select { border-radius: 10px; padding: 10px; border: 1px solid #e0e0e0; }
        
        .btn-create { background: var(--primary-gradient); border: none; color: white; font-weight: bold; border-radius: 12px; padding: 12px; transition: 0.3s; }
        .btn-create:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); color: white; }
        
        .badge-price { background: #e7f1ff; color: #0d6efd; padding: 8px 15px; border-radius: 50px; font-weight: 700; }

        /* Mobile View Improvements */
        @media (max-width: 992px) {
            .sidebar { left: -260px; } /* Hide sidebar by default on mobile */
            .sidebar.active { left: 0; }
            .main-wrapper { margin-left: 0; width: 100%; }
            .mobile-toggle { display: block !important; }
        }
        .mobile-toggle { display: none; background: rgba(255,255,255,0.2); border: none; color: white; padding: 8px 15px; border-radius: 8px; }
    </style>
</head>
<body>

   <?php include "sidebar.php";?>

    <div class="main-wrapper">
        <div class="admin-header">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <button class="mobile-toggle me-3" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                    <div>
                        <h2 class="fw-bold mb-0 fs-4 fs-md-2">Subscription Management</h2>
                        <p class="mb-0 opacity-75 d-none d-sm-block">Create and manage premium membership tiers</p>
                    </div>
                </div>
                <div class="text-end d-none d-md-block">
                    <span class="badge bg-white text-dark p-2 px-3 rounded-pill shadow-sm">
                        <i class="far fa-calendar-alt text-primary me-2"></i> <?php echo date('d M, Y'); ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="container-fluid px-3 px-md-4">
            <div class="row">
                <div class="col-lg-5 col-md-12 mb-4">
                    <div class="card glass-card p-4">
                        <h4 class="mb-4 fw-bold text-dark"><i class="fas fa-magic text-primary me-2"></i> Create Plan</h4>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Plan Display Name</label>
                                <select name="p_name" class="form-select shadow-sm" required>
                                    <option value="Basic Saver">Basic Saver</option>
                                    <option value="Standard Professional">Standard Professional</option>
                                    <option value="Premium Diamond">Premium Diamond</option>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Price (₹)</label>
                                    <input type="number" name="p_price" class="form-control shadow-sm" placeholder="e.g. 499" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label">Validity (Days)</label>
                                    <input type="number" name="p_days" class="form-control shadow-sm" placeholder="30" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Key Features</label>
                                <textarea name="p_desc" class="form-control shadow-sm" rows="3" placeholder="Top Listing, Verified Badge..."></textarea>
                            </div>
                            <button type="submit" name="save_plan" class="btn btn-create w-100 shadow">
                                <i class="fas fa-rocket me-2"></i> Launch Plan Now
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-7 col-md-12">
                    <div class="card glass-card p-4">
                        <h4 class="mb-4 fw-bold text-dark"><i class="fas fa-layer-group text-primary me-2"></i> Active Plans</h4>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr class="text-uppercase small fw-bold">
                                        <th>Details</th>
                                        <th>Pricing</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $res = mysqli_query($conn, "SELECT * FROM plans ORDER BY id DESC");
                                    while($row = mysqli_fetch_assoc($res)){
                                        echo "<tr>
                                            <td>
                                                <div class='fw-bold text-dark'>{$row['plan_name']}</div>
                                                <div class='small text-muted'><i class='far fa-clock me-1'></i> {$row['plan_duration']} Days</div>
                                            </td>
                                            <td><span class='badge-price'>₹" . number_format($row['plan_price']) . "</span></td>
                                            <td class='text-center'>
                                                <a href='?delete={$row['id']}' class='btn btn-outline-danger btn-sm rounded-circle' onclick='return confirm(\"Plan delete karein?\")'>
                                                    <i class='fas fa-trash'></i>
                                                </a>
                                            </td>
                                        </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }
    </script>

</body>
</html>