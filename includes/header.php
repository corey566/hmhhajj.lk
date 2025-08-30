<?php
$site_name = "HMH Hajj & Umrah Services";
$site_tagline = "Your trusted Sri Lankan partner for sacred journeys";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . $site_name : $site_name; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/animations.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Montserrat', sans-serif;
            color: #333;
            background-color: #f8f8f8;
        }

        /* Navigation Styles */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(0, 100, 0, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .nav.scrolled {
            background: rgba(0, 100, 0, 0.98);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }

        .logo {
            display: flex;
            align-items: center;
            font-family: 'Amiri', serif;
            font-size: 28px;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .logo img {
            height: 45px;
            width: auto;
            margin-right: 12px;
            filter: brightness(1.1);
        }

        .logo span {
            color: #D4AF37;
            margin-left: 5px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            align-items: center;
        }

        .nav-links li {
            margin: 0 20px;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            padding: 8px 16px;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-links a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.2), transparent);
            transition: left 0.5s ease;
        }

        .nav-links a:hover::before {
            left: 100%;
        }

        .nav-links a:hover {
            color: #D4AF37;
            background: rgba(212, 175, 55, 0.1);
            transform: translateY(-2px);
        }

        .mobile-menu {
            display: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            padding: 8px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .mobile-menu:hover {
            background: rgba(212, 175, 55, 0.2);
        }

        /* Header Content Styles */
        .header {
            background: linear-gradient(135deg, rgba(0, 100, 0, 0.9), rgba(0, 77, 0, 0.9)), 
                        url('https://sfile.chatglm.cn/images-ppt/10f5367ad7e3.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding: 120px 0 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
            min-height: 60vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 50%, rgba(212, 175, 55, 0.15) 0%, transparent 70%);
            pointer-events: none;
        }

        .header-content {
            position: relative;
            z-index: 2;
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 30px;
        }

        .header-content h1 {
            font-family: 'Amiri', serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            margin-bottom: 25px;
            color: #fff;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
            line-height: 1.2;
            animation: fadeInUp 1s ease-out;
        }

        .tagline {
            font-size: clamp(1.1rem, 2.5vw, 1.5rem);
            color: #D4AF37;
            margin-bottom: 35px;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);
            font-weight: 400;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.4;
            animation: fadeInUp 1s ease-out 0.3s both;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-container {
                padding: 0 20px;
            }

            .nav-links {
                display: none;
            }

            .mobile-menu {
                display: block;
            }

            .logo {
                font-size: 24px;
            }

            .logo img {
                height: 35px;
            }

            .header {
                padding: 100px 0 60px;
                background-attachment: scroll;
            }

            .header-content {
                padding: 0 20px;
            }
        }

        @media (max-width: 480px) {
            .nav-container {
                padding: 0 15px;
            }

            .logo {
                font-size: 20px;
            }

            .logo img {
                height: 30px;
                margin-right: 8px;
            }

            .header-content {
                padding: 0 15px;
            }
        }

        /* Scroll indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            color: #D4AF37;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateX(-50%) translateY(0);
            }
            40% {
                transform: translateX(-50%) translateY(-10px);
            }
            60% {
                transform: translateX(-50%) translateY(-5px);
            }
        }

        /* Mobile Navigation Styles */
        .mobile-nav {
            display: none;
            position: fixed;
            top: 0;
            right: -100%;
            width: 70%;
            height: 100vh;
            background: rgba(0, 77, 0, 0.98);
            backdrop-filter: blur(15px);
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            z-index: 999;
            transition: right 0.5s ease;
            box-shadow: -2px 0 20px rgba(0, 0, 0, 0.2);
        }

        .mobile-nav.active {
            right: 0;
        }

        .mobile-nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            font-size: 18px;
            margin: 15px 0;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .mobile-nav a:hover {
            background: rgba(212, 175, 55, 0.2);
            color: #D4AF37;
            transform: translateY(-2px);
        }

        /* Specific styles for "Book Now" button in mobile nav */
        .mobile-nav a[style*="background: linear-gradient(45deg, #fbbf24, #f59e0b)"] {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .mobile-nav a[style*="background: linear-gradient(45deg, #fbbf24, #f59e0b)"]:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);
        }

    </style>
</head>
<body>
    <!-- Loading Animation -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-content">
            <div class="plane-animation">
                <div class="city-skyline">
                    <div class="city-buildings"></div>
                </div>
                <div class="flying-plane">
                    <i class="fas fa-plane"></i>
                </div>
            </div>
            <div class="loading-text">HMH Hajj Services</div>
            <div class="loading-subtext">Preparing your sacred journey...</div>
        </div>
    </div>
    <!-- Navigation -->
    <nav class="nav" id="navbar">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <img src="attached_assets/logo-removebg-preview_1756530947710.png" alt="HMH Hajj Logo">
                HMH<span>Hajj Services</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="hajj-packages.php">Hajj Packages</a></li>
                <li><a href="umrah-packages.php">Umrah Packages</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="resources.php">Resources</a></li>
                <li><a href="testimonials.php">Testimonials</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            <div class="mobile-menu">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <!-- Header Content -->
    <div class="header">
        <div class="header-content">
            <h1><?php echo isset($page_heading) ? $page_heading : 'HMH Hajj & Umrah Services'; ?></h1>
            <p class="tagline"><?php echo isset($page_tagline) ? $page_tagline : 'Your trusted Sri Lankan partner for sacred journeys since 1995'; ?></p>
        </div>
        <div class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div class="mobile-nav" id="mobileNav">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="hajj-packages.php">Hajj Packages</a>
        <a href="umrah-packages.php">Umrah Packages</a>
        <a href="services.php">Services</a>
        <a href="testimonials.php">Reviews</a>
        <a href="resources.php">Resources</a>
        <a href="contact.php" style="background: linear-gradient(45deg, #fbbf24, #f59e0b); color: #1e40af; border-radius: 8px; margin-top: 10px;">Book Now</a>
    </div>

    <script>
        // Navigation scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        document.querySelector('.mobile-menu').addEventListener('click', function() {
            const mobileNav = document.getElementById('mobileNav');
            mobileNav.classList.toggle('active');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const mobileNav = document.getElementById('mobileNav');
            const mobileMenu = document.querySelector('.mobile-menu');

            if (!mobileNav.contains(e.target) && !mobileMenu.contains(e.target)) {
                mobileNav.classList.remove('active');
            }
        });

        // Hide loading overlay after page loads
        window.addEventListener('load', function() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                setTimeout(() => {
                    loadingOverlay.style.opacity = '0';
                    setTimeout(() => {
                        loadingOverlay.style.display = 'none';
                    }, 500);
                }, 800);
            }
        });
    </script>

    <!-- Main content starts here -->