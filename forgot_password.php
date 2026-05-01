<?php
session_start();

/* 1. DATABASE CONNECTION */
$host = "localhost";
$user = "root";
$pass = "";
$db   = "smarthomeservice"; 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* 2. SECURITY CHECK */
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}


$deleted = false; // Flag set karein

if(isset($_GET['del'])){
    $id = $_GET['del'];
    $delete_query = mysqli_query($conn, "DELETE FROM user WHERE id='$id'");
    if($delete_query){
        $deleted = true; // Delete successful hone par true karein
    }
}


/* 4. FETCH DATA FOR STATS */
$res_providers = mysqli_query($conn, "SELECT * FROM user");
$total_providers = ($res_providers) ? mysqli_num_rows($res_providers) : 0;

$total_services = 0; 
$res_services = mysqli_query($conn, "SHOW TABLES LIKE 'services'"); 
if(mysqli_num_rows($res_services) > 0) {
    $s_count = mysqli_query($conn, "SELECT * FROM services");
    $total_services = mysqli_num_rows($s_count);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    :root { 
        --sidebar-bg: #1e293b; 
        --accent: #38bdf8; 
        --card-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --card-hover-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    body { background: #f1f5f9; font-family: 'Inter', sans-serif; overflow-x: hidden; }

    .main-wrapper { margin-left: 260px; padding: 30px; transition: 0.3s; }

    /* Modernized Stat Card */
    .stat-card { 
        border: none; 
        border-radius: 15px; 
        background: #ffffff;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease-in-out; 
        position: relative;
        overflow: hidden;
        border-left: 6px solid transparent;
    }

    .stat-card:hover { 
        transform: translateY(-8px); 
        box-shadow: var(--card-hover-shadow); 
    }

    /* Icon Styling */
    .icon-shape {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 22px;
        transition: 0.4s;
    }

    .stat-card:hover .icon-shape {
        transform: scale(1.1) rotate(5deg);
    }

    /* Action Link Styling */
    .card-footer-action {
        margin-top: 15px;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: 0.3s;
    }

    .stat-card:hover .card-footer-action i {
        transform: translateX(5px);
    }

    /* Custom Border Colors */
    .border-primary-v2 { border-left-color: #0d6efd; }
    .border-success-v2 { border-left-color: #198754; }
    .border-info-v2 { border-left-color: #0dcaf0; }

    .table-container { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
    .badge-service { background: #e0f2fe; color: #0369a1; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }

    .provider-link { text-decoration: none; color: #1e293b; font-weight: 600; }
    .provider-link:hover { color: var(--accent); text-decoration: underline; }

    #mobile-toggle { display: none; font-size: 24px; cursor: pointer; }

    @media (max-width: 992px) {
        .sidebar { left: -260px; }
        .sidebar.active { left: 0; }
        .main-wrapper { margin-left: 0; padding: 20px; }
        #mobile-toggle { display: block; }
    }
</style>
</head>
<body>
<?php include "sidebar.php";?>

    <div class="main-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="d-flex align-items-center">
                <i class="fas fa-bars me-3 text-dark" id="mobile-toggle"></i>
                <div>
                    <h3 class="fw-bold mb-0" style="color: #1e293b;">System Overview</h3>
                    <p class="text-muted mb-0 d-none d-sm-block">Hello, Admin!</p>
                </div>
            </div>
            <div class="bg-white p-2 px-4 rounded-pill shadow-sm border small fw-bold text-secondary">
                <i class="far fa-calendar-alt text-primary me-2"></i> <?php echo date('d M, Y'); ?>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-12 col-md-4">
                <a href="all_providers.php" style="text-decoration: none; color: inherit;">
                    <div class="card stat-card p-4 border-primary-v2">
                        <div class="d-flex align-items-center">
                            <div class="icon-shape bg-primary bg-opacity-10 text-primary me-4">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <p class="text-uppercase small fw-bold text-muted mb-1">Providers</p>
                                <h2 class="mb-0 fw-bold" style="color: #1e293b;"><?php echo $total_providers; ?></h2>
                            </div>
                        </div>
                        <div class="card-footer-action text-primary">
                            <span>VIEW ALL PROVIDERS</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-12 col-md-4">
                <a href="select_allservices.php" style="text-decoration: none; color: inherit;">
                    <div class="card stat-card p-4 border-success-v2">
                        <div class="d-flex align-items-center">
                            <div class="icon-shape bg-success bg-opacity-10 text-success me-4">
                                <i class="fas fa-tools"></i>
                            </div>
                            <div>
                                <p class="text-uppercase small fw-bold text-muted mb-1">Services</p>
                                <h2 class="mb-0 fw-bold" style="color: #1e293b;"><?php echo $total_services; ?></h2>
                            </div>
                        </div>
                        <div class="card-footer-action text-success">
                            <span>VIEW ALL SERVICES</span>
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-4">
                <div class="card stat-card p-4 border-info-v2">
                    <div class="d-flex align-items-center">
                        <div class="icon-shape bg-info bg-opacity-10 text-info me-4">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <p class="text-uppercase small fw-bold text-muted mb-1">System Status</p>
                            <h2 class="mb-0 fw-bold text-info">Live</h2>
                        </div>
                    </div>
                    <div class="card-footer-action text-info">
                        <span>SYSTEM HEALTH OK</span>
                        <i class="fas fa-signal"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-container">
            <h5 class="fw-bold mb-4"><i class="fas fa-list me-2"></i> Registered Providers</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="text-muted small text-uppercase">
                        <tr>
                            <th>ID</th><th>Name</th><th>Service</th><th>Status</th><th>Plan Expiry</th><th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($conn, "SELECT * FROM user ORDER BY id DESC LIMIT 5");
                        while($row = mysqli_fetch_assoc($q)) {
                        ?>
                        <tr>
                            <td class="fw-bold">#<?php echo $row['id']; ?></td>
                            <td>
                                <a href="service_provider.php?id=<?php echo $row['id']; ?>" class="provider-link">
                                    <?php echo $row['name']; ?>
                                </a>
                            </td>
                            <td><span class="badge-service"><?php echo $row['select_services']; ?></span></td>
                            
                            <td>
                                <?php if(($row['status'] ?? 1) == 1): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 rounded-pill" style="font-size: 11px;">Online</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 rounded-pill" style="font-size: 11px;">Offline</span>
                                <?php endif; ?>
                            </td>
                            <td>
    <?php 
    if(!empty($row['plan_expiry'])) {
        $expiry = $row['plan_expiry'];
        $today = date('Y-m-d');
        if($expiry < $today) {
            echo "<span class='text-danger fw-bold small'>Expired ($expiry)</span>";
        } else {
            echo "<span class='text-success small'>$expiry</span>";
        }
    } else {
        echo "<span class='text-muted small'>No Plan</span>";
    }
    ?>
</td>
<td class="text-center">
    <a href="javascript:void(0)" 
       onclick="confirmDelete(<?php echo $row['id']; ?>)" 
       class="btn btn-light btn-sm rounded-circle">
       <i class="fas fa-trash text-danger"></i>
    </a>
</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
// 1. Delete confirm karne ke liye popup
function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Agar user 'Yes' kare toh is URL par bhej do
            window.location.href = "dashboard.php?del=" + id;
        }
    })
}

// 2. Delete hone ke baad success message dikhane ke liye
<?php if($deleted): ?>
    Swal.fire(
        'Deleted!',
        'Provider has been deleted successfully.',
        'success'
    ).then(() => {
        // Alert band hone ke baad URL se ?del=id saaf karne ke liye
        window.location.href = "dashboard.php"; 
    });
<?php endif; ?>
</script>
</body>
</html>