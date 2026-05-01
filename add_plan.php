<?php
session_start();

/* 1. DATABASE CONNECTION */
$conn = mysqli_connect("localhost", "root", "", "smarthomeservice");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* 2. SECURITY CHECK */
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

/* 3. PHP INSERT LOGIC */
$success = false;
$error_msg = "";

if(isset($_POST['add_service'])){
    $service_name   = mysqli_real_escape_string($conn, $_POST['service_name']);
    $service_tittle = mysqli_real_escape_string($conn, $_POST['service_tittle']);
    
    $image = $_FILES['image']['name'];
    $target = "uploads/".basename($image);

    $sql = "INSERT INTO services (service_name, service_tittle, image) VALUES ('$service_name', '$service_tittle', '$image')";
    
    if(mysqli_query($conn, $sql)){
        if(!is_dir('uploads')){ mkdir('uploads', 0777, true); }
        if(move_uploaded_file($_FILES['image']['tmp_name'], $target)){
            $success = true;
        }
    } else {
        $error_msg = mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Service | Professional Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* ... (Aapka purana CSS yahan rahega) ... */
        body { background: linear-gradient(120deg, #fdfbfb 0%, #ebedee 100%); min-height: 100vh; font-family: 'Plus Jakarta Sans', sans-serif; color: #2d3436; }
        .main-wrapper { margin-left: 260px; padding: 80px 20px; display: flex; justify-content: center; align-items: center; }
        .service-card { background: #ffffff; width: 100%; max-width: 580px; padding: 50px; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04), 0 20px 25px -5px rgba(0, 0, 0, 0.08); border: 1px solid rgba(0, 0, 0, 0.05); position: relative; }
        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h2 { font-weight: 700; font-size: 1.8rem; color: #1a1a1a; }
        .form-label { font-weight: 600; font-size: 0.88rem; color: #1a1a1a; margin-bottom: 10px; display: block; }
        .custom-input { width: 100%; padding: 14px 18px; background: #f8fafc; border: 1.5px solid #edf2f7; border-radius: 14px; font-size: 1rem; transition: all 0.3s ease; }
        .custom-input:focus { outline: none; border-color: #3498db; box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.1); }
        .upload-container { border: 2px dashed #e2e8f0; border-radius: 16px; padding: 30px; text-align: center; cursor: pointer; background: #fcfcfc; }
        .btn-create { background: #0b1b4e; color: #fff; border: none; width: 100%; padding: 16px; border-radius: 14px; font-weight: 600; margin-top: 25px; transition: 0.3s ease; }
        .btn-create:hover { background: #838de9; transform: translateY(-2px); }
        @media (max-width: 992px) { .main-wrapper { margin-left: 0; padding: 40px 15px; } }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-wrapper">
        <div class="service-card">
            <div class="header-section">
                <h2>New Service</h2>
                <p>Kripya service ki details yahan bharein.</p>
            </div>

            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="form-label">Service Name</label>
                    <input type="text" name="service_name" class="custom-input" placeholder="Jaise: Home Cleaning" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Service Tagline</label>
                    <input type="text" name="service_tittle" class="custom-input" placeholder="Jaise: Best Quality Guaranteed" required>
                </div>

                <div class="mb-2">
                    <label class="form-label">Thumbnail Image</label>
                    <div class="upload-container" onclick="document.getElementById('fileInput').click();">
                        <i class="fas fa-arrow-up-from-bracket"></i>
                        <p class="mb-0" id="file-text" style="color: #636e72; font-size: 0.9rem;">Click to upload service image</p>
                        <input type="file" name="image" id="fileInput" hidden required onchange="handleFile(this)">
                    </div>
                </div>

                <button type="submit" name="add_service" class="btn-create">Add Service</button>
            </form>
        </div>
    </div>

    <script>
        // File selection preview text
        function handleFile(input) {
            if (input.files && input.files[0]) {
                document.getElementById('file-text').innerHTML = "<b>Selected:</b> " + input.files[0].name;
                document.getElementById('file-text').style.color = "#3498db";
            }
        }

        // SweetAlert Handling
        document.addEventListener('DOMContentLoaded', function() {
            <?php if($success): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Badiya!',
                    text: 'Service successfully add ho gayi hai.',
                    confirmButtonColor: '#0b1b4e'
                }).then((result) => {
                    if (result.isConfirmed || result.isDismissed) {
                        window.location.href = 'addservice.php';
                    }
                });
            <?php endif; ?>

            <?php if($error_msg != ""): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Kuch gadbad ho gayi: <?php echo $error_msg; ?>',
                    confirmButtonColor: '#0b1b4e'
                });
            <?php endif; ?>
        });
    </script>

</body>
</html>