<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & Support | Smart Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root {
            --primary: #ffc107;
            --secondary: #0b1b4e;
            --accent: #f8fafc;
            --card-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }

        body { background: #fdfdfd; font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; scroll-behavior: smooth; }

        /* Hero Section */
        .help-hero {
            background: var(--secondary);
            padding: 100px 0 160px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
            border-radius: 0 0 50px 50px;
        }

        .help-hero::before {
            content: "";
            position: absolute;
            top: -10%; right: -10%;
            width: 400px; height: 400px;
            background: rgba(255, 193, 7, 0.1);
            border-radius: 50%;
            filter: blur(80px);
        }

        .help-hero h1 { font-weight: 800; font-size: 3.5rem; letter-spacing: -1px; }

        /* Search Bar */
        .search-container { max-width: 600px; margin: 30px auto 0; position: relative; z-index: 5; }
        .search-input { border-radius: 50px; padding: 15px 25px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }

        /* Quick Action Cards */
        .action-grid { margin-top: -80px; position: relative; z-index: 10; }
        
        .action-card {
            background: #ffffff;
            border: 1px solid rgba(0,0,0,0.05);
            padding: 40px 30px;
            border-radius: 30px;
            text-align: center;
            transition: all 0.4s ease;
            box-shadow: var(--card-shadow);
            height: 100%;
        }

        .action-card:hover {
            transform: translateY(-12px);
            border-color: var(--primary);
            box-shadow: 0 30px 60px rgba(255, 193, 7, 0.15);
        }

        .icon-circle {
            width: 80px; height: 80px;
            background: #fff9e6;
            color: var(--primary);
            border-radius: 25px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 25px;
            font-size: 32px;
            transition: 0.3s;
        }

        .action-card:hover .icon-circle {
            background: var(--primary);
            color: white;
            transform: rotate(-5deg);
        }

        /* FAQ Tabs */
        .nav-pills .nav-link { color: var(--secondary); font-weight: 600; border-radius: 12px; margin: 0 5px; border: 1px solid #eee; }
        .nav-pills .nav-link.active { background: var(--primary); color: #000; border-color: var(--primary); }

        /* Form Styling */
        .topic-chip { cursor: pointer; transition: 0.3s; margin-right: 5px; margin-bottom: 10px; display: inline-block; font-size: 0.85rem; }
        .topic-chip:hover, .topic-chip.active { background: var(--primary) !important; color: #000 !important; border-color: var(--primary) !important; }

        .btn-submit {
            background: var(--secondary);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 18px;
            font-weight: 700;
            transition: 0.3s;
            width: 100%;
        }

        /* Floating Buttons */
        .whatsapp-btn {
            position: fixed;
            bottom: 30px; right: 30px;
            width: 65px; height: 65px;
            background: #25d366;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 32px;
            box-shadow: 0 10px 20px rgba(37, 211, 102, 0.3);
            z-index: 1000;
            text-decoration: none;
        }

        #scrollTopBtn {
            display: none;
            position: fixed;
            bottom: 110px; right: 35px;
            z-index: 99;
            background: var(--secondary);
            color: white;
            border: none;
            width: 55px; height: 55px;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<section class="help-hero">
    <div class="container animate__animated animate__fadeIn">
        <h1>Smart Home <span class="text-warning">Support</span></h1>
        <p class="mt-3 opacity-75">Aapki har mushkil ka hal, sirf ek click ki doori par.</p>
        
        <div class="search-container">
            <div class="input-group">
                <input type="text" class="form-control search-input" id="faqSearch" placeholder="Search for answers (e.g. refund, repair)..." onkeyup="searchFAQ()">
                <span class="position-absolute end-0 top-50 translate-middle-y me-4 text-muted"><i class="fas fa-search"></i></span>
            </div>
        </div>
    </div>
</section>

<div class="container action-grid">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="action-card">
                <div class="icon-circle"><i class="fas fa-file-invoice-dollar"></i></div>
                <h5 class="fw-bold">Billing Issues</h5>
                <p class="text-muted small">Payments aur refunds ki jankari.</p>
                <a href="#helpFAQ" class="btn btn-link text-warning fw-bold text-decoration-none p-0">Explore <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="action-card">
                <div class="icon-circle"><i class="fas fa-user-shield"></i></div>
                <h5 class="fw-bold">Safety First</h5>
                <p class="text-muted small">Verified professionals ki policy.</p>
                <a href="#helpFAQ" class="btn btn-link text-warning fw-bold text-decoration-none p-0">Read More <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="action-card">
                <div class="icon-circle"><i class="fas fa-headset"></i></div>
                <h5 class="fw-bold">Technical Help</h5>
                <p class="text-muted small">App ya booking mein koi dikkat?</p>
                <a href="#contact-section" class="btn btn-link text-warning fw-bold text-decoration-none p-0">Get Help <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>

<div class="container my-5 py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">How we solve your problems?</h2>
    </div>
    <div class="row text-center g-4 justify-content-center">
        <div class="col-6 col-md-2">
            <div class="step-number mb-3">1</div>
            <h6 class="fw-bold">Raise Ticket</h6>
        </div>
        <div class="col-6 col-md-2">
            <div class="step-number mb-3">2</div>
            <h6 class="fw-bold">Verification</h6>
        </div>
        <div class="col-6 col-md-2">
            <div class="step-number mb-3">3</div>
            <h6 class="fw-bold">Quick Fix</h6>
        </div>
        <div class="col-6 col-md-2">
            <div class="step-number mb-3">4</div>
            <h6 class="fw-bold">Feedback</h6>
        </div>
    </div>
</div>

<div class="container my-5" id="contact-section">
    <div class="row g-5">
        <div class="col-lg-7" id="helpFAQ">
            <h3 class="fw-bold mb-4">Common Questions</h3>
            
            <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-gen">General</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-pay">Payments</button></li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="tab-gen">
                    <div class="accordion" id="accGen">
                        <div class="accordion-item shadow-sm mb-3 border-0 rounded-4 overflow-hidden faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#f1">
                                    Booking cancel kaise karein?
                                </button>
                            </h2>
                            <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#accGen">
                                <div class="accordion-body text-muted">
                                    Aap 'My Bookings' section mein jaakar 'Cancel' button par click kar sakte hain. Refund 24-48 hours mein initiate ho jayega.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="tab-pay">
                    <div class="accordion" id="accPay">
                        <div class="accordion-item shadow-sm mb-3 border-0 rounded-4 overflow-hidden faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#f2">
                                    Kya payment cash mein de sakte hain?
                                </button>
                            </h2>
                            <div id="f2" class="accordion-collapse collapse show" data-bs-parent="#accPay">
                                <div class="accordion-body text-muted">
                                    Ji haan, aap Cash on Service ya Online Payment dono ka option choose kar sakte hain.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="p-4 p-md-5 bg-white rounded-5 shadow-lg border-0">
                <h4 class="fw-bold mb-2">Direct Message</h4>
                <p class="text-muted small mb-4">Quick Topic Select Karein:</p>
                
                <div class="mb-3">
                    <span class="badge rounded-pill bg-light text-dark p-2 px-3 border topic-chip" onclick="setSubject('Payment Issue', this)">💳 Payment</span>
                    <span class="badge rounded-pill bg-light text-dark p-2 px-3 border topic-chip" onclick="setSubject('Service Quality', this)">👨‍🔧 Quality</span>
                    <span class="badge rounded-pill bg-light text-dark p-2 px-3 border topic-chip" onclick="setSubject('App Bug', this)">📱 App Bug</span>
                </div>

                <form id="contactForm">
                    <input type="text" class="form-control bg-light border-0 p-3 mb-3" placeholder="Aapka Naam" required>
                    <input type="email" class="form-control bg-light border-0 p-3 mb-3" placeholder="Email Address" required>
                    <input type="text" id="subjectInput" class="form-control bg-light border-0 p-3 mb-3" placeholder="Subject">
                    <textarea class="form-control bg-light border-0 p-3 mb-4" rows="4" placeholder="Apni pareshani likhein..." required></textarea>
                    
                    <button type="submit" class="btn-submit" id="sendBtn">
                        <span>Send Message</span> <i class="fas fa-paper-plane ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-5 text-center">
        <div class="col-md-4">
            <div class="p-4 border-0 rounded-4 bg-white shadow-sm h-100">
                <i class="fas fa-phone-alt text-warning mb-3 fs-3"></i>
                <h6 class="fw-bold">24/7 Helpline</h6>
                <p class="text-muted mb-0">+91 98765 43210</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border-0 rounded-4 bg-white shadow-sm h-100">
                <i class="fas fa-envelope text-warning mb-3 fs-3"></i>
                <h6 class="fw-bold">Email Support</h6>
                <p class="text-muted mb-0">help@smarthome.com</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border-0 rounded-4 bg-white shadow-sm h-100">
                <i class="fas fa-headset text-warning mb-3 fs-3"></i>
                <h6 class="fw-bold">Live Chat</h6>
                <p class="text-muted mb-0">Available 9AM - 9PM</p>
            </div>
        </div>
    </div>
</div>

<a href="https://wa.me/919876543210" class="whatsapp-btn" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<button onclick="topFunction()" id="scrollTopBtn">
    <i class="fas fa-chevron-up"></i>
</button>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 1. Search FAQ Functionality
    function searchFAQ() {
        let input = document.getElementById('faqSearch').value.toLowerCase();
        let faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            let text = item.innerText.toLowerCase();
            item.style.display = text.includes(input) ? "block" : "none";
        });
    }

    // 2. Quick Topic Chip Function
    function setSubject(val, el) {
        document.getElementById('subjectInput').value = val;
        document.querySelectorAll('.topic-chip').forEach(c => c.classList.remove('active'));
        el.classList.add('active');
    }

    // 3. Scroll to Top Logic
    let scrollBtn = document.getElementById("scrollTopBtn");
    window.onscroll = function() {
        if (document.body.scrollTop > 400 || document.documentElement.scrollTop > 400) {
            scrollBtn.style.display = "block";
        } else {
            scrollBtn.style.display = "none";
        }
    };
    function topFunction() {
        window.scrollTo({top: 0, behavior: 'smooth'});
    }

    // 4. Form Submission Animation
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        let btn = document.getElementById('sendBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
        
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-check-circle"></i> Sent Successfully!';
            btn.style.background = "#28a745";
            this.reset();
            
            setTimeout(() => {
                btn.innerHTML = '<span>Send Message</span> <i class="fas fa-paper-plane ms-2"></i>';
                btn.style.background = "#0b1b4e";
                btn.disabled = false;
                document.querySelectorAll('.topic-chip').forEach(c => c.classList.remove('active'));
            }, 3000);
        }, 2000);
    });
</script>

</body>
</html>