<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "smarthomeservice");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// URL se Provider ID lena (Jo email link me bheji thi)
$p_id = isset($_GET['pid']) ? base64_decode($_GET['pid']) : null;

$message = "";

if (isset($_POST['submit_review'])) {
    // Input ko sanitize karna (Security ke liye)
    $provider_id = mysqli_real_escape_string($conn, $_POST['p_id']);
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $rating = intval($_POST['rating']);
    $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

    if (!empty($provider_id) && !empty($customer_name)) {
        // Data Insert Query
        $sql = "INSERT INTO provider_reviews (provider_id, customer_name, rating, response) 
                VALUES ('$provider_id', '$customer_name', '$rating', '$feedback')";

        if (mysqli_query($conn, $sql)) {
            $message = "<div class='alert alert-success'>Thank you! Your review has been submitted.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please fill all fields.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Your Review</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .review-card { max-width: 500px; margin: 50px auto; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="card review-card">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Rate Our Service</h3>
            
            <?php echo $message; ?>

            <?php if($p_id): ?>
            <form method="POST">
                <input type="hidden" name="p_id" value="<?php echo $p_id; ?>">

                <div class="mb-3">
                    <label class="form-label fw-bold">Your Name</label>
                    <input type="text" name="customer_name" class="form-control" placeholder="Enter your name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Rating</label>
                    <select name="rating" class="form-select" required>
                        <option value="5">5 - Excellent ⭐⭐⭐⭐⭐</option>
                        <option value="4">4 - Very Good ⭐⭐⭐⭐</option>
                        <option value="3">3 - Good ⭐⭐⭐</option>
                        <option value="2">2 - Fair ⭐⭐</option>
                        <option value="1">1 - Poor ⭐</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Your Feedback</label>
                    <textarea name="feedback" class="form-control" rows="4" placeholder="How was your experience?" required></textarea>
                </div>

                <button type="submit" name="submit_review" class="btn btn-primary w-100 fw-bold">Submit Review</button>
            </form>
            <?php else: ?>
                <div class="alert alert-danger">Invalid Link. Provider ID missing.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>