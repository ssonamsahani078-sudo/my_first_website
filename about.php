<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About | Smart Home Service</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
:root {
    --primary: #2b6cff;
    --secondary: #10cf9b;
    --dark: #1a1a1a;
    --light-bg: #f8faff;
    --glass: rgba(255, 255, 255, 0.8);
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter',sans-serif;
}

body{
    background: #ffffff;
    color: var(--dark);
    overflow-x: hidden;
}

/* Scrollbar Styling */
::-webkit-scrollbar { width: 8px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }

section{
    padding:100px 12%;
    max-width:1400px;
    margin:auto;
}

/* Typography Upgrade */
h1{
    font-size: clamp(40px, 5vw, 64px);
    font-weight:700;
    margin-bottom:20px;
    letter-spacing:-2px;
    line-height: 1.1;
}

h2{
    font-size: 32px;
    font-weight:700;
    margin-bottom:50px;
    position: relative;
    display: inline-block;
}

h2::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 50px;
    height: 4px;
    background: var(--primary);
    border-radius: 2px;
}

p{
    font-size:18px;
    line-height:1.8;
    color:#555;
}

.highlight{
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* HERO SECTION */
.hero-container {
    display: flex;
    align-items: center;
    gap: 50px;
    padding-top: 120px;
}

.hero-content { flex: 1; }

.image-box{
    flex: 1;
    border-radius: 30px;
    overflow: hidden;
    box-shadow: 0 30px 60px rgba(0,0,0,0.12);
    transition: 0.5s ease;
    border: 1px solid rgba(0,0,0,0.05);
}

.image-box:hover {
    transform: translateY(-10px) scale(1.02);
}

.image-box img{
    width: 100%;
    display: block;
}

/* VIDEO SECTION */
.video-container {
    margin-top: 50px;
    border-radius: 30px;
    overflow: hidden;
    position: relative;
    box-shadow: 0 20px 50px rgba(0,0,0,0.1);
}
.video-container video {
    width: 100%;
    display: block;
}

/* SLIDER */
.swiper {
    width: 100%;
    padding-top: 50px;
    padding-bottom: 50px;
}
.swiper-slide {
    background-position: center;
    background-size: cover;
    width: 300px;
    height: 400px;
    border-radius: 20px;
    overflow: hidden;
}
.swiper-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* MODERN CARDS (Glassmorphism) */
.grid-3{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:30px;
}

.card{
    padding:50px 35px;
    border-radius:24px;
    background: var(--light-bg);
    border: 1px solid rgba(43, 108, 255, 0.05);
    transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
}

.card:hover{
    background: #ffffff;
    transform:translateY(-12px);
    box-shadow:0 25px 50px rgba(43, 108, 255, 0.1);
}

.card i {
    font-size: 35px;
    color: var(--primary);
    margin-bottom: 25px;
    display: block;
}

.step-num {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 50px;
    font-weight: 800;
    color: rgba(43, 108, 255, 0.05);
}

/* LOGO MARQUEE */
.logo-track {
    display: flex;
    overflow: hidden;
    width: 100%;
    padding: 20px 0;
}
.logos {
    display: flex;
    gap: 80px;
    font-size: 45px;
    color: #ddd;
    animation: scroll 20s linear infinite;
    align-items: center;
}
@keyframes scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

/* STATS SECTION */
.stats-container {
    background: var(--dark);
    color: white;
    border-radius: 40px;
    padding: 80px 50px;
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 40px;
}

.stat { text-align: center; }

.stat h2 {
    font-size: 48px;
    color: var(--secondary);
    margin-bottom: 5px;
}
.stat h2::after { display: none; }

.stat p { color: #aaa; font-weight: 500; }

/* TIMELINE */
.timeline-container {
    max-width: 800px;
}

.timeline-item{
    padding: 30px;
    margin-bottom: 20px;
    background: #fff;
    border-left: 4px solid var(--primary);
    border-radius: 0 15px 15px 0;
    box-shadow: 0 5px 15px rgba(0,0,0,0.02);
}

/* TECH STACK UI */
.tech-container {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

.tech-tag {
    padding: 12px 25px;
    background: #f0f3ff;
    border: 1px solid rgba(43, 108, 255, 0.1);
    border-radius: 100px;
    font-size: 15px;
    font-weight: 600;
    color: var(--primary);
    transition: 0.3s;
}

.tech-tag:hover {
    background: var(--primary);
    color: white;
}

/* CALL TO ACTION (CTA) */
.cta-box {
    background: linear-gradient(135deg, #2b6cff 0%, #10cf9b 100%);
    padding: 100px 50px;
    border-radius: 40px;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.cta-box h2 { color: white; margin-bottom: 20px; }
.cta-box h2::after { display: none; }
.cta-box p { color: rgba(255,255,255,0.9); margin-bottom: 40px; }

.cta-btn {
    padding: 18px 45px;
    font-size: 18px;
    font-weight: 700;
    border: none;
    border-radius: 100px;
    background: white;
    color: var(--primary);
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.cta-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

/* ANIMATIONS */
.fade{
    opacity:0;
    transform:translateY(40px);
    transition: 1s cubic-bezier(0.21, 0.6, 0.35, 1);
}

.fade.show{
    opacity:1;
    transform:translateY(0);
}

@media(max-width:992px){
    .hero-container { flex-direction: column; text-align: center; }
    h2::after { left: 50%; transform: translateX(-50%); }
    section { padding: 80px 5%; }
}
</style>
</head>

<body>

<section class="fade">
    <div class="hero-container">
        <div class="hero-content" data-aos="fade-right">
            <span style="color:var(--primary); font-weight:800; text-transform:uppercase; letter-spacing:2px; font-size:14px;">Welcome to the Future</span>
            <h1>Smarter Living with <br><span class="highlight">Smart Home Service</span></h1>
            <p>
                Hum aapke rozmarra ke kaamon ko digital innovation ke saath aasaan banate hain. 
                Hamara platform security, comfort aur energy saving ko ek hi jagah lata hai.
            </p>
        </div>
        <div class="image-box" data-aos="fade-left">
            <img src="https://images.unsplash.com/photo-1558002038-1055907df827?auto=format&fit=crop&w=800&q=80" alt="Smart Home">
        </div>
    </div>
</section>

<section class="fade">
    <div style="text-align:center;">
        <h2>Experience the Magic</h2>
        <p>Dekhiye kaise hamari technology aapke ghar ko badal deti hai.</p>
    </div>
    <div class="video-container" data-aos="zoom-in">
        <video autoplay muted loop playsinline>
            <source src="https://assets.mixkit.co/videos/preview/mixkit-smart-home-technology-interface-on-a-tablet-34440-large.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>
</section>

<section class="fade" style="background: #fcfdfe;">
    <div style="text-align:center;">
        <h2>Our Premium Projects</h2>
    </div>
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=600&q=80"></div>
            <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1554995207-c18c203602cb?auto=format&fit=crop&w=600&q=80"></div>
            <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=600&q=80"></div>
            <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=600&q=80"></div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<section class="fade">
    <div style="text-align:center;">
        <h2>Our Core Philosophy</h2>
    </div>
    <div class="grid-3">
        <div class="card" data-aos="fade-up">
            <i class="fas fa-eye"></i>
            <h3>Vision</h3>
            <p>Duniya ke har ghar ko ek intelligent aur responsive environment mein badalna.</p>
        </div>
        <div class="card" data-aos="fade-up" data-aos-delay="100">
            <i class="fas fa-bullseye"></i>
            <h3>Mission</h3>
            <p>Reliable aur affordable IoT solutions provide karna jo aapki life simplify karein.</p>
        </div>
        <div class="card" data-aos="fade-up" data-aos-delay="200">
            <i class="fas fa-heart"></i>
            <h3>Values</h3>
            <p>Transparency, user-privacy aur continuous innovation hamari pehchan hai.</p>
        </div>
    </div>
</section>

<section class="fade" style="background: #fafbff;">
    <div style="text-align:center;">
        <h2>How It Works</h2>
    </div>
    <div class="grid-3">
        <div class="card">
            <div class="step-num">01</div>
            <i class="fas fa-comments"></i>
            <h3>Consultation</h3>
            <p>Humse connect karein aur apne ghar ki zaroorat ke hisaab se best smart devices choose karein.</p>
        </div>
        <div class="card">
            <div class="step-num">02</div>
            <i class="fas fa-tools"></i>
            <h3>Expert Setup</h3>
            <p>Hamare certified professionals aapke ghar aakar saare systems install aur configure karenge.</p>
        </div>
        <div class="card">
            <div class="step-num">03</div>
            <i class="fas fa-mobile-alt"></i>
            <h3>Full Control</h3>
            <p>Bas! Ab aap apne mobile ya voice se pure ghar ko control kar sakte hain, duniya mein kahin se bhi.</p>
        </div>
    </div>
</section>

<section class="fade">
    <div style="text-align:center;">
        <h2>Meet Our Experts</h2>
        <p>Hamari team jo aapke ghar ko smart banati hai.</p>
    </div>
    <div class="grid-3" style="margin-top:40px;">
        <div class="card" style="text-align:center;" data-aos="fade-up">
            <div style="width:120px; height:120px; border-radius:50%; background:#ddd; margin:0 auto 20px; overflow:hidden;">
                <img src="https://via.placeholder.com/150" alt="Founder" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <h3>Rahul Sharma</h3>
            <p style="font-size:14px; color:var(--primary);">Founder & CEO</p>
        </div>
        <div class="card" style="text-align:center;" data-aos="fade-up" data-aos-delay="100">
            <div style="width:120px; height:120px; border-radius:50%; background:#ddd; margin:0 auto 20px; overflow:hidden;">
                <img src="https://via.placeholder.com/150" alt="Lead Engineer" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <h3>Amit Verma</h3>
            <p style="font-size:14px; color:var(--primary);">Lead Engineer</p>
        </div>
        <div class="card" style="text-align:center;" data-aos="fade-up" data-aos-delay="200">
            <div style="width:120px; height:120px; border-radius:50%; background:#ddd; margin:0 auto 20px; overflow:hidden;">
                <img src="https://via.placeholder.com/150" alt="Specialist" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <h3>Sonia Goel</h3>
            <p style="font-size:14px; color:var(--primary);">IoT Specialist</p>
        </div>
    </div>
</section>

<section class="fade" style="padding: 60px 0; background: #fafafa; overflow:hidden;">
    <div style="text-align:center; margin-bottom:30px;">
        <p style="text-transform:uppercase; letter-spacing:2px; font-size:12px; font-weight:700; color:#999;">Trusted Partners</p>
    </div>
    <div class="logo-track">
        <div class="logos">
            <i class="fab fa-google"></i> <i class="fab fa-amazon"></i> <i class="fab fa-apple"></i>
            <i class="fab fa-microsoft"></i> <i class="fab fa-samsung"></i>
            <i class="fab fa-google"></i> <i class="fab fa-amazon"></i> <i class="fab fa-apple"></i>
        </div>
    </div>
</section>

<section class="fade">
    <div class="stats-container">
        <div class="stat">
            <h2 class="counter" data-target="250">0</h2>
            <p>Projects Completed</p>
        </div>
        <div class="stat">
            <h2 class="counter" data-target="180">0</h2>
            <p>Happy Clients</p>
        </div>
        <div class="stat">
            <h2 class="counter" data-target="5">0</h2>
            <p>Years Experience</p>
        </div>
        <div class="stat">
            <h2 style="color: var(--secondary);">24/7</h2>
            <p>Support Active</p>
        </div>
    </div>
</section>

<section class="fade">
    <h2>Common Questions</h2>
    <div class="timeline-container">
        <div class="timeline-item">
            <p><strong>Q: Kya ye system purane gharon mein lag sakta hai?</strong></p>
            <p>A: Haan! Bina kisi tod-fod ke hamare wireless sensors kisi bhi ghar mein fit ho jate hain.</p>
        </div>
        <div class="timeline-item">
            <p><strong>Q: Data security ka kya?</strong></p>
            <p>A: Hum end-to-end encryption use karte hain, taaki aapka data sirf aapke paas rahe.</p>
        </div>
    </div>
</section>

<section class="fade">
    <h2>Technology We Use</h2>
    <div class="tech-container">
        <span class="tech-tag">IoT Integration</span>
        <span class="tech-tag">AI Automation</span>
        <span class="tech-tag">Cloud Monitoring</span>
        <span class="tech-tag">Secure Networking</span>
        <span class="tech-tag">Voice Control (Alexa/Google)</span>
        <span class="tech-tag">Zigbee & Z-Wave</span>
    </div>
</section>

<section class="fade">
    <div class="cta-box">
        <h2>Ready to Upgrade Your Home?</h2>
        <p>Join 200+ families who have made their life easier with our automation.</p>
        <button class="cta-btn">Get A Free Quote Today</button>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
// Initialize AOS
AOS.init({ duration: 1000, once: true });

// Initialize Swiper (Slider)
var swiper = new Swiper(".mySwiper", {
    effect: "coverflow",
    grabCursor: true,
    centeredSlides: true,
    slidesPerView: "auto",
    coverflowEffect: {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: true,
    },
    pagination: { el: ".swiper-pagination" },
    autoplay: { delay: 3000 }
});

// Counter Animation Logic
const counters = document.querySelectorAll('.counter');
const speed = 200;

const startCounters = () => {
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const inc = target / speed;

            if (count < target) {
                counter.innerText = Math.ceil(count + inc);
                setTimeout(updateCount, 15);
            } else {
                counter.innerText = target + "+";
            }
        };
        updateCount();
    });
};

// Intersection Observer for Stats
const statsSection = document.querySelector('.stats-container');
const observer = new IntersectionObserver((entries) => {
    if(entries[0].isIntersecting) {
        startCounters();
        observer.unobserve(statsSection);
    }
}, { threshold: 0.5 });

observer.observe(statsSection);

// Fade-in animation on scroll
const faders = document.querySelectorAll('.fade');
const appearOnScroll = () => {
    faders.forEach(el => {
        if (el.getBoundingClientRect().top < window.innerHeight - 100) {
            el.classList.add('show');
        }
    });
};

window.addEventListener('load', appearOnScroll);
window.addEventListener('scroll', appearOnScroll);

// Manually toggle karne ke liye (Custom Navbar)
const menuBtn = document.querySelector('.menu-btn'); 
const navLinks = document.querySelector('.nav-links'); 

if(menuBtn) {
    menuBtn.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });
}
</script>
</body>
</html>

<?php include 'footer.php'; ?>