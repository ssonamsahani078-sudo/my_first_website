<?php
include "navbar.php";

// Database connection
$conn = mysqli_connect("localhost", "root", "", "smarthomeservice");
if (!$conn) {
    die("Database connection error: " . mysqli_connect_error());
}

// 1. Saari services jo hum offer karte hain (Fixed List)
$all_services = [
    "Electrician", "AC Repair", "Plumbing", "Home Cleaning", 
    "Home Improvement", "Cooking", "Pest Control", 
    "Gardening", "Smart Security"
];

// --- ADDED LOGIC START ---
// Hum check kar rahe hain ki kya URL mein 'category' bheja gaya hai (Home page se)
$default_service = "";
if (isset($_GET['category'])) {
    $default_service = mysqli_real_escape_string($conn, $_GET['category']);
}
// Agar user ne form submit kiya hai, toh POST wala priority lega
if (isset($_POST['selected_service'])) {
    $default_service = mysqli_real_escape_string($conn, $_POST['selected_service']);
}
// --- ADDED LOGIC END ---
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Services - SmartHome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        body { 
            background-color: #f4f7f6; 
            font-family: 'Outfit', sans-serif; 
        }
        
        /* Search Box Design */
        .search-box {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 30px;
            margin-top: -50px;
        }

        .header-bg {
            background: linear-gradient(135deg, #31579c 0%, #0f2027 100%);
            padding: 100px 0 80px;
            color: white;
            text-align: center;
        }

        /* Card Design */
        .provider-card {
            border: none;
            border-radius: 25px;
            transition: all 0.3s ease;
            background: #fff;
            overflow: hidden;
        }
        .provider-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
        }

        .profile-pic {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 50%; /* Perfect Circle */
            border: 4px solid #ffdd57;
            padding: 3px;
            background: #fff;
        }

        .btn-call {
            background: #28a745;
            color: white;
            border-radius: 12px;
            font-weight: 700;
            padding: 10px;
            border: none;
            transition: 0.3s;
        }
        .btn-call:hover {
            background: #2b22ac;
            color: white;
            transform: scale(1.02);
        }

        .service-badge {
            background: #fff3cd;
            color: #856404;
            font-size: 0.75rem;
            padding: 5px 15px;
            border-radius: 50px;
            font-weight: 600;
        }

        .empty-state {
            padding: 60px 20px;
            text-align: center;
        }
        .empty-state img {
            width: 120px;
            opacity: 0.5;
            margin-bottom: 20px;
        }
        
    </style>
</head>
<body>

<div class="header-bg">
    <div class="container">
        <h1 class="fw-800">Our Experts, Your Peace of Mind</h1>
        <p class="opacity-75">Select a category to find the best professionals near you.</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="search-box mb-5">
                <form method="POST">
                    <div class="row g-2">
                        <div class="col-8">
                            <select name="selected_service" class="form-select form-select-lg" style="border-radius: 12px;" required>
                                <option value="">-- Choose Category --</option>
                                <?php foreach($all_services as $service) { ?>
                                    <option value="<?= $service ?>" <?= ($default_service == $service) ? 'selected' : '' ?>>
                                        <?= $service ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-4">
                            <button type="submit" name="search" class="btn btn-warning btn-lg w-100 fw-bold" style="border-radius: 12px; background:#ffdd57;">Find</button>
                        </div>
                    </div>
                </form>
                
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
    <?php
    // Ab hum check karenge ki ya toh button click hua ho YA URL mein category aayi ho
    if(isset($_POST['search']) || !empty($default_service)){
        $service_name = $default_service;
        
        $query = "SELECT * FROM user WHERE select_services='$service_name'";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0){
            while($provider = mysqli_fetch_assoc($result)){
                $photo = !empty($provider['profile_image']) ? $provider['profile_image'] : 'default.png';
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                    <div class="card provider-card shadow-sm h-100 p-3">
                        <div class="card-body d-flex flex-column align-items-center text-center">
                            <img src="uploads/images/<?= $photo ?>" class="profile-pic shadow-sm mb-3">
                            
                            <span class="service-badge mb-2"><?= $provider['select_services'] ?></span>
                            <h5 class="fw-bold mb-1"><?= $provider['name'] ?></h5>
                            
                            <p class="text-muted small mb-4">
                                📍 <?= !empty($provider['address']) ? $provider['address'] : 'No Location Set' ?>
                            </p>
                            <a href="service_provider.php?id=<?= $provider['id'] ?>" class="btn btn-call w-100 mt-auto">
                                📞 View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '
            <div class="col-12">
                <div class="empty-state">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="No data">
                    <h3 class="text-muted fw-bold">No registered providers found</h3>
                    <p class="text-secondary">Sorry! Abhi <b>'.$service_name.'</b> ke liye koi provider available nahi hai.<br>Kripya dusri category try karein.</p>
                </div>
            </div>';
        }
    } else {
        echo '<div class="col-12 text-center text-muted py-5"><h4>Please select a service category to find providers.</h4></div>';
    }
    ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
include "footer.php";
?>