<?php
session_start();
/* 1. DATABASE CONNECTION */
$host = "localhost"; $user = "root"; $pass = ""; $db = "smarthomeservice"; 
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

/* 2. SECURITY CHECK */
if(!isset($_SESSION['admin'])){ header("Location: index.php"); exit(); }

/* 3. DELETE LOGIC */
$deleted = false;
if(isset($_GET['del_id'])){
    $id = $_GET['del_id'];
    if(mysqli_query($conn, "DELETE FROM services WHERE id='$id'")){
        $deleted = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services | Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #1e293b; }
        
        /* Layout Adjustments */
        .main-wrapper { margin-left: 260px; padding: 30px; transition: 0.3s ease; min-height: 100vh; }

        /* Mobile Header */
        .mobile-header { display: none; background: #0f172a; padding: 15px 20px; position: fixed; top: 0; width: 100%; z-index: 100; justify-content: space-between; align-items: center; }

        @media (max-width: 1024px) {
            .main-wrapper { margin-left: 0; padding-top: 85px; padding-left: 15px; padding-right: 15px; }
            .mobile-header { display: flex; }
        }

        /* Sharp Card Design */
        .sharp-card { 
            background: #ffffff; 
            border-radius: 14px; 
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }
        .sharp-card:hover { 
            border-color: #38bdf8;
            transform: translateY(-4px);
            box-shadow: 0 12px 20px -10px rgba(0, 0, 0, 0.05);
        }
        .icon-box {
            width: 42px; height: 42px;
            background: #f1f5f9;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #475569; transition: 0.3s;
        }
        .sharp-card:hover .icon-box { background: #38bdf8; color: white; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
</head>
<body>

    <header class="mobile-header shadow-md">
        <button onclick="toggleSidebar()" class="text-white text-xl"><i class="fas fa-bars-staggered"></i></button>
        <h2 class="text-white font-bold text-sm tracking-tighter uppercase">Service Manager</h2>
        <a href="dashboard.php" class="text-white opacity-80"><i class="fas fa-circle-arrow-left text-xl"></i></a>
    </header>

    <?php include "sidebar.php"; ?>

    <div class="main-wrapper">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div class="flex items-center gap-4">
                <a href="dashboard.php" class="hidden md:flex h-10 w-10 bg-white border border-slate-200 rounded-xl items-center justify-center text-slate-500 hover:text-blue-500 hover:border-blue-200 transition-all shadow-sm">
                    <i class="fas fa-chevron-left text-sm"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manage Services</h1>
                    <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider mt-0.5">Control your active service listings</p>
                </div>
            </div>
            
            <div class="bg-blue-50 border border-blue-100 px-4 py-2 rounded-xl hidden md:block">
                <span class="text-[10px] font-bold text-blue-400 uppercase block leading-none">Current Date</span>
                <span class="text-sm font-bold text-blue-700"><?php echo date('D, d M Y'); ?></span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM services ORDER BY id DESC");
            if(mysqli_num_rows($query) > 0) {
                while($row = mysqli_fetch_assoc($query)) {
                    $name = $row['sname'] ?? $row['service_name'] ?? "Unknown Service";
                    $price = $row['price'] ?? $row['s_price'] ?? "0";
                    $id = $row['id'];
            ?>
            
            <div class="sharp-card p-5 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-5">
                        <div class="icon-box">
                            <i class="fas fa-toolbox text-lg"></i>
                        </div>
                        <span class="px-2 py-1 bg-slate-100 text-[9px] font-black text-slate-500 rounded-md">ID #<?php echo $id; ?></span>
                    </div>

                    <h3 class="text-sm font-bold text-slate-800 mb-1 truncate uppercase tracking-tight"><?php echo $name; ?></h3>
                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                        <span class="text-[10px] font-bold text-emerald-600 uppercase">Available</span>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                    <div>
                        <span class="text-[9px] font-bold text-slate-400 uppercase block">Standard Price</span>
                        <span class="text-xl font-extrabold text-slate-900">₹<?php echo $price; ?></span>
                    </div>
                    
                    <button onclick="confirmDelete(<?php echo $id; ?>)" 
                       class="w-10 h-10 border border-red-50 text-red-500 rounded-xl flex items-center justify-center hover:bg-red-500 hover:text-white transition-all shadow-sm">
                        <i class="fas fa-trash-alt text-sm"></i>
                    </button>
                </div>
            </div>

            <?php 
                }
            } else {
                echo "<div class='col-span-full py-24 text-center border-2 border-dashed border-slate-200 rounded-3xl text-slate-400 font-bold uppercase tracking-widest text-xs'>No Services Found</div>";
            }
            ?>
        </div>
    </div>

    <script>
        // Sidebar toggle logic (agar apke sidebar.php me mobile logic hai)
        function toggleSidebar() {
            const sb = document.getElementById('sidebar'); // Check if your sidebar has this ID
            if(sb) sb.classList.toggle('active');
        }

        // SweetAlert Delete Confirmation
        function confirmDelete(id) {
            Swal.fire({
                title: 'Confirm Delete?',
                text: "Kya aap sach me ye service hatana chahte hain?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                borderRadius: '15px'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "select_allservices.php?del_id=" + id;
                }
            })
        }

        // Success Alert
        <?php if($deleted): ?>
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'Service list se remove ho gayi hai.',
                timer: 1800,
                showConfirmButton: false,
                borderRadius: '15px'
            }).then(() => {
                window.location.href = "select_allservices.php";
            });
        <?php endif; ?>
    </script>

</body>
</html>