
<?php
$page_title = "Testimonials";
$page_heading = "Pilgrim Testimonials";
$page_tagline = "Hear from Sri Lankan families who completed their sacred journey with us";
include 'includes/header.php';
?>

<style>
    .testimonial-card {
        background-color: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
    }
    .testimonial-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    .quote-icon {
        color: #D4AF37;
        font-size: 36px;
        position: absolute;
        top: 20px;
        left: 30px;
    }
    .testimonial-text {
        font-style: italic;
        color: #555;
        margin-bottom: 20px;
        line-height: 1.6;
    }
    .customer-name {
        font-weight: 600;
        color: #006400;
        margin-bottom: 5px;
    }
    .customer-location {
        color: #666;
        font-size: 14px;
        margin-bottom: 10px;
    }
    .rating {
        color: #D4AF37;
    }
    .stat-item {
        background-color: white;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    .stat-item:hover {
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
</style>

<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">Our Achievements</h2>
            <p class="text-lg text-gray-600">Numbers that speak for our commitment to excellence</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Customer Satisfaction</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">50,000+</div>
                <div class="stat-label">Pilgrims Served</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">25+</div>
                <div class="stat-label">Years of Experience</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">4.9/5</div>
                <div class="stat-label">Average Rating</div>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">What Our Pilgrims Say</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Read testimonials from Sri Lankan families who have completed their Hajj and Umrah journeys with us</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="testimonial-card">
                <i class="fas fa-quote-left quote-icon"></i>
                <p class="testimonial-text pt-8">Lanka Hajj Services made our dream of performing Hajj come true. The arrangements from Colombo were perfect, and having Sinhala-speaking guides made the journey so much more meaningful for our family.</p>
                <div>
                    <h3 class="customer-name">Ahmed Perera</h3>
                    <p class="customer-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Colombo 07, Sri Lanka
                    </p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <i class="fas fa-quote-left quote-icon"></i>
                <p class="testimonial-text pt-8">Excellent service from start to finish. They handled all visa procedures, and the flight from Bandaranaike was smooth. The hotel was close to Haram and the food was suitable for Sri Lankan taste.</p>
                <div>
                    <h3 class="customer-name">Fathima Nazeer</h3>
                    <p class="customer-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Kandy, Sri Lanka
                    </p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <i class="fas fa-quote-left quote-icon"></i>
                <p class="testimonial-text pt-8">As a family from Galle, we were worried about language barriers, but their Tamil-speaking coordinator made everything easy. Highly recommend for all Sri Lankan Muslims.</p>
                <div>
                    <h3 class="customer-name">Mohamed Maharoof</h3>
                    <p class="customer-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Galle, Sri Lanka
                    </p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <i class="fas fa-quote-left quote-icon"></i>
                <p class="testimonial-text pt-8">The pre-departure training was extremely helpful. We felt well-prepared for our Umrah journey. The group coordination was excellent, and we made lifelong friends.</p>
                <div>
                    <h3 class="customer-name">Rashid Silva</h3>
                    <p class="customer-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Matara, Sri Lanka
                    </p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <i class="fas fa-quote-left quote-icon"></i>
                <p class="testimonial-text pt-8">Their 24/7 support was a blessing. When my elderly mother needed medical assistance, they arranged everything immediately. Truly caring and professional service.</p>
                <div>
                    <h3 class="customer-name">Zainab Fernando</h3>
                    <p class="customer-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Batticaloa, Sri Lanka
                    </p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
            
            <div class="testimonial-card">
                <i class="fas fa-quote-left quote-icon"></i>
                <p class="testimonial-text pt-8">The accommodation was excellent, transportation was comfortable, and the guides were knowledgeable. Our family's first Hajj experience was unforgettable thanks to Lanka Hajj Services.</p>
                <div>
                    <h3 class="customer-name">Ibrahim Rajapakse</h3>
                    <p class="customer-location">
                        <i class="fas fa-map-marker-alt"></i>
                        Ampara, Sri Lanka
                    </p>
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
