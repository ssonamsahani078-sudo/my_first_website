<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Home Service Platform - Premium Welcome</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            /* Font changed to Poppins for a cleaner, modern feel */
            font-family: 'Poppins', sans-serif;
        }

        /* Background image ya color jo website par pehle se hoga */
        body {
            background: #f4f7f6; /* A slightly lighter, cleaner background */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden; /* Prevent scrolling when popup is active */
        }

        /* --- POPUP STYLING START --- */
        
        /* 1. Full Screen Overlay - Lighter for cleaner look */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* Subtle dark overlay with strong blur for focus */
            background: rgba(0, 0, 0, 0.4); 
            backdrop-filter: blur(10px); 
            -webkit-backdrop-filter: blur(10px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999; /* Sabse upar dikhne ke liye */
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        /* 2. Premium White Clean Card with Advanced Animation */
        .popup-card {
            /* Change from semi-transparent to solid clean white */
            background: #ffffff; 
            padding: 60px 40px; /* Increased padding for better breathing space */
            border-radius: 30px; /* Slightly smoother corners */
            text-align: center;
            /* Solid black text for maximum clarity */
            color: #2d3436; 
            max-width: 420px;
            width: 90%; /* Responsive width */
            
            /* Softer, more professional shadow */
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.03); /* Subtle border */
            
            /* --- KEY ANIMATION: Slide Up, Fade In, Subtle Spin --- */
            animation: modernPopIn 0.8s cubic-bezier(0.23, 1, 0.32, 1) forwards;
            opacity: 0; /* Starts hidden */
        }

        /* Keyframes for a premium "pop" entry */
        @keyframes modernPopIn {
            0% {
                opacity: 0;
                transform: translateY(50px) scale(0.9) rotateX(-10deg);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1) rotateX(0deg);
            }
        }

        /* Child elements animation delay (stagger effect) */
        .popup-card > * {
            opacity: 0;
            animation: fadeInUp 0.5s ease-out forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Fancy Waving Emoji Animation */
        .waving-emoji {
            font-size: 50px;
            margin-bottom: 20px;
            display: inline-block;
            animation: fadeInUp 0.5s ease-out forwards 0.4s, waveEmoji 1.5s ease-in-out infinite 1.5s;
            transform-origin: 70% 70%;
        }

        @keyframes waveEmoji {
            0%, 100% { transform: rotate(0deg); }
            20% { transform: rotate(-10deg); }
            40% { transform: rotate(10deg); }
            60% { transform: rotate(-10deg); }
            80% { transform: rotate(10deg); }
        }

        .popup-card h1 {
            font-size: 2.2rem; /* Slightly smaller for elegance */
            font-weight: 700;
            margin-bottom: 15px;
            color: #1a202c;
            text-shadow: none; /* Removed shadow for clean look */
            animation-delay: 0.6s; /* Title appears after emoji */
        }

        .popup-card p {
            font-size: 1rem;
            margin-bottom: 35px;
            line-height: 1.7;
            color: #636e72; /* Dark gray for soft reading */
            animation-delay: 0.8s; /* Text appears after title */
        }

        /* 3. Modern Interactive Button */
        .close-btn {
            /* Primary color changed to a clean, active blue */
            background: #3867d6;
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 15px; /* Softer button corners */
            cursor: pointer;
            width: 100%; /* Full width button for modern feel */
            box-shadow: 0 8px 20px rgba(56, 103, 214, 0.2);
            transition: all 0.3s ease;
            animation-delay: 1s; /* Button appears last */
        }

        .close-btn:hover {
            background: #2b55b7;
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(56, 103, 214, 0.3);
        }

        /* --- State when closing (via JS) --- */
        .popup-overlay.fade-out {
            opacity: 0;
            visibility: hidden;
        }

        /* --- POPUP STYLING END --- */

        /* Main Content Styling (Example) */
        .main-content {
            text-align: center;
        }
        .main-content h1 {
            color: #ccc;
            font-size: 3rem;
        }
    </style>
</head>
<body>

    <div id="welcomePopup" class="popup-overlay">
        <div class="popup-card">
            <div class="waving-emoji">👋</div>
            <h1>Welcome!</h1>
            <p>Aapka swagat hai hamare digital platform par. Chaliye, shuru karte hain aapka naya experience!</p>
            <button class="close-btn" onclick="hidePopup()">Get Started</button>
        </div>
    </div>

    <div class="main-content">
        <h1>Aapki Website Ka Content Yahan Hoga</h1>
        <p>Jaise hi aap button click karenge, ye visible ho jayega.</p>
    </div>

    <script>
        // Function jo button click par popup ko hide karega with smooth fade
        function hidePopup() {
            const popup = document.getElementById("welcomePopup");
            
            // Apply the fade-out class defined in CSS
            popup.classList.add("fade-out");
            
            // Allow scrolling on body again
            document.body.style.overflow = "auto";
            
            // Optional: Completely remove from DOM after animation finishes (0.5s)
            setTimeout(() => {
                popup.style.display = "none";
            }, 500);
        }
    </script>

</body>
</html>