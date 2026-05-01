<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Footer</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
 <style>
  /* --- White Clean Footer Styling --- */
.main-site-footer {
    background-color: #ffffff; /* Bilkul Navbar jaisa White */
    color: #334155;
    padding: 80px 0 30px;
    border-top: 1px solid #f1f5f9;
    font-family: 'Poppins', sans-serif;
}

.f-brand-logo {
    display: flex;
    align-items: center;
    gap: 12px;
}

.s-box-black {
    background: #1e293b; /* Dark Black/Blue Box */
    color: #ffc107; /* Gold 'S' */
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    font-weight: 800;
}

.f-logo-text {
    font-size: 22px;
    font-weight: 700;
    color: #1e293b;
}

.f-logo-text span {
    color: #ffc107;
}

.f-about-text {
    font-size: 14px;
    color: #64748b;
    line-height: 1.6;
    margin-top: 15px;
    max-width: 300px;
}

.f-section-title {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 25px;
    color: #1e293b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.f-links-list {
    list-style: none;
    padding: 0;
}

.f-links-list li {
    margin-bottom: 12px;
}

.f-links-list li a {
    color: #64748b;
    text-decoration: none;
    font-size: 15px;
    transition: 0.3s;
}

.f-links-list li a:hover {
    color: #ffc107;
    padding-left: 5px;
}

.f-contact-details {
    list-style: none;
    padding: 0;
}

.f-contact-details li {
    display: flex;
    gap: 12px;
    color: #64748b;
    font-size: 14px;
    margin-bottom: 15px;
}

.f-contact-details i {
    color: #ffc107;
}

.f-social-links {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.f-social-links a {
    color: #1e293b;
    font-size: 18px;
    transition: 0.3s;
}

.f-social-links a:hover {
    color: #ffc107;
    transform: translateY(-3px);
}

.f-divider-line {
    margin: 40px 0 20px;
    opacity: 0.1;
    border-top: 1px solid #000;
}

.f-bottom-section {
    font-size: 13px;
    color: #94a3b8;
}

.f-legal-links a {
    color: #94a3b8;
    text-decoration: none;
    margin-left: 20px;
}

.f-legal-links a:hover {
    color: #1e293b;
}

@media (max-width: 768px) {
    .main-site-footer { text-align: center; }
    .f-brand-logo, .f-contact-details li, .f-social-links { justify-content: center; }
    .f-about-text { margin: 15px auto; }
}
.main-site-footer {
    margin-top: 80px; /* Isse cards aur footer ke beech 80px ka gap aa jayega */
    background-color: #ffffff; 
    color: #334155;
    padding: 80px 0 30px;
    border-top: 1px solid #f1f5f9;
}
</style>
</head>
<body>
  <footer class="main-site-footer mt-5 pt-5">
    <div class="container">
     
    <div class="container">
    <hr class="my-5" style="opacity: 0.1; border-top: 2px solid #000;">
</div>
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
                <div class="f-brand-logo mb-3">
                    <div class="s-box-black">S</div>
                    <span class="f-logo-text">Smart<span>Home</span></span>
                </div>
                <p class="f-about-text">
                    Hum aapke ghar ko modern technology se jodte hain. Quality services aur trust hamari pehchan hai.
                </p>
                <div class="f-social-links">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="f-section-title">Navigation</h6>
                <ul class="f-links-list">
                    <li><a href="index">Home</a></li>
                    <li><a href="services">Services</a></li>
                    <li><a href="about">About Us</a></li>
                    <li><a href="help">Help Center</a></li>
                    <li><a href="contact">Contact US</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="f-section-title">Our Services</h6>
                <ul class="f-links-list">
                    <li><a href="#">Electrician</a></li>
                    <li><a href="#">Plumbing</a></li>
                    <li><a href="#">AC Repair</a></li>
                    <li><a href="#">Home Cleaning</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="f-section-title">Contact Us</h6>
                <ul class="f-contact-details">
                    <li><i class="bi bi-geo-alt-fill"></i> Mumbai, Maharashtra, India</li>
                    <li><i class="bi bi-envelope-fill"></i> help@smarthome.com</li>
                    <li><i class="bi bi-telephone-fill"></i> +91 98765 43210</li>
                </ul>
            </div>
        </div>

        <hr class="f-divider-line">

        <div class="f-bottom-section d-flex justify-content-between align-items-center flex-wrap gap-2">
            <p class="mb-0">© 2026 <strong>SmartHome</strong>. All rights reserved.</p>
            <div class="f-legal-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
