
<?php
$page_title = "Hajj Packages";
$page_heading = "Hajj Packages from Sri Lanka";
$page_tagline = "Complete Hajj packages departing from Bandaranaike International Airport";
include 'includes/header.php';
?>

<style>
    .package-card {
        background-color: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
    }
    .package-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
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
    .package-duration {
        font-size: 18px;
        color: #666;
        margin-bottom: 5px;
    }
    .feature-list {
        list-style: none;
        padding: 0;
    }
    .feature-item {
        display: flex;
        align-items: center;
        margin-bottom: 12px;
        padding: 5px 0;
    }
    .feature-icon {
        color: #006400;
        margin-right: 12px;
        width: 20px;
    }
</style>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">Choose Your Hajj Package</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Experience the spiritual journey of a lifetime with our carefully designed Hajj packages from Sri Lanka. All packages include flights from Colombo, accommodation, meals, and expert guidance.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Standard Package -->
            <div class="package-card">
                <div class="package-header">
                    <h3 class="package-name">Standard Hajj Package</h3>
                    <div class="package-duration">15-20 Days</div>
                    <p class="text-gray-600">Essential comfort for your sacred journey</p>
                </div>
                <div class="p-6">
                    <ul class="feature-list">
                        <li class="feature-item">
                            <i class="fas fa-plane feature-icon"></i>
                            <span>Return flights from Colombo</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-hotel feature-icon"></i>
                            <span>4-star hotel accommodation</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-utensils feature-icon"></i>
                            <span>Sri Lankan cuisine meals</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-bus feature-icon"></i>
                            <span>Transportation to holy sites</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-user-tie feature-icon"></i>
                            <span>Experienced Hajj guide</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-passport feature-icon"></i>
                            <span>Visa processing assistance</span>
                        </li>
                    </ul>
                </div>
                <div class="p-6 bg-gray-50">
                    <a href="contact.php" class="block w-full text-center bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">Contact for Details</a>
                </div>
            </div>
            
            <!-- Premium Package -->
            <div class="package-card">
                <div class="package-header">
                    <h3 class="package-name">Premium Hajj Package</h3>
                    <div class="package-duration">15-20 Days</div>
                    <p class="text-gray-600">Enhanced comfort and convenience</p>
                </div>
                <div class="p-6">
                    <ul class="feature-list">
                        <li class="feature-item">
                            <i class="fas fa-plane feature-icon"></i>
                            <span>Premium flights from Colombo</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-hotel feature-icon"></i>
                            <span>5-star hotel near Haram</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-utensils feature-icon"></i>
                            <span>Buffet meals & room service</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-car feature-icon"></i>
                            <span>Private air-conditioned transport</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-language feature-icon"></i>
                            <span>Sinhala/Tamil speaking guides</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-map-marked-alt feature-icon"></i>
                            <span>Ziyarat tours included</span>
                        </li>
                    </ul>
                </div>
                <div class="p-6 bg-gray-50">
                    <a href="contact.php" class="block w-full text-center bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">Contact for Details</a>
                </div>
            </div>
            
            <!-- VIP Package -->
            <div class="package-card">
                <div class="package-header">
                    <h3 class="package-name">VIP Hajj Package</h3>
                    <div class="package-duration">15-20 Days</div>
                    <p class="text-gray-600">Ultimate luxury and personalized service</p>
                </div>
                <div class="p-6">
                    <ul class="feature-list">
                        <li class="feature-item">
                            <i class="fas fa-crown feature-icon"></i>
                            <span>Business class flights</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-building feature-icon"></i>
                            <span>Luxury hotel suites</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-concierge-bell feature-icon"></i>
                            <span>24/7 concierge service</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-user-friends feature-icon"></i>
                            <span>Personal guide & assistant</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-stethoscope feature-icon"></i>
                            <span>Medical support available</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-shopping-bag feature-icon"></i>
                            <span>Shopping assistance</span>
                        </li>
                    </ul>
                </div>
                <div class="p-6 bg-gray-50">
                    <a href="contact.php" class="block w-full text-center bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">Contact for Details</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">What's Included in All Packages</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Every Hajj package includes essential services to ensure your pilgrimage is smooth and spiritually fulfilling</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <i class="fas fa-passport text-4xl text-green-600 mb-4"></i>
                <h3 class="text-xl font-bold text-green-800 mb-2">Visa Processing</h3>
                <p class="text-gray-600">Complete assistance with Saudi visa application and processing</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <i class="fas fa-book-open text-4xl text-green-600 mb-4"></i>
                <h3 class="text-xl font-bold text-green-800 mb-2">Pre-departure Training</h3>
                <p class="text-gray-600">Comprehensive seminars on Hajj rituals and preparation</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <i class="fas fa-headset text-4xl text-green-600 mb-4"></i>
                <h3 class="text-xl font-bold text-green-800 mb-2">24/7 Support</h3>
                <p class="text-gray-600">Round-the-clock assistance throughout your journey</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <i class="fas fa-shield-alt text-4xl text-green-600 mb-4"></i>
                <h3 class="text-xl font-bold text-green-800 mb-2">Travel Insurance</h3>
                <p class="text-gray-600">Comprehensive travel and medical insurance coverage</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
