<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Home - 6 Slides Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f4f7f6; }

       
          /* Slider & Search Bar */
        .hero-slider { position: relative; border-radius: 0 0 40px 40px; overflow: hidden; }
        .carousel-item { height: 500px; }
        .carousel-item img { object-fit: cover; height: 100%; filter: brightness(0.6); }
        /* Slider Height Update */
.carousel-item { 
    height: 650px; /* Desktop ke liye height badha di hai */
}
./* Medium Height Slider */
/* Perfect Standard Height */
.carousel-item { 
    height: 550px; /* Na zyada bada, na zyada chhota */
}

.carousel-item img { 
    width: 100%;
    height: 100%;
    object-fit: cover; 
    object-position: center; /* Agar image ka face upar hai toh 'top' bhi kar sakte ho */
    filter: brightness(0.65); /* Text ko aur ubhaarne ke liye */
}

/* Mobile ke liye bhi balance height */
@media (max-width: 768px) {
    .carousel-item { 
        height: 320px; /* Phone par na bahut chhota lagega na screen bharega */
    }
    .search-overlay {
        width: 85%;
        top: 45%; /* Mobile par thoda upar shift kiya hai */
    }
}
.carousel-item img { 
    object-fit: cover; 
    height: 100%; 
    width: 100%;
    filter: brightness(0.7); /* Isse text aur search bar aur saaf dikhega */
}

/* Dots (Indicators) ka naya style */
.carousel-indicators [button] {
    width: 12px;
    height: 12px;
    border-radius: 50%; /* Dots ko gol karne ke liye */
    background-color: #f1c40f;
}

/* Mobile Adjustments (Phone par height thodi kam rakhenge) */
@media (max-width: 768px) {
    .carousel-item { 
        height: 400px; /* Phone par 400px kaafi hai */
    }
    .search-overlay h1 { font-size: 22px; }
    .search-box { width: 95%; margin-top: 10px; }
}
        .search-overlay {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            z-index: 10; width: 80%; max-width: 600px; text-align: center; color: white;
        }
        /*Taaki background slider par click ho sake */
    .search-overlay {
        pointer-events: none; 
    }

    /* Typewriter Cursor Animation */
    .typewriter-text {
        animation: blink 0.7s infinite;
    }
    /* Premium Golden Button Style */
    .btn-gold-premium {
        background: linear-gradient(135deg, #f1c40f 0%, #e67e22 100%);
        color: #1e272e;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-gold-premium:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(241, 196, 15, 0.4);
        background: #fff;
        color: #f1c40f;
    }

    /* Outline Button Style */
    .btn-outline-gold {
        border: 2px solid #f1c40f;
        color: #f1c40f;
        background: transparent;
        transition: 0.3s;
    }
    .btn-outline-gold:hover {
        background: #f1c40f;
        color: #1e272e;
        transform: translateY(-3px);
    }

    /* Animation logic remains same */
    .typewriter-text {
        animation: blink 0.7s infinite;
    }

    @keyframes blink {
        50% { border-color: transparent; }
    }

    /* Overlay protection */
    .search-overlay {
        pointer-events: none;
        width: 100%;
        text-align: center;
    }

    @keyframes blink {
        50% { border-color: transparent; }
    }

    /* Mobile adjustments */
    @media (max-width: 768px) {
        .search-overlay h1 { font-size: 2rem; }
        .search-overlay .btn-lg { padding: 10px 25px; font-size: 16px; width: 80%; margin: 5px auto; }
    }
       
        /* Indicators (Dots) */
        .carousel-indicators [button], .carousel-indicators button {
            width: 12px !important; height: 12px !important; border-radius: 50% !important; background-color: #f1c40f !important;
        }

        /* PHP Cards Style */
        .service-card {
    background: white; 
    border: none; 
    border-radius: 20px; 
    overflow: hidden;
    transition: 0.3s; 
    box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
    height: 100%;
}

.service-card:hover { 
    transform: translateY(-10px); 
    box-shadow: 0 15px 30px rgba(0,0,0,0.1); 
}

.card-img-top { 
    height: 220px; 
    object-fit: cover; 
}

.card-body { 
    padding: 25px; 
    text-align: left; 
}

.card-title { 
    font-weight: 700; 
    font-size: 20px; 
    margin-bottom: 5px; 
    color: #2d3436;
}

.card-subtitle { 
    color: #f1c40f; 
    font-weight: 600; 
    font-size: 14px; 
    margin-bottom: 15px; 
}

.card-text { 
    font-size: 14px; 
    color: #636e72; 
    line-height: 1.6; 
}

.book-now-btn {
    width: 100%; 
    background: #2d3436; 
    color: white; 
    border: none;
    padding: 12px; 
    border-radius: 12px; 
    font-weight: 600; 
    transition: 0.3s;
}

.book-now-btn:hover { 
    background: #f1c40f; 
    color: #2d3436; 
}
    </style>
</head>
<body>

    

    <div class="hero-slider">
    <div id="homeSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
        
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="3"></button>
            <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="4"></button>
            <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="5"></button>
            <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="6"></button>
            <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="7"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="images/images6.png" class="d-block w-100" alt="Plumbing">  
            </div>
            <div class="carousel-item">
                <img src="images/cleaning.png" class="d-block w-100" alt="Cleaning">
            </div>
            <div class="carousel-item">
               <img src="images/images (1).jpg" class="d-block w-100" alt="Electrician"> 
            </div>
            <div class="carousel-item">
                <img src="images/cooking.png" class="d-block w-100" alt="Painting">
            </div>
            <div class="carousel-item">
                <img src="images/images2.png" class="d-block w-100" alt="AC Repair">
            </div>
            <div class="carousel-item">
                <img src="images/decor.png" class="d-block w-100" alt="Cooking">
            </div>

            <div class="carousel-item">
                <img src="images/smarthomeinstallation.webp" class="d-block w-100" alt="Smart Security">
            </div>

            <div class="carousel-item">
                <img src="images/pestcontrol.png" class="d-block w-100" alt="Pest Control">
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#homeSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homeSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>
        
        <div class="search-overlay">
    <span class="badge rounded-pill mb-3 px-4 py-2 shadow-sm" style="background: linear-gradient(135deg, #f1c40f 0%, #d4ac0d 100%); color: #1e272e; font-size: 13px; font-weight: 700; border: none; pointer-events: auto;">
        ✨ TOP RATED HOME SERVICES
    </span>

    <h1 class="fw-bold display-3 text-white" style="text-shadow: 2px 4px 15px rgba(0,0,0,0.5);">
        Ghar ki har mushkil ka <br>
        <span class="typewriter-text" id="typewriter" style="background: linear-gradient(to right, #f1c40f, #f39c12); -webkit-background-clip: text; -webkit-text-fill-color: transparent; border-right: 3px solid #f1c40f; padding-right: 8px;"></span>
    </h1>
    
    <p class="lead mt-3 text-white-50 fw-medium">Book verified professionals for all your home needs.</p>
    
    <div class="mt-5" style="pointer-events: auto;">
        <button onclick="window.location.href='services.php'" class="btn btn-gold-premium btn-lg px-5 rounded-pill fw-bold shadow-lg me-3">
    Book Now
</button>
        <button onclick="window.location.href='services.php'" class="btn btn-outline-gold btn-lg px-5 rounded-pill fw-bold">
    Our Services
</button>
    </div>
</div>
    </div>
    <?php
    $conn = mysqli_connect("localhost","root","","smarthomeservice");
    $result = mysqli_query($conn, "SELECT * FROM services");
    ?>

  <section class="services-section text-center mt-5 pt-5" id="services">
    <div class="container">
        <h2 class="section-title mb-5">Our Premium Services</h2> <div class="row g-4">
            
            <?php
            // Aapka database connection aur query upar hona chahiye
            if(mysqli_num_rows($result) > 0){
                while($row = mysqli_fetch_assoc($result)){
            ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card service-card">
                        <img src="admin/uploads/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['service_name']; ?>">
                        
                        <div class="card-body">
                            <div class="card-subtitle">Verified Professional</div>
                            
                            <h3 class="card-title"><?php echo $row['service_name']; ?></h3>
                            
                            <p class="card-text">
                                <?php echo $row['service_tittle']; ?>
                            </p>
                            
                            <a href="services.php?category=<?php echo urlencode($row['service_name']); ?>" class="text-decoration-none">
                                <button class="book-now-btn mt-3">Book Now</button>
                            </a>
                        </div>
                    </div>
                </div>
            <?php
                }
            } else {
                echo "<p class='text-center'>No services found</p>";
            }
            ?>

        </div>
    </div>
</section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Typewriter Effect
        const textElement = document.getElementById('typewriter');
        const words = ["Smart Solution!", "Expert Care!", "Premium Fix!", "Fast Service!"];
        let wordIndex = 0, charIndex = 0, isDeleting = false;

        function type() {
            const currentWord = words[wordIndex];
            textElement.textContent = isDeleting ? currentWord.substring(0, charIndex - 1) : currentWord.substring(0, charIndex + 1);
            charIndex = isDeleting ? charIndex - 1 : charIndex + 1;
            let typeSpeed = isDeleting ? 70 : 150;
            if (!isDeleting && charIndex === currentWord.length) { typeSpeed = 1800; isDeleting = true; }
            else if (isDeleting && charIndex === 0) { isDeleting = false; wordIndex = (wordIndex + 1) % words.length; typeSpeed = 400; }
            setTimeout(type, typeSpeed);
        }
        document.addEventListener('DOMContentLoaded', type);
    </script>
</body>
</html>