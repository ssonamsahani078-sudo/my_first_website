<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Smart Home Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --primary: #4f46e5; 
            --primary-light: #6366f1;
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #06b6d4 100%);
            --dark-bg: #1e1b4b; /* Elegant Deep Indigo */
            --input-bg: #f8fafc;
            --text-main: #0f172a;
        }

        body { 
            background: radial-gradient(circle at top right, #e2e8f0, #f1f5f9);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            min-height: 100vh;
        }

        .contact-section { padding: 80px 0; }

        /* Main Card - Floating Effect */
        .main-card {
            border: none;
            border-radius: 40px;
            box-shadow: 0 50px 100px -20px rgba(0,0,0,0.15);
            background: #fff;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        /* Info Side - Luxury Design */
        .info-side {
            background: var(--dark-bg);
            padding: 70px 50px;
            color: #fff;
            position: relative;
            z-index: 1;
        }

        .info-side::before {
            content: '';
            position: absolute;
            top: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: var(--primary);
            filter: blur(100px);
            opacity: 0.5;
            z-index: -1;
        }

        /* Form Side */
        .form-side { padding: 70px 60px; background: #ffffff; }

        .form-header h3 {
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--text-main);
        }

        .label-text {
            font-weight: 700;
            font-size: 11px;
            color: #64748b;
            margin-bottom: 12px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        /* Modern Input Styling */
        .input-group-custom { position: relative; margin-bottom: 30px; }

        .input-group-custom i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 18px;
        }

        .form-control-custom {
            width: 100%;
            padding: 18px 20px 18px 55px;
            border: 2px solid #f1f5f9;
            border-radius: 20px;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            background: var(--input-bg);
            color: var(--text-main);
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--primary-light);
            background: #fff;
            box-shadow: 0 15px 30px -10px rgba(79, 70, 229, 0.15);
            transform: scale(1.01);
        }

        .form-control-custom:focus + i {
            color: var(--primary);
            transform: translateY(-50%) scale(1.2);
        }

        /* Premium Button */
        .btn-submit {
            background: var(--primary-gradient);
            color: #fff;
            border: none;
            padding: 22px;
            border-radius: 22px;
            font-weight: 800;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            transition: all 0.4s ease;
            box-shadow: 0 20px 40px -10px rgba(79, 70, 229, 0.4);
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .btn-submit:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 30px 50px -10px rgba(79, 70, 229, 0.5);
        }

        .contact-item h6 { color: rgba(255,255,255,0.5); font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; }
        .contact-item p { font-weight: 600; font-size: 18px; margin-bottom: 35px; color: #fff; }

        /* Social Icons */
        .social-circle {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
            color: white;
            text-decoration: none;
        }

        .social-circle:hover {
            background: #fff;
            color: var(--primary);
            transform: translateY(-5px);
        }

        @media (max-width: 991px) {
            .info-side, .form-side { padding: 40px 30px; }
        }
    </style>
</head>
<body>

<section class="contact-section">
    <div class="container">
        <div class="main-card">
            <div class="row g-0">
                <div class="col-lg-4 info-side">
                    <h1 class="fw-bold mb-5" style="font-size: 3rem; line-height: 1;">Connect <br><span style="color: #06b6d4;">with us.</span></h1>
                    
                    <div class="contact-item">
                        <h6>Support Email</h6>
                        <p>hello@smarthome.com</p>
                    </div>
                    <div class="contact-item">
                        <h6>Direct Line</h6>
                        <p>+91 98765 43210</p>
                    </div>
                    <div class="contact-item">
                        <h6>Headquarters</h6>
                        <p>Cyber Hub, New Delhi</p>
                    </div>

                    <div class="socials mt-5 pt-4 d-flex gap-3">
                        <a href="#" class="social-circle"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-circle"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-circle"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                <div class="col-lg-8 form-side">
                    <div class="form-header mb-5">
                        <h3>Send us a Message</h3>
                        <p class="text-muted">Aapka ek message humare experts tak turant pahunchega.</p>
                    </div>

                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <span class="label-text">Full Name</span>
                                <div class="input-group-custom">
                                    <input type="text" name="name" class="form-control-custom" placeholder="Rahul Sharma" required>
                                    <i class="fas fa-user-circle"></i>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span class="label-text">Phone Number</span>
                                <div class="input-group-custom">
                                    <input type="text" name="phone" class="form-control-custom" placeholder="+91 00000 00000" required>
                                    <i class="fas fa-phone-smart"></i>
                                </div>
                            </div>
                        </div>

                        <span class="label-text">How can we help?</span>
                        <div class="input-group-custom">
                            <select name="service_type" class="form-control-custom" style="appearance: none; cursor: pointer;" required>
                                <option value="" disabled selected>Select a category</option>
                                <option>Electrician Services</option>
                                <option>Modern Plumbing</option>
                                <option>Deep Cleaning</option>
                                <option>Smart Automation</option>
                            </select>
                            <i class="fas fa-layer-group"></i>
                            <i class="fas fa-chevron-down" style="left: auto; right: 25px; font-size: 14px; opacity: 0.5;"></i>
                        </div>

                        <span class="label-text">Your Inquiry</span>
                        <div class="input-group-custom">
                            <textarea name="message" class="form-control-custom" rows="4" style="padding-left: 20px;" placeholder="Describe your requirement..." required></textarea>
                        </div>

                        <button type="submit" name="submit_contact" class="btn-submit">
                            SEND MESSAGE <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="index.php" class="text-decoration-none fw-bold" style="color: var(--primary); font-size: 13px;">
                            <i class="fas fa-chevron-left me-2"></i> Back to Smart Home Service
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>