<?php
session_start();
$conn = mysqli_connect("localhost","root","","smarthomeservice");
if(!$conn) die("Database connection error");

if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $q = mysqli_query($conn,"SELECT * FROM user WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);
    if(!$data){ header("Location: services.php"); exit; }
} else {
    header("Location: services.php");
    exit;
}

// Phone masking logic
$original_mobile = $data['mobile'] ?? 'N/A';
$masked_mobile = (strlen($original_mobile) > 4) ? substr($original_mobile, 0, -4) . "****" : $original_mobile;

// --- RATING LOGIC ---
$p_id = $id; 
$rating_res = mysqli_query($conn,"SELECT AVG(rating) avg_r, COUNT(id) total_r FROM provider_reviews WHERE provider_id='$p_id'");
$r_data = mysqli_fetch_assoc($rating_res);
$average_rating = isset($r_data['avg_r']) ? round($r_data['avg_r'], 1) : 0;
$total_reviews = $r_data['total_r'] ?? 0;

$public_reviews = mysqli_query($conn,"SELECT * FROM provider_reviews WHERE provider_id='$p_id' ORDER BY id DESC");

// --- STRICT SECTION HIDE LOGIC ---
$work_images = !empty($data['work_images']) ? json_decode($data['work_images'], true) : [];
$work_videos = !empty($data['work_videos']) ? json_decode($data['work_videos'], true) : [];

// Filter out empty values (like "" or null) from arrays
$work_images = is_array($work_images) ? array_filter($work_images) : [];
$work_videos = is_array($work_videos) ? array_filter($work_videos) : [];

$has_images = count($work_images) > 0;
$has_videos = count($work_videos) > 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Provider Profile - <?php echo $data['name']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body{background:#f4f6f9; font-family: 'Outfit', sans-serif;}
        .card-box{background:#fff;padding:25px;border-radius:18px;box-shadow:0 10px 25px rgba(0,0,0,.08);margin-bottom:25px}
        .profile-img{width:140px;height:140px;border-radius:50%;object-fit:cover;border:4px solid #ffdd57}
        .about-text{background:#f8f9fa;padding:15px;border-radius:12px;line-height:1.7; color: #444;}
        .info-grid{display:grid;grid-template-columns:2fr 1fr;gap:20px}
        .work-images-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:12px}
        .work-img{width:100%;height:140px;object-fit:cover;border-radius:12px; transition: 0.3s; cursor: pointer;}
        .work-img:hover{transform: scale(1.05); filter: brightness(0.9);}
        .work-videos-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px}
        .work-video{width:100%;height:150px;border-radius:12px; background: #000;}
        .btn-confirm{background: #28a745 !important; color: white !important; font-weight: 800; border-radius: 12px; padding: 12px; border: none !important;}
        .star-color { color: #ffc107; font-size: 14px; }
        .avg-star { color: #ffb800; font-size: 20px; }
        .masked-number { cursor: pointer; color: #007bff; text-decoration: underline; }
        #zoomImg { width: 100%; border-radius: 12px; }
        .modal-content.zoom-view { background: transparent; border: none; }
        @media (max-width: 768px) { .info-grid { grid-template-columns: 1fr; } }
    /* Video Grid Styling */
.work-videos-grid {
    display: grid;
    /* Desktop par 3 ya 4 videos, Mobile par 2 */
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); 
    gap: 12px;
}

/* Video Thumbnail Styling */
.work-video {
    width: 100%;
    aspect-ratio: 16 / 9; /* Video ka shape perfect rakhega */
    object-fit: cover;
    border-radius: 12px;
    background: #000;
    cursor: pointer;
    transition: transform 0.3s ease;
    border: 1px solid #ddd;
}

.work-video:hover {
    transform: scale(1.03);
    border-color: #ffdd57; /* Hover par thoda glow */
}

/* --- MOBILE SPECIFIC FIX --- */
@media (max-width: 576px) {
    .work-videos-grid {
        /* Mobile par exact 2 columns dikhenge side-by-side */
        grid-template-columns: repeat(2, 1fr) !important; 
        gap: 8px;
    }
    
    .work-video {
        border-radius: 8px;
        /* Mobile par height adjust */
        height: 100px; 
    }
    
    .card-box {
        padding: 15px; /* Mobile par screen space bachane ke liye */
    }
}

/* Modal video responsive size */
#zoomVid {
    width: 100%;
    max-height: 75vh;
    border-radius: 12px;
}
    </style>
</head>
<body>
    <?php include "navbar.php"; ?>

<div class="container mt-5 mb-5">
    <div class="card-box text-center">
        <div class="mb-3">
            <?php if(($data['status'] ?? 1) == 1): ?>
                <span class="badge rounded-pill bg-success px-3 py-2 shadow-sm">Available Now</span>
            <?php else: ?>
                <span class="badge rounded-pill bg-danger px-3 py-2 shadow-sm">Currently Busy</span>
            <?php endif; ?>
        </div>
        <img src="uploads/images/<?php echo $data['profile_image'] ?? 'default.png'; ?>" class="profile-img">
        <h2 class="mt-3 fw-bold mb-0"><?php echo $data['name']; ?></h2>
        
        <div class="mt-2 mb-2">
            <span class="avg-star">
                <?php for($i=1; $i<=5; $i++){ echo ($i <= round($average_rating)) ? '★' : '☆'; } ?>
            </span>
            <span class="fw-bold ms-1"><?php echo $average_rating; ?>/5</span>
            <span class="text-muted small ms-1">(<?php echo $total_reviews; ?> Reviews)</span>
        </div>
        
        <p class="text-muted fw-bold mt-1 mb-2">📞 
            <span id="display_phone" class="masked-number" onclick="handleNumberClick()"><?php echo $masked_mobile; ?></span>
        </p>

        <span class="badge bg-primary px-3 py-2 mb-3"><?php echo $data['select_services'] ?? 'Provider'; ?></span>
        
        <div class="d-flex justify-content-center gap-2 mt-2">
            <?php if(($data['status'] ?? 1) == 1): ?>
                <a href="tel:<?php echo $data['mobile']; ?>" id="call_btn" class="btn btn-confirm px-5 d-none shadow-sm">📞 Confirm Call Now</a>
                <button type="button" id="unlock_btn" onclick="handleNumberClick()" class="btn btn-confirm px-5 shadow-sm">📞 Show Number</button>
            <?php endif; ?>
            <a href="javascript:history.back()" class="btn btn-outline-secondary px-4 shadow-sm" style="border-radius: 12px; padding-top: 12px;">← Go Back</a>
        </div>
    </div>

    <?php if(!empty($data['about'])): ?>
    <div class="card-box">
        <h5 class="fw-bold">About Provider</h5>
        <div class="about-text"><?php echo nl2br(htmlspecialchars($data['about'])); ?></div>
    </div>
    <?php endif; ?>

    <div class="info-grid">
        <div class="card-box">
            <h5 class="fw-bold">Contact Information</h5>
            <hr>
            <p><b>📧 Email:</b> <?php echo $data['email']; ?></p>
            <p><b>📍 Service Area:</b> <?php echo $data['address'] ?? 'N/A'; ?></p>
        </div>
        <div class="card-box text-center">
            <h5 class="fw-bold">Experience</h5>
            <h1 class="text-primary fw-bold"><?php echo $data['experience'] ?? 0; ?></h1>
            <p class="text-muted">Successful Years</p>
        </div>
    </div>

    <?php if($has_images): ?>
    <div class="card-box">
        <h5 class="fw-bold mb-3">Our Work Gallery</h5>
        <div class="work-images-grid">
            <?php foreach($work_images as $img): ?>
                <img src="uploads/images/<?php echo $img; ?>" class="work-img" onclick="openZoom('uploads/images/<?php echo $img; ?>')">
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if($has_videos): ?>
    <div class="card-box">
        <h5 class="fw-bold mb-3">Work Videos</h5>
        <div class="work-videos-grid">
            <?php foreach($work_videos as $vid): ?>
             <video src="uploads/videos/<?php echo $vid; ?>" class="work-video" onclick="openVideoZoom(this.src)"></video>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="card-box">
        <h4 class="fw-bold mb-4">What Customers Say</h4>
        <hr>
        <?php if($public_reviews && mysqli_num_rows($public_reviews) > 0): ?>
            <?php while($rev = mysqli_fetch_assoc($public_reviews)): ?>
                <div class="card mb-3 border-0 bg-light rounded-3">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($rev['customer_name']); ?></h6>
                            <span class="star-color">
                                <?php for($i=1; $i<=5; $i++) { echo ($i <= intval($rev['rating'])) ? "★" : "☆"; } ?>
                            </span>
                        </div>
                        <p class="mb-0 text-secondary small">"<?php echo htmlspecialchars($rev['response']); ?>"</p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted small">No reviews yet for this provider.</p>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content zoom-view">
            <div class="text-end mb-2">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <img src="" id="zoomImg" class="img-fluid shadow">
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="videoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content zoom-view">
            <div class="text-end mb-2">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <video id="zoomVid" src="" controls autoplay></video>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="leadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:20px;">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Enter Details to See Number</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="leadForm">
                    <div class="mb-3"><input type="text" id="v_name" class="form-control" placeholder="Your Name" required></div>
                    <div class="mb-3"><input type="email" id="v_email" class="form-control" placeholder="Your Email" required></div>
                    <div class="mb-3"><input type="number" id="v_phone" class="form-control" placeholder="Your Phone Number" required></div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Submit & Show Number</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const fullNumber = "<?php echo $original_mobile; ?>";
    const providerId = "<?php echo $id; ?>";

    // Zoom function
    function openZoom(src) {
        document.getElementById('zoomImg').src = src;
        new bootstrap.Modal(document.getElementById('imageModal')).show();
    }
   // Video Zoom
function openVideoZoom(src) {
    var videoPlayer = document.getElementById('zoomVid');
    videoPlayer.src = src;
    var videoModal = new bootstrap.Modal(document.getElementById('videoModal'));
    videoModal.show();
}

// Modal band hone par video pause karna zaroori hai
document.getElementById('videoModal').addEventListener('hidden.bs.modal', function () {
    var videoPlayer = document.getElementById('zoomVid');
    videoPlayer.pause();
    videoPlayer.src = "";
});

    window.onload = function() {
        if(localStorage.getItem('user_verified') === 'true') { revealNumber(); }
    }

    function handleNumberClick() {
        if(localStorage.getItem('user_verified') === 'true') { revealNumber(); } 
        else { new bootstrap.Modal(document.getElementById('leadModal')).show(); }
    }

    function revealNumber() {
        document.getElementById('display_phone').innerText = fullNumber;
        if(document.getElementById('call_btn')) {
            document.getElementById('call_btn').classList.remove('d-none');
            document.getElementById('unlock_btn').classList.add('d-none');
        }
    }

    document.getElementById('leadForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const data = new FormData();
        data.append('name', document.getElementById('v_name').value);
        data.append('email', document.getElementById('v_email').value);
        data.append('phone', document.getElementById('v_phone').value);
        data.append('provider_id', providerId);
        
        fetch('save_visitor.php', { method: 'POST', body: data })
        .then(() => {
            localStorage.setItem('user_verified', 'true');
            bootstrap.Modal.getInstance(document.getElementById('leadModal')).hide();
            revealNumber();
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>