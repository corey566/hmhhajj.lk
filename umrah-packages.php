
<?php
$page_title = "Umrah Packages";
$page_heading = "Umrah Packages from Sri Lanka";
$page_tagline = "Convenient Umrah packages departing from Bandaranaike International Airport";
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
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">Choose Your Umrah Package</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Embark on a spiritual journey with our thoughtfully designed Umrah packages from Sri Lanka. All packages include flights from Colombo, accommodation, and expert guidance.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- 7 Days Package -->
            <div class="package-card">
                <div class="package-header">
                    <h3 class="package-name">Express Umrah Package</h3>
                    <div class="package-duration">7 Days</div>
                    <p class="text-gray-600">Perfect for a quick spiritual journey</p>
                </div>
                <div class="p-6">
                    <ul class="feature-list">
                        <li class="feature-item">
                            <i class="fas fa-plane feature-icon"></i>
                            <span>Return flights from Colombo</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-hotel feature-icon"></i>
                            <span>3-star hotel accommodation</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-utensils feature-icon"></i>
                            <span>Daily breakfast included</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-shuttle-van feature-icon"></i>
                            <span>Airport transfers</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-user-tie feature-icon"></i>
                            <span>Group guide assistance</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-passport feature-icon"></i>
                            <span>Visa processing help</span>
                        </li>
                    </ul>
                </div>
                <div class="p-6 bg-gray-50">
                    <a href="contact.php" class="block w-full text-center bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">Contact for Details</a>
                </div>
            </div>
            
            <!-- 10 Days Package -->
            <div class="package-card">
                <div class="package-header">
                    <h3 class="package-name">Standard Umrah Package</h3>
                    <div class="package-duration">10 Days</div>
                    <p class="text-gray-600">Balanced spiritual experience</p>
                </div>
                <div class="p-6">
                    <ul class="feature-list">
                        <li class="feature-item">
                            <i class="fas fa-plane feature-icon"></i>
                            <span>Return flights from Colombo</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-hotel feature-icon"></i>
                            <span>4-star hotel near Haram</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-utensils feature-icon"></i>
                            <span>Half board meals</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-bus feature-icon"></i>
                            <span>Makkah-Madinah transport</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-map-marked-alt feature-icon"></i>
                            <span>Ziyarat tours included</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-language feature-icon"></i>
                            <span>Sinhala/Tamil guides</span>
                        </li>
                    </ul>
                </div>
                <div class="p-6 bg-gray-50">
                    <a href="contact.php" class="block w-full text-center bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">Contact for Details</a>
                </div>
            </div>
            
            <!-- 14 Days Package -->
            <div class="package-card">
                <div class="package-header">
                    <h3 class="package-name">Extended Umrah Package</h3>
                    <div class="package-duration">14 Days</div>
                    <p class="text-gray-600">Comprehensive spiritual journey</p>
                </div>
                <div class="p-6">
                    <ul class="feature-list">
                        <li class="feature-item">
                            <i class="fas fa-plane feature-icon"></i>
                            <span>Premium flights from Colombo</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-hotel feature-icon"></i>
                            <span>5-star hotel accommodation</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-utensils feature-icon"></i>
                            <span>Full board meals</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-car feature-icon"></i>
                            <span>Private transport available</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-book-open feature-icon"></i>
                            <span>Educational seminars</span>
                        </li>
                        <li class="feature-item">
                            <i class="fas fa-shopping-bag feature-icon"></i>
                            <span>Shopping tours included</span>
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
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">Umrah Package Features</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">All our Umrah packages are designed to provide you with a comfortable and spiritually enriching experience</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <i class="fas fa-clock text-4xl text-green-600 mb-4"></i>
                <h3 class="text-xl font-bold text-green-800 mb-2">Flexible Dates</h3>
                <p class="text-gray-600">Multiple departure dates throughout the year</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <i class="fas fa-users text-4xl text-green-600 mb-4"></i>
                <h3 class="text-xl font-bold text-green-800 mb-2">Group & Individual</h3>
                <p class="text-gray-600">Options for both group and individual travelers</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <i class="fas fa-mobile-alt text-4xl text-green-600 mb-4"></i>
                <h3 class="text-xl font-bold text-green-800 mb-2">24/7 Communication</h3>
                <p class="text-gray-600">Constant contact with your Sri Lankan coordinator</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <i class="fas fa-heart text-4xl text-green-600 mb-4"></i>
                <h3 class="text-xl font-bold text-green-800 mb-2">Spiritual Guidance</h3>
                <p class="text-gray-600">Expert guidance on Umrah rituals and prayers</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
