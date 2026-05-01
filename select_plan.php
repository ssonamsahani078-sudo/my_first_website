<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "smarthomeservice");

if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit;
}
$u_email = $_SESSION['user_email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Premium Plan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        /* Modern Typography */
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

        :root {
            --primary-blue: #2563eb;
            --dark-navy: #0f172a;
            --light-slate: #f8fafc;
            --border-color: #e2e8f0;
        }

        body { 
            background: var(--light-slate); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: var(--dark-navy);
        }
        
        /* Professional Header */
        .hero-section {
            background: var(--dark-navy);
            background-image: radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.15) 0, transparent 50%), 
                              radial-gradient(at 50% 0%, rgba(124, 58, 237, 0.1) 0, transparent 50%);
            color: white;
            padding: 80px 0 140px;
            border-radius: 0 0 40px 40px;
        }

        /* Card Professional Styling */
        .plan-card {
            border: 1px solid var(--border-color);
            border-radius: 24px;
            transition: all 0.3s ease;
            background: #ffffff;
            position: relative;
            margin-top: -80px; /* Modern overlap */
            display: flex;
            flex-direction: column;
        }

        .plan-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08) !important;
            border-color: var(--primary-blue);
        }

        /* Recommended Highlight */
        .plan-card.recommended {
            border: 2px solid var(--primary-blue);
            transform: scale(1.03);
            z-index: 10;
        }

        .recommended:hover {
            transform: translateY(-10px) scale(1.03);
        }
        
        .popular-badge {
            position: absolute;
            top: -16px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--primary-blue);
            color: #fff;
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .price-tag { 
            font-size: 3.2rem; 
            font-weight: 800; 
            color: var(--dark-navy);
            margin: 10px 0;
            letter-spacing: -1px;
        }
        .price-tag small { 
            font-size: 1.2rem; 
            color: #64748b; 
            font-weight: 600;
        }

        .duration-text {
            color: var(--primary-blue);
            font-weight: 700;
            font-size: 0.9rem;
            background: rgba(37, 99, 235, 0.08);
            padding: 4px 12px;
            border-radius: 8px;
            display: inline-block;
        }

        .features-list {
            margin: 30px 0;
            padding: 0;
        }

        .features-list li {
            padding: 12px 0;
            color: #475569;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            border: none !important;
        }

        .features-list li i {
            color: #10b981; /* Success Green */
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .btn-select {
            background: var(--primary-blue);
            border: none;
            color: white;
            border-radius: 14px;
            padding: 16px;
            font-weight: 700;
            font-size: 1rem;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        .btn-select:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.3);
            color: white;
        }

        .back-link {
            color: #64748b;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }
        .back-link:hover { color: var(--primary-blue); }

        /* Responsive */
        @media (max-width: 991px) {
            .plan-card { margin-top: 20px; }
            .plan-card.recommended { transform: scale(1); }
        }
    </style>
</head>
<body>

<div class="hero-section text-center shadow">
    <div class="container">
        <h1 class="display-4 fw-bold">Flexible Pricing Plans</h1>
        <p class="lead opacity-75">Choose a plan that fits your business needs perfectly.</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center g-4">
        
        <?php
        $query = "SELECT * FROM plans";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $count = 0;
            while ($plan = mysqli_fetch_assoc($result)) {
                $count++;
                // Maan lo agar duration 90 ya 365 hai toh use recommended dikhayein
                $isRecommended = ($count == 2); 
        ?>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card plan-card shadow-sm h-100 p-3 <?php echo $isRecommended ? 'recommended' : ''; ?>">
                <?php if($isRecommended) echo '<div class="popular-badge">Most Popular</div>'; ?>
                
                <div class="card-body p-4 text-center d-flex flex-column">
                    <h4 class="text-secondary fw-bold text-uppercase mb-2" style="font-size: 0.9rem; letter-spacing: 1px;">
                        <?php echo $plan['plan_name']; ?>
                    </h4>
                    
                    <div class="price-tag">
                        <small>₹</small><?php echo number_format($plan['plan_price']); ?>
                    </div>

                    <div class="mb-4">
                        <span class="duration-text">
                            <i class="far fa-calendar-check me-1"></i> 
                            <?php 
                                if($plan['plan_duration'] >= 365) echo "Yearly Plan";
                                elseif($plan['plan_duration'] >= 90) echo "Quarterly Plan";
                                else echo "Monthly Plan";
                            ?> (<?php echo $plan['plan_duration']; ?> Days)
                        </span>
                    </div>
                    
                    <ul class="list-unstyled features-list mb-5 text-start flex-grow-1">
                        <li><i class="fas fa-check-circle"></i> Instant Profile Online</li>
                        <li><i class="fas fa-check-circle"></i> Featured in Search Results</li>
                        <li><i class="fas fa-check-circle"></i> 0% Commission on Leads</li>
                        <li><i class="fas fa-check-circle"></i> Priority WhatsApp Support</li>
                        <?php if($plan['plan_duration'] >= 90): ?>
                            <li><i class="fas fa-check-circle"></i> Advanced Dashboard</li>
                        <?php endif; ?>
                    </ul>

                    <form action="activate_plan.php" method="POST">
                        <input type="hidden" name="plan_days" value="<?php echo $plan['plan_duration']; ?>">
                        <button type="submit" class="btn btn-select w-100">
                            Get Started Now <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php 
            }
        } else {
            echo "<div class='alert alert-info border-0 rounded-4 shadow-sm text-center mt-5 w-100'>No plans found.</div>";
        }
        ?>

    </div>
    
    <div class="text-center mt-5">
        <a href="dashboard.php" class="back-link">
            <i class="fas fa-chevron-left me-2"></i> Back to Dashboard
        </a>
    </div>
</div>

</body>
</html>