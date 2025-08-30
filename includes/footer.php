<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMH Hajj & Umrah Services</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ922qieZn0F04MvSI/Tq9Zz6yF6zP7/b0PxtD2j7v2n+v97V6UvT1K1J9X9Q==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Custom Font - Amiri -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <style>
        /* Custom styles for Tailwind CSS */
        body {
            font-family: 'Amiri', serif; /* Apply Amiri font as default */
            scroll-behavior: smooth; /* Enable smooth scrolling */
        }
        .font-amiri {
            font-family: 'Amiri', serif;
        }

        /* Loading animation styles */
        #loadingOverlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 1;
            transition: opacity 0.8s ease-in-out;
        }

        #loadingOverlay.fade-out {
            opacity: 0;
        }

        .spinner {
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid #facc15; /* Yellow color */
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Scroll animations */
        .scroll-fade-in, .scroll-slide-left, .scroll-slide-right {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .scroll-fade-in.visible, .scroll-slide-left.visible, .scroll-slide-right.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .scroll-slide-left.visible {
            transform: translateX(0);
        }

        .scroll-slide-right.visible {
            transform: translateX(0);
        }

        /* CustomNavbar style */
        #navbar.scrolled {
            background-color: rgba(15, 74, 35, 0.9); /* Darker green with opacity */
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            padding: 10px 0;
        }
        #navbar.scrolled .nav-links a {
            color: white !important;
        }
        #navbar.scrolled .nav-logo {
            color: white !important;
        }
        #navbar.scrolled .nav-logo img {
            filter: brightness(0) invert(1); /* Make logo white */
        }

        /* Responsive adjustments for mobile menu */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 70px; /* Adjust based on your header height */
                right: 20px;
                background-color: rgba(0, 0, 0, 0.8);
                padding: 20px;
                border-radius: 10px;
                width: 200px;
                z-index: 10;
            }
            .nav-links.active {
                display: flex;
            }
            .mobile-menu {
                display: block;
            }
        }

        /* Footer Styles */
        .footer {
            background: linear-gradient(135deg, #006400, #004d00);
            color: white;
            padding: 60px 0 20px;
            margin-top: 80px;
        }
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 30px;
        }
        .footer-section {
            margin-bottom: 40px;
        }
        .footer-section h3 {
            font-family: 'Amiri', serif;
            font-size: 24px;
            font-weight: 700;
            color: #D4AF37;
            margin-bottom: 20px;
        }
        .footer-section p, .footer-section li {
            margin-bottom: 10px;
            line-height: 1.6;
        }
        .footer-section ul {
            list-style: none;
            padding: 0;
        }
        .footer-section a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .footer-section a:hover {
            color: #D4AF37;
        }
        .footer-logo {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .footer-logo img {
            height: 50px;
            margin-right: 15px;
        }
        .footer-logo span {
            font-family: 'Amiri', serif;
            font-size: 28px;
            font-weight: 700;
            color: #D4AF37;
        }
        .partner-logos {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            flex-wrap: wrap;
            margin: 40px 0;
            padding: 20px 0;
            border-top: 1px solid rgba(212, 175, 55, 0.3);
            border-bottom: 1px solid rgba(212, 175, 55, 0.3);
        }
        .partner-logos img {
            height: 40px;
            filter: brightness(0) invert(1);
            opacity: 0.7;
            transition: opacity 0.3s ease;
        }
        .partner-logos img:hover {
            opacity: 1;
        }
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 20px;
            text-align: center;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
        }
        .contact-info {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .contact-info i {
            color: #D4AF37;
            margin-right: 10px;
            width: 20px;
        }
        @media (max-width: 768px) {
            .footer-content {
                padding: 0 20px;
            }
            .partner-logos {
                gap: 20px;
            }
            .partner-logos img {
                height: 35px;
            }
        }
    </style>
</head>
<body class="font-amiri">

    <!-- Loading Overlay -->
    <div id="loadingOverlay">
        <div class="spinner"></div>
    </div>

    <!-- Header Section -->
    <header id="navbar" class="fixed w-full top-0 left-0 z-50 py-4 transition-all duration-300 ease-in-out bg-transparent">
        <nav class="container mx-auto px-4 flex justify-between items-center">
            <div class="nav-logo flex items-center">
                <img src="https://reema.lk/wp-content/uploads/2025/04/LOGO-HJH-300x300.png" alt="HMH Hajj Logo" class="h-12 mr-4">
                <a href="index.php" class="text-3xl font-amiri font-bold text-white hover:text-yellow-400 transition">HMH Hajj</a>
            </div>
            <div class="nav-links hidden md:flex space-x-8">
                <a href="index.php" class="text-white hover:text-yellow-400 transition">Home</a>
                <a href="hajj-packages.php" class="text-white hover:text-yellow-400 transition">Hajj Packages</a>
                <a href="umrah-packages.php" class="text-white hover:text-yellow-400 transition">Umrah Packages</a>
                <a href="services.php" class="text-white hover:text-yellow-400 transition">Services</a>
                <a href="contact.php" class="text-white hover:text-yellow-400 transition">Contact Us</a>
            </div>
            <div class="mobile-menu md:hidden cursor-pointer">
                <i class="fas fa-bars text-white text-3xl"></i>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center text-center text-white overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="https://reema.lk/wp-content/uploads/2025/05/kaba-bg.jpg" alt="Background Image" class="w-full h-full object-cover object-center brightness-50">
        </div>
        <!-- Content -->
        <div class="relative z-10 container mx-auto px-4">
            <h1 class="text-6xl font-bold mb-6 font-amiri drop-shadow-lg">Embark on Your Spiritual Journey</h1>
            <p class="text-2xl mb-10 max-w-3xl mx-auto leading-relaxed">Experience the sanctity of Hajj and Umrah with HMH Hajj Services. We offer comprehensive packages from Sri Lanka with unparalleled service and spiritual guidance.</p>
            <a href="hajj-packages.php" class="inline-block bg-yellow-500 text-green-900 px-10 py-4 rounded-full font-semibold text-xl hover:bg-yellow-400 transition-all duration-300 shadow-lg">Explore Packages</a>
        </div>
    </section>


    <!-- Why Choose Us Section -->
    <section class="py-20 bg-gray-100">
        <div class="container mx-auto px-4">
            <h2 class="text-5xl font-amiri font-bold text-center mb-16 text-green-900">Why Choose HMH Hajj Services?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="text-center p-8 bg-white rounded-lg shadow-xl hover:shadow-2xl transition-all duration-300 scroll-fade-in">
                    <i class="fas fa-handshake text-5xl text-yellow-500 mb-6"></i>
                    <h3 class="text-3xl font-amiri font-bold mb-4 text-green-900">25+ Years of Experience</h3>
                    <p class="text-lg text-gray-700 leading-relaxed">We have been serving pilgrims for over two decades, ensuring a seamless and spiritually fulfilling journey.</p>
                </div>
                <div class="text-center p-8 bg-white rounded-lg shadow-xl hover:shadow-2xl transition-all duration-300 scroll-fade-in">
                    <i class="fas fa-mosque text-5xl text-yellow-500 mb-6"></i>
                    <h3 class="text-3xl font-amiri font-bold mb-4 text-green-900">Comprehensive Packages</h3>
                    <p class="text-lg text-gray-700 leading-relaxed">From Hajj to Umrah, we offer a wide range of packages tailored to your needs and budget.</p>
                </div>
                <div class="text-center p-8 bg-white rounded-lg shadow-xl hover:shadow-2xl transition-all duration-300 scroll-fade-in">
                    <i class="fas fa-users text-5xl text-yellow-500 mb-6"></i>
                    <h3 class="text-3xl font-amiri font-bold mb-4 text-green-900">Dedicated Support</h3>
                    <p class="text-lg text-gray-700 leading-relaxed">Our experienced team is committed to providing exceptional customer service and spiritual support throughout your pilgrimage.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Packages Section -->
    <section class="py-20 bg-green-800 text-white">
        <div class="container mx-auto px-4">
            <h2 class="text-5xl font-amiri font-bold text-center mb-16 font-bold">Featured Packages</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Hajj Package Card -->
                <div class="bg-white bg-opacity-10 p-8 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 scroll-slide-left">
                    <img src="https://reema.lk/wp-content/uploads/2025/04/mecca-madina.jpg" alt="Hajj Package" class="w-full h-64 object-cover rounded-t-lg mb-6">
                    <h3 class="text-4xl font-amiri font-bold mb-4 text-yellow-400">Hajj Al-Tamattu Package</h3>
                    <p class="text-lg text-white text-opacity-80 mb-6 leading-relaxed">Experience the spiritual fulfillment of Hajj with our meticulously planned Al-Tamattu package. Includes flights, luxury accommodation, guided tours, and visa assistance.</p>
                    <ul class="list-disc list-inside text-white text-opacity-80 mb-8 space-y-2">
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Round-trip Air Tickets</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>5-Star Hotel Accommodation</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Guided Ziyarahs in Mecca & Medina</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Hajj Visa Processing</li>
                    </ul>
                    <a href="hajj-packages.php" class="inline-block bg-yellow-500 text-green-900 px-8 py-3 rounded-full font-semibold text-lg hover:bg-yellow-400 transition">View Details</a>
                </div>
                <!-- Umrah Package Card -->
                <div class="bg-white bg-opacity-10 p-8 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 scroll-slide-right">
                    <img src="https://reema.lk/wp-content/uploads/2025/04/umrah-packages.jpg" alt="Umrah Package" class="w-full h-64 object-cover rounded-t-lg mb-6">
                    <h3 class="text-4xl font-amiri font-bold mb-4 text-yellow-400">Umrah Special Package</h3>
                    <p class="text-lg text-white text-opacity-80 mb-6 leading-relaxed">Perform your Umrah with peace of mind. Our special package covers flights, comfortable accommodation, and local transportation to spiritual sites.</p>
                    <ul class="list-disc list-inside text-white text-opacity-80 mb-8 space-y-2">
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Direct Flights to Jeddah/Medina</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>3-Star Hotel Accommodation</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Airport Transfers</li>
                        <li><i class="fas fa-check text-yellow-400 mr-2"></i>Umrah Visa Assistance</li>
                    </ul>
                    <a href="umrah-packages.php" class="inline-block bg-yellow-500 text-green-900 px-8 py-3 rounded-full font-semibold text-lg hover:bg-yellow-400 transition">View Details</a>
                </div>
            </div>
        </div>
    </section>


    <section class="py-16 bg-green-800 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl font-amiri font-bold mb-6">Ready for Your Sacred Journey with HMH Hajj?</h2>
            <p class="text-xl max-w-2xl mx-auto mb-8">Contact us today to book your Hajj or Umrah package from Colombo and experience the spiritual journey of a lifetime</p>
            <a href="contact.php" class="inline-block bg-yellow-500 text-green-900 px-8 py-3 rounded-full font-semibold text-lg hover:bg-yellow-400 transition">Book Now</a>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-content">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="attached_assets/logo-removebg-preview_1756530947710.png" alt="HMH Hajj Logo">
                        <span>HMH</span>
                    </div>
                    <p>Your trusted Sri Lankan partner for sacred journeys to Makkah and Madinah since 1995. We specialize in providing comprehensive Hajj and Umrah services for Sri Lankan pilgrims.</p>
                </div>

                <!-- Quick Links -->
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="hajj-packages.php">Hajj Packages</a></li>
                        <li><a href="umrah-packages.php">Umrah Packages</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="testimonials.php">Testimonials</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="footer-section">
                    <h3>Our Services</h3>
                    <ul>
                        <li><a href="#">Hajj Packages</a></li>
                        <li><a href="#">Umrah Packages</a></li>
                        <li><a href="#">Visa Processing</a></li>
                        <li><a href="#">Travel Insurance</a></li>
                        <li><a href="#">Hotel Booking</a></li>
                        <li><a href="#">Transportation</a></li>
                        <li><a href="#">Guided Tours</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-section">
                    <h3>Contact Information</h3>
                    <div class="contact-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>123 Galle Road, Colombo 03, Sri Lanka</span>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-phone"></i>
                        <span>+94 11 234 5678</span>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-whatsapp"></i>
                        <span>+94 77 123 4567</span>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-envelope"></i>
                        <span>info@hmhhajjservices.lk</span>
                    </div>
                    <div class="contact-info">
                        <i class="fas fa-clock"></i>
                        <span>Mon-Fri: 9AM-6PM, Sat: 9AM-2PM</span>
                    </div>
                </div>
            </div>

            <!-- Partner Logos -->
            <div class="partner-logos">
                <img src="https://reema.lk/wp-content/uploads/2025/04/iata.png" alt="IATA Certified">
                <img src="https://reema.lk/wp-content/uploads/2025/04/muslim.jpg" alt="Muslim Council Sri Lanka">
                <img src="https://reema.lk/wp-content/uploads/2025/04/hajj_ministry.png" alt="Hajj Ministry">
                <img src="https://reema.lk/wp-content/uploads/2025/04/civil-avia.png" alt="Civil Aviation Authority">
                <img src="https://reema.lk/wp-content/uploads/2025/04/TV-news-2.png" alt="Media Partner">
            </div>

            <div class="footer-bottom">
                <p>&copy; 2024 HMH Hajj & Umrah Services. All rights reserved. Licensed by Tourism Development Authority of Sri Lanka.</p>
                <p>Serving Sri Lankan pilgrims with trust and dedication since 1995.</p>
            </div>
        </div>
    </footer>

    <script>
        // Loading animation
        window.addEventListener('load', function() {
            setTimeout(() => {
                const loadingOverlay = document.getElementById('loadingOverlay');
                if (loadingOverlay) {
                    loadingOverlay.classList.add('fade-out');
                    setTimeout(() => {
                        loadingOverlay.style.display = 'none';
                    }, 800);
                }
            }, 2000);
        });

        //Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu').addEventListener('click', function() {
            const navLinks = document.querySelector('.nav-links');
            navLinks.classList.toggle('active');
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
    <script>
        // Scroll animations
        function animateOnScroll() {
            const animatedElements = document.querySelectorAll('.animated-card, .scroll-fade-in, .scroll-slide-left, .scroll-slide-right');

            animatedElements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;

                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('active');
                }
            });
        }

        // Counter animation
        function animateCounters() {
            const counters = document.querySelectorAll('.stat-number');

            counters.forEach(counter => {
                const target = parseInt(counter.innerText.replace(/[^\d]/g, ''));
                const count = +counter.innerText;
                const increment = target / 200;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(() => animateCounters(), 1);
                } else {
                    counter.innerText = target;
                }
            });
        }

        // Initialize animations
        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', () => {
            animateOnScroll();
            setTimeout(animateCounters, 1000);
        });
    </script>
</body>
</html>