
<?php
$page_title = "Home";
$page_heading = "HMH Hajj & Umrah Services";
$page_tagline = "Your trusted Sri Lankan partner for sacred journeys since 1995";
include 'includes/header.php';
?>

<style>
    .hero {
        position: relative;
        height: 100vh;
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://sfile.chatglm.cn/images-ppt/10f5367ad7e3.jpg');
        background-size: cover;
        background-position: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: white;
        text-align: center;
    }
    .hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(0, 100, 0, 0.3), rgba(212, 175, 55, 0.3));
        z-index: 1;
    }
    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        padding: 0 20px;
    }
    .cta-button {
        display: inline-block;
        background-color: #D4AF37;
        color: #fff;
        padding: 15px 40px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 600;
        font-size: 18px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        margin-top: 30px;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }
    .cta-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s ease;
        z-index: -1;
    }
    .cta-button:hover::before {
        left: 100%;
    }
    .cta-button:hover {
        background-color: #b8941f;
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }
    .features {
        position: absolute;
        bottom: 150px;
        left: 0;
        width: 100%;
        display: flex;
        justify-content: center;
        z-index: 2;
        gap: 50px;
    }
    .feature {
        display: flex;
        flex-direction: column;
        align-items: center;
        color: #fff;
        text-align: center;
    }
    .feature i {
        font-size: 36px;
        margin-bottom: 10px;
        color: #D4AF37;
    }
    .package-card {
        background-color: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        height: 100%;
        position: relative;
    }
    .package-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.1), transparent);
        transition: left 0.6s ease;
        z-index: 1;
    }
    .package-card:hover::before {
        left: 100%;
    }
    .package-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }
    .package-header {
        padding: 25px;
        text-align: center;
        background: linear-gradient(135deg, #f0f8f0, #e8f5e9);
        border-bottom: 3px solid #006400;
    }
    .package-name {
        font-family: 'Amiri', serif;
        font-size: 28px;
        font-weight: 700;
        color: #006400;
        margin-bottom: 10px;
    }
    .package-price {
        font-size: 24px;
        font-weight: 600;
        color: #D4AF37;
        margin-bottom: 5px;
    }
    .benefit-card {
        background-color: white;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
    }
    .benefit-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    .benefit-icon {
        font-size: 48px;
        color: #D4AF37;
        margin-bottom: 20px;
    }
    .testimonial-card {
        background-color: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
    }
    .testimonial-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
</style>

<!-- Hero Section -->
<div class="hero">
    <div class="hero-content">
        <h1 class="text-5xl font-bold mb-6">Begin Your Sacred Journey from Sri Lanka</h1>
        <p class="text-xl mb-8">Experience the spiritual pilgrimage of a lifetime with HMH - Sri Lanka's most trusted Hajj & Umrah service provider</p>
        <a href="contact.php" class="cta-button animated-button pulse">Book Your Journey</a>
    </div>
    
    <div class="features">
        <div class="feature">
            <i class="fas fa-plane"></i>
            <span>Direct Flights from Colombo</span>
        </div>
        <div class="feature">
            <i class="fas fa-hotel"></i>
            <span>5-Star Accommodations</span>
        </div>
        <div class="feature">
            <i class="fas fa-user-friends"></i>
            <span>Sinhala & Tamil Guides</span>
        </div>
        <div class="feature">
            <i class="fas fa-shield-alt"></i>
            <span>Licensed by Tourism Authority</span>
        </div>
    </div>
</div>

<!-- Featured Packages Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">Featured Packages from Sri Lanka</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Discover our most popular Hajj and Umrah packages designed specifically for Sri Lankan pilgrims, departing from Bandaranaike International Airport</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Hajj Package -->
            <div class="package-card animated-card scroll-slide-left">
                <div class="package-header">
                    <h3 class="package-name">Hajj Package 2024</h3>
                    
                    <div class="text-gray-600">15-20 Days from Colombo</div>
                </div>
                <div class="p-6">
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Direct SriLankan Airlines flights</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>5-star hotels near Haram</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Sri Lankan cuisine included</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Sinhala/Tamil speaking guides</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Complete visa assistance</span>
                        </li>
                    </ul>
                </div>
                <div class="p-6 bg-gray-50">
                    <a href="hajj-packages.php" class="block w-full text-center bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">View Hajj Packages</a>
                </div>
            </div>
            
            <!-- Umrah Package -->
            <div class="package-card animated-card scroll-slide-right">
                <div class="package-header">
                    <h3 class="package-name">Umrah Package</h3>
                    
                    <div class="text-gray-600">7-14 Days from Colombo</div>
                </div>
                <div class="p-6">
                    <ul class="space-y-3">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Convenient departure times</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Quality hotel accommodations</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Ziyarat tours included</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>Group & individual options</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-600 mr-3"></i>
                            <span>24/7 Sri Lankan support</span>
                        </li>
                    </ul>
                </div>
                <div class="p-6 bg-gray-50">
                    <a href="umrah-packages.php" class="block w-full text-center bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">View Umrah Packages</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">Why Choose HMH Hajj Services</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">As Sri Lanka's leading Hajj & Umrah service provider, we understand the unique needs of Sri Lankan pilgrims</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="benefit-card animated-card scroll-fade-in floating">
                <i class="fas fa-award benefit-icon pulse"></i>
                <h3 class="text-xl font-bold text-green-800 mb-4">25+ Years Serving Sri Lanka</h3>
                <p class="text-gray-600">Trusted by thousands of Sri Lankan families across Colombo, Kandy, Galle, and all provinces with unmatched experience in pilgrimage services.</p>
            </div>
            
            <div class="benefit-card animated-card scroll-fade-in floating" style="animation-delay: 0.2s;">
                <i class="fas fa-language benefit-icon pulse"></i>
                <h3 class="text-xl font-bold text-green-800 mb-4">Local Language Support</h3>
                <p class="text-gray-600">Complete support in Sinhala, Tamil, and English with guides who understand Sri Lankan culture and dietary preferences.</p>
            </div>
            
            <div class="benefit-card animated-card scroll-fade-in floating" style="animation-delay: 0.4s;">
                <i class="fas fa-certificate benefit-icon pulse"></i>
                <h3 class="text-xl font-bold text-green-800 mb-4">Government Licensed</h3>
                <p class="text-gray-600">Fully licensed by the Tourism Development Authority of Sri Lanka and registered with the Ministry of Religious Affairs.</p>
            </div>
        </div>
    </div>
</section>

<!-- Partners & Certifications Section -->
<section class="py-16 bg-green-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">Our Partners & Certifications</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Trusted and certified by leading organizations in Sri Lanka and internationally</p>
        </div>
        
        <div class="flex justify-center items-center space-x-12 flex-wrap">
            <div class="partner-logo-container animated-card scroll-fade-in">
                <img src="https://reema.lk/wp-content/uploads/2025/04/iata.png" alt="IATA Certified" class="h-16 opacity-70 hover:opacity-100 transition filter grayscale hover:grayscale-0">
                <p class="text-sm text-gray-600 mt-2 text-center">IATA Certified</p>
            </div>
            <div class="partner-logo-container animated-card scroll-fade-in" style="animation-delay: 0.1s;">
                <img src="https://reema.lk/wp-content/uploads/2025/04/muslim.jpg" alt="Muslim Council Sri Lanka" class="h-16 opacity-70 hover:opacity-100 transition filter grayscale hover:grayscale-0">
                <p class="text-sm text-gray-600 mt-2 text-center">Muslim Council</p>
            </div>
            <div class="partner-logo-container animated-card scroll-fade-in" style="animation-delay: 0.2s;">
                <img src="https://reema.lk/wp-content/uploads/2025/04/hajj_ministry.png" alt="Hajj Ministry" class="h-16 opacity-70 hover:opacity-100 transition filter grayscale hover:grayscale-0">
                <p class="text-sm text-gray-600 mt-2 text-center">Hajj Ministry</p>
            </div>
            <div class="partner-logo-container animated-card scroll-fade-in" style="animation-delay: 0.3s;">
                <img src="https://reema.lk/wp-content/uploads/2025/04/civil-avia.png" alt="Civil Aviation Authority" class="h-16 opacity-70 hover:opacity-100 transition filter grayscale hover:grayscale-0">
                <p class="text-sm text-gray-600 mt-2 text-center">Civil Aviation</p>
            </div>
            <div class="partner-logo-container animated-card scroll-fade-in" style="animation-delay: 0.4s;">
                <img src="https://reema.lk/wp-content/uploads/2025/04/TV-news-2.png" alt="Media Partner" class="h-16 opacity-70 hover:opacity-100 transition filter grayscale hover:grayscale-0">
                <p class="text-sm text-gray-600 mt-2 text-center">Media Partner</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">Sri Lankan Pilgrim Testimonials</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Hear from Sri Lankan families who have completed their sacred journey with us</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="testimonial-card">
                <p class="text-gray-600 italic mb-6">"Lanka Hajj Services made our dream of performing Hajj come true. The arrangements from Colombo were perfect, and having Sinhala-speaking guides made the journey so much more meaningful for our family."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-green-600"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-green-800">Ahmed Perera</h4>
                        <p class="text-gray-500">Colombo 07</p>
                        <div class="text-yellow-500">★★★★★</div>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <p class="text-gray-600 italic mb-6">"Excellent service from start to finish. They handled all visa procedures, and the flight from Bandaranaike was smooth. The hotel was close to Haram and the food was suitable for Sri Lankan taste."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-green-600"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-green-800">Fathima Nazeer</h4>
                        <p class="text-gray-500">Kandy</p>
                        <div class="text-yellow-500">★★★★★</div>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <p class="text-gray-600 italic mb-6">"As a family from Galle, we were worried about language barriers, but their Tamil-speaking coordinator made everything easy. Highly recommend for all Sri Lankan Muslims."</p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-green-600"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-green-800">Mohamed Maharoof</h4>
                        <p class="text-gray-500">Galle</p>
                        <div class="text-yellow-500">★★★★★</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
