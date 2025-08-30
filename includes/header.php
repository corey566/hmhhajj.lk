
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
        .header {
            background: linear-gradient(135deg, #006400, #004d00);
            color: white;
            padding: 100px 0 50px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><path fill="rgba(212, 175, 55, 0.1)" d="M50,0 L61,35 L100,35 L69,57 L80,100 L50,75 L20,100 L31,57 L0,35 L39,35 Z"/></svg>');
            background-repeat: repeat;
            opacity: 0.2;
        }
        .header-content {
            position: relative;
            z-index: 1;
        }
        h1 {
            font-family: 'Amiri', serif;
            font-size: 56px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #fff;
        }
        .tagline {
            font-size: 24px;
            color: #D4AF37;
            margin-bottom: 30px;
        }
        .nav {
            position: absolute;
            top: 20px;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 50px;
            z-index: 3;
        }
        .logo {
            font-family: 'Amiri', serif;
            font-size: 32px;
            font-weight: 700;
            color: #fff;
        }
        .logo span {
            color: #D4AF37;
        }
        .nav-links {
            display: flex;
            list-style: none;
        }
        .nav-links li {
            margin-left: 30px;
        }
        .nav-links a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: #D4AF37;
            transition: width 0.3s ease;
        }
        .nav-links a:hover {
            color: #D4AF37;
        }
        .nav-links a:hover::after {
            width: 100%;
        }
        .mobile-menu {
            display: none;
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 4;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
        }
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            .mobile-menu {
                display: block;
            }
            h1 {
                font-size: 42px;
            }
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
    <div class="header">
        <nav class="nav">
            <div class="logo">
                <img src="attached_assets/logo-removebg-preview_1756530947710.png" alt="HMH Hajj Logo" style="height: 40px; vertical-align: middle; margin-right: 10px;">
                HMH <span>Hajj Services</span>
            </div>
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
        </nav>
        
        <div class="header-content">
            <h1><?php echo isset($page_heading) ? $page_heading : 'HMH Hajj & Umrah Services'; ?></h1>
            <p class="tagline"><?php echo isset($page_tagline) ? $page_tagline : 'Your trusted Sri Lankan partner for sacred journeys since 1995'; ?></p>
        </div>
    </div>
