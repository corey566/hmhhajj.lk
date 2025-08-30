<?php
$page_title = "About Us";
$page_heading = "About HMH Hajj Services";
$page_tagline = "Your trusted Sri Lankan partner for sacred journeys since 1995";
include 'includes/header.php';
?>

<style>
    /* Existing styles */
    .stat-card {
        background-color: white;
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    .stat-number {
        font-family: 'Amiri', serif;
        font-size: 48px;
        font-weight: 700;
        color: #D4AF37;
        margin-bottom: 10px;
    }
    .stat-label {
        font-size: 18px;
        color: #555;
    }
    .value-card {
        background-color: white;
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }
    .value-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    .value-icon {
        font-size: 40px;
        color: #D4AF37;
        margin-bottom: 20px;
    }
    .value-title {
        font-size: 22px;
        font-weight: 600;
        color: #006400;
        margin-bottom: 15px;
    }
    .team-member {
        background-color: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }
    .team-member:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    .member-image {
        height: 250px;
        background-color: #eee;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .member-image i {
        font-size: 80px;
        color: #D4AF37;
    }
    .member-info {
        padding: 20px;
        text-align: center;
    }
    .member-name {
        font-size: 22px;
        font-weight: 600;
        color: #006400;
        margin-bottom: 5px;
    }
    .member-position {
        font-size: 16px;
        color: #D4AF37;
        margin-bottom: 15px;
    }
    .member-bio {
        font-size: 14px;
        color: #555;
        line-height: 1.5;
    }

    /* Animation Styles */
    .animated-card {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }
    .animated-card.scroll-fade-in {
        opacity: 1;
        transform: translateY(0);
    }

    /* Loading Animation */
    .loading-animation {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 64, 0, 0.9); /* Dark green overlay */
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        animation: fadeIn 1s forwards;
    }

    .plane {
        width: 150px;
        height: 80px;
        position: absolute;
        background: url('path/to/your/plane-image.png') no-repeat center center; /* Replace with your actual plane image */
        background-size: contain;
        animation: fly 10s linear infinite, lift 2s ease-in-out infinite alternate;
    }

    .city {
        position: absolute;
        bottom: 50px;
        width: 100%;
        height: 100px;
        background: url('path/to/your/cityscape-arab.png') repeat-x center bottom; /* Replace with your cityscape image */
        background-size: contain;
        animation: scrollCities 15s linear infinite;
    }

    @keyframes fly {
        0% {
            transform: translate(-1000px, -200px) scale(0.5);
            opacity: 0;
        }
        50% {
            transform: translate(0px, 0px) scale(1);
            opacity: 1;
        }
        100% {
            transform: translate(1000px, 200px) scale(0.5);
            opacity: 0;
        }
    }

    @keyframes lift {
        from {
            transform: translateY(0);
        }
        to {
            transform: translateY(-20px);
        }
    }

    @keyframes scrollCities {
        from {
            background-position: 0 0;
        }
        to {
            background-position: 500px 0; /* Adjust based on your cityscape image width */
        }
    }

    /* Partner Logos Styles */
    .partner-logo-container {
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .partner-logo-container:hover {
        transform: translateY(-5px);
    }
    .partner-logo-container img {
        max-height: 64px; /* Ensure logos fit well */
        filter: grayscale(100%);
        opacity: 0.7;
        transition: all 0.3s ease;
    }
    .partner-logo-container:hover img {
        filter: grayscale(0%);
        opacity: 1;
    }
</style>

<!-- Loading Animation Container -->
<div id="loading-animation-container" class="loading-animation">
    <div class="plane" style="left: 20%; top: 30%;"></div>
    <div class="city"></div>
</div>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row items-center gap-10">
            <div class="md:w-1/2">
                <h2 class="text-4xl font-amiri font-bold text-green-800 mb-6">Our Story</h2>
                <p class="text-lg mb-6 text-gray-600">
                    Founded in 1995, <span class="text-green-700 font-semibold">HMH Hajj & Umrah Services</span> has established itself as a premier Hajj & Umrah travel agency, dedicated to providing pilgrims with a seamless and spiritually enriching experience. Our deep understanding of the pilgrimage rituals, combined with our commitment to excellence, has made us the trusted choice for thousands of Sri Lankan Muslims.
                </p>
                <p class="text-lg mb-6 text-gray-600">
                    Our team consists of experienced professionals who have performed Hajj and Umrah multiple times, bringing firsthand knowledge and expertise to every aspect of your journey. We pride ourselves on our attention to detail, personalized service, and unwavering commitment to making your pilgrimage as comfortable and meaningful as possible.
                </p>
                <div class="bg-green-50 p-6 rounded-lg border-l-4 border-green-700">
                    <p class="text-green-800 italic">
                        "Our mission is to facilitate your sacred journey with excellence, integrity, and devotion, allowing you to focus completely on your spiritual experience."
                    </p>
                </div>
            </div>
            <div class="md:w-1/2">
                <img src="https://sfile.chatglm.cn/images-ppt/013e3b600d91.jpg" alt="Pilgrims at Kaaba" class="rounded-lg shadow-xl w-full">
            </div>
        </div>
    </div>
</section>

<!-- Partners & Certifications Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">Trusted & Certified</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Our partnerships and certifications ensure you receive the highest quality service for your sacred journey</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-8 items-center">
            <div class="partner-logo-container animated-card scroll-fade-in">
                <img src="https://reema.lk/wp-content/uploads/2025/04/iata.png" alt="IATA Certified" class="h-16 mx-auto opacity-70 hover:opacity-100 transition filter grayscale hover:grayscale-0">
                <p class="text-sm text-gray-600 mt-2 text-center">IATA Certified Agency</p>
            </div>
            <div class="partner-logo-container animated-card scroll-fade-in" style="animation-delay: 0.1s;">
                <img src="https://reema.lk/wp-content/uploads/2025/04/muslim.jpg" alt="Muslim Council Sri Lanka" class="h-16 mx-auto opacity-70 hover:opacity-100 transition filter grayscale hover:grayscale-0">
                <p class="text-sm text-gray-600 mt-2 text-center">Muslim Council Partner</p>
            </div>
            <div class="partner-logo-container animated-card scroll-fade-in" style="animation-delay: 0.2s;">
                <img src="https://reema.lk/wp-content/uploads/2025/04/hajj_ministry.png" alt="Hajj Ministry" class="h-16 mx-auto opacity-70 hover:opacity-100 transition filter grayscale hover:grayscale-0">
                <p class="text-sm text-gray-600 mt-2 text-center">Hajj Ministry Approved</p>
            </div>
            <div class="partner-logo-container animated-card scroll-fade-in" style="animation-delay: 0.3s;">
                <img src="https://reema.lk/wp-content/uploads/2025/04/civil-avia.png" alt="Civil Aviation Authority" class="h-16 mx-auto opacity-70 hover:opacity-100 transition filter grayscale hover:grayscale-0">
                <p class="text-sm text-gray-600 mt-2 text-center">Civil Aviation Licensed</p>
            </div>
            <div class="partner-logo-container animated-card scroll-fade-in" style="animation-delay: 0.4s;">
                <img src="https://reema.lk/wp-content/uploads/2025/04/TV-news-2.png" alt="Media Partner" class="h-16 mx-auto opacity-70 hover:opacity-100 transition filter grayscale hover:grayscale-0">
                <p class="text-sm text-gray-600 mt-2 text-center">Media Recognition</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Achievements Section -->
<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-amiri font-bold text-green-800 mb-12 text-center">Our Achievements</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="stat-card">
                <div class="stat-number">25+</div>
                <div class="stat-label">Years of Experience</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">50,000+</div>
                <div class="stat-label">Pilgrims Served</div>
            </div>
            <div class="stat-card animated-card scroll-fade-in" style="animation-delay: 0.2s;">
                <div class="stat-number counter" data-target="98">0</div>
                <div class="stat-label">Customer Satisfaction</div>
            </div>
            <div class="stat-card animated-card scroll-fade-in" style="animation-delay: 0.3s;">
                <div class="stat-number counter" data-target="4.9">0</div>
                <div class="stat-label">Expert Guides</div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-amiri font-bold text-green-800 mb-12 text-center">Our Core Values</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="value-card">
                <i class="fas fa-hands-helping value-icon"></i>
                <h3 class="value-title">Spiritual Focus</h3>
                <p class="text-gray-600">We prioritize the spiritual aspects of your pilgrimage, ensuring you can focus on worship and reflection.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-certificate value-icon"></i>
                <h3 class="value-title">Integrity</h3>
                <p class="text-gray-600">We operate with complete transparency and honesty in all our dealings and communications.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-award value-icon"></i>
                <h3 class="value-title">Excellence</h3>
                <p class="text-gray-600">We strive for excellence in every detail, from accommodations to transportation and guidance.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-amiri font-bold text-green-800 mb-12 text-center">Our Leadership Team</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="team-member">
                <div class="member-image">
                    <i class="fas fa-user"></i>
                </div>
                <div class="member-info">
                    <h3 class="member-name">Ahmed Hassan</h3>
                    <p class="member-position">Founder & CEO</p>
                    <p class="member-bio">With over 25 years of experience in organizing pilgrimages, Ahmed leads our team with wisdom and dedication.</p>
                </div>
            </div>
            <div class="team-member">
                <div class="member-image">
                    <i class="fas fa-user"></i>
                </div>
                <div class="member-info">
                    <h3 class="member-name">Fatima Al-Saud</h3>
                    <p class="member-position">Head of Operations</p>
                    <p class="member-bio">Fatima ensures every detail of your journey is perfectly arranged, drawing on her extensive experience in Saudi Arabia.</p>
                </div>
            </div>
            <div class="team-member">
                <div class="member-image">
                    <i class="fas fa-user"></i>
                </div>
                <div class="member-info">
                    <h3 class="member-name">Yusuf Rahman</h3>
                    <p class="member-position">Lead Spiritual Guide</p>
                    <p class="member-bio">Yusuf is a renowned scholar who has performed Hajj 15 times and provides invaluable guidance to our pilgrims.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Function to animate numbers
    function animateCounters() {
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const increment = target > count ? 10 : -10;
            const speed = Math.abs(target) / 200; // Adjust speed as needed

            const updateCount = () => {
                if ((increment > 0 && count < target) || (increment < 0 && count > target)) {
                    count += increment;
                    counter.innerText = count;
                    setTimeout(updateCount, speed);
                } else {
                    counter.innerText = target; // Ensure final value is exact
                }
            };
            updateCount();
        });
    }

    // Function to handle scroll animations
    function handleScrollAnimations() {
        const animatedCards = document.querySelectorAll('.animated-card');
        animatedCards.forEach(card => {
            const rect = card.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom >= 0) {
                card.classList.add('scroll-fade-in');
            }
        });
    }

    // Show loading animation initially
    document.addEventListener('DOMContentLoaded', () => {
        // Simulate page loading, then hide the animation
        setTimeout(() => {
            const loadingAnimationContainer = document.getElementById('loading-animation-container');
            if (loadingAnimationContainer) {
                loadingAnimationContainer.style.display = 'none';
            }
        }, 2000); // Adjust this duration to match your loading needs

        // Start animations when content is loaded
        animateCounters();
        handleScrollAnimations();
    });

    // Handle scroll events for animations
    window.addEventListener('scroll', handleScrollAnimations);

    // Add smooth scrolling for anchor links if any
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>