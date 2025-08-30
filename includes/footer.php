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

        /* Custom Navbar style */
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

    <footer class="bg-green-900 text-white py-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-amiri font-bold mb-6 text-yellow-400">About HMH Hajj Services</h3>
                    <p class="text-white text-opacity-80 mb-4">HMH Hajj & Umrah Services has been serving the Sri Lankan Muslim community for over 25 years, providing exceptional pilgrimage services with complete peace of mind.</p>
                    <div class="flex space-x-4 mt-6">
                        <a href="#" class="w-10 h-10 rounded-full bg-white bg-opacity-20 flex items-center justify-center hover:bg-yellow-400 hover:text-green-900 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white bg-opacity-20 flex items-center justify-center hover:bg-yellow-400 hover:text-green-900 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white bg-opacity-20 flex items-center justify-center hover:bg-yellow-400 hover:text-green-900 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white bg-opacity-20 flex items-center justify-center hover:bg-yellow-400 hover:text-green-900 transition">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-bold mb-6 text-yellow-400">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="index.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Home</a></li>
                        <li><a href="about.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">About Us</a></li>
                        <li><a href="hajj-packages.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Hajj Packages</a></li>
                        <li><a href="umrah-packages.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Umrah Packages</a></li>
                        <li><a href="services.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Services</a></li>
                        <li><a href="resources.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Resources</a></li>
                        <li><a href="testimonials.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Testimonials</a></li>
                        <li><a href="contact.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Contact Us</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xl font-bold mb-6 text-yellow-400">Our Services</h3>
                    <ul class="space-y-3">
                        <li><a href="hajj-packages.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Hajj Packages from Colombo</a></li>
                        <li><a href="umrah-packages.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Umrah Packages from Sri Lanka</a></li>
                        <li><a href="services.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Luxury Accommodations</a></li>
                        <li><a href="services.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Airport Transfers</a></li>
                        <li><a href="services.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Expert Guidance</a></li>
                        <li><a href="services.php" class="text-white text-opacity-80 hover:text-yellow-400 transition">Visa Processing</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xl font-bold mb-6 text-yellow-400">Contact Us</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt text-yellow-400 mr-3"></i>
                            <span class="text-white text-opacity-80">No. 125, Galle Road, Colombo 03, Sri Lanka</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-phone-alt text-yellow-400 mr-3"></i>
                            <span class="text-white text-opacity-80">+94 11 234 5678</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-phone-alt text-yellow-400 mr-3"></i>
                            <span class="text-white text-opacity-80">+94 77 123 4567</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-yellow-400 mr-3"></i>
                            <span class="text-white text-opacity-80">info@lankahajj.lk</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-globe text-yellow-400 mr-3"></i>
                            <span class="text-white text-opacity-80">www.lankahajj.lk</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock text-yellow-400 mr-3"></i>
                            <span class="text-white text-opacity-80">Mon - Sat: 8:00 AM - 6:00 PM</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Partners Section -->
            <div class="border-t border-white border-opacity-20 mt-12 pt-8">
                <h3 class="text-xl font-bold mb-6 text-yellow-400 text-center">Our Partners & Certifications</h3>
                <div class="flex justify-center items-center space-x-8 mb-8 flex-wrap">
                    <div class="partner-logo">
                        <img src="https://reema.lk/wp-content/uploads/2025/04/iata.png" alt="IATA Certified" class="h-12 opacity-80 hover:opacity-100 transition">
                    </div>
                    <div class="partner-logo">
                        <img src="https://reema.lk/wp-content/uploads/2025/04/muslim.jpg" alt="Muslim Council" class="h-12 opacity-80 hover:opacity-100 transition">
                    </div>
                    <div class="partner-logo">
                        <img src="https://reema.lk/wp-content/uploads/2025/04/hajj_ministry.png" alt="Hajj Ministry" class="h-12 opacity-80 hover:opacity-100 transition">
                    </div>
                    <div class="partner-logo">
                        <img src="https://reema.lk/wp-content/uploads/2025/04/civil-avia.png" alt="Civil Aviation" class="h-12 opacity-80 hover:opacity-100 transition">
                    </div>
                    <div class="partner-logo">
                        <img src="https://reema.lk/wp-content/uploads/2025/04/TV-news-2.png" alt="Media Partner" class="h-12 opacity-80 hover:opacity-100 transition">
                    </div>
                </div>
            </div>

            <div class="border-t border-white border-opacity-20 pt-8 text-center">
                <p class="text-white text-opacity-60">© 2024 HMH Hajj & Umrah Services. All rights reserved. | Licensed by Tourism Development Authority of Sri Lanka</p>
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
</body>
</html>