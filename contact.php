
<?php
$page_title = "Contact Us";
$page_heading = "Contact Lanka Hajj Services";
$page_tagline = "Get in touch to start your sacred journey from Sri Lanka";

// Handle form submission
$success_message = '';
$error_message = '';

if ($_POST) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $pilgrimage_type = $_POST['pilgrimage_type'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if ($name && $email && $phone) {
        // Here you would typically save to database or send email
        $success_message = "Thank you for your inquiry! We will contact you within 24 hours.";
    } else {
        $error_message = "Please fill in all required fields.";
    }
}

include 'includes/header.php';
?>

<style>
    .contact-card {
        background-color: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
    }
    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    .contact-icon {
        font-size: 36px;
        color: #D4AF37;
        margin-bottom: 20px;
    }
    .form-input, .form-select, .form-textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 16px;
        transition: border-color 0.3s ease;
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        outline: none;
        border-color: #006400;
        box-shadow: 0 0 0 3px rgba(0, 100, 0, 0.1);
    }
</style>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <?php if ($success_message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-8 max-w-2xl mx-auto">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-8 max-w-2xl mx-auto">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Information -->
            <div>
                <h2 class="text-3xl font-amiri font-bold text-green-800 mb-8">Our Sri Lankan Offices</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="contact-card">
                        <i class="fas fa-building contact-icon"></i>
                        <h3 class="text-xl font-bold text-green-800 mb-3">Head Office - Colombo</h3>
                        <p class="text-gray-600">No. 125, Galle Road<br>Colombo 03, Sri Lanka</p>
                    </div>
                    
                    <div class="contact-card">
                        <i class="fas fa-phone-alt contact-icon"></i>
                        <h3 class="text-xl font-bold text-green-800 mb-3">Phone Numbers</h3>
                        <p class="text-gray-600">+94 11 234 5678<br>+94 77 123 4567</p>
                    </div>
                    
                    <div class="contact-card">
                        <i class="fas fa-envelope contact-icon"></i>
                        <h3 class="text-xl font-bold text-green-800 mb-3">Email</h3>
                        <p class="text-gray-600">info@lankahajj.lk<br>bookings@lankahajj.lk</p>
                    </div>
                    
                    <div class="contact-card">
                        <i class="fas fa-map-marker-alt contact-icon"></i>
                        <h3 class="text-xl font-bold text-green-800 mb-3">Branch Offices</h3>
                        <p class="text-gray-600">Kandy, Galle, Matara<br>Batticaloa, Ampara</p>
                    </div>
                </div>
                
                <div class="bg-green-50 rounded-lg p-6 mb-8">
                    <h3 class="text-xl font-bold text-green-800 mb-4">Office Hours</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="font-medium">Monday - Saturday</span>
                            <span class="text-green-600 font-medium">8:00 AM - 6:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Sunday</span>
                            <span class="text-green-600 font-medium">9:00 AM - 4:00 PM</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-medium">Public Holidays</span>
                            <span class="text-red-600 font-medium">Closed</span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold text-green-800 mb-4">Connect With Us</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white hover:bg-blue-700 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-12 h-12 rounded-full bg-green-500 flex items-center justify-center text-white hover:bg-green-600 transition">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" class="w-12 h-12 rounded-full bg-pink-600 flex items-center justify-center text-white hover:bg-pink-700 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-12 h-12 rounded-full bg-blue-400 flex items-center justify-center text-white hover:bg-blue-500 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Booking Form -->
            <div>
                <h2 class="text-3xl font-amiri font-bold text-green-800 mb-8">Inquiry Form</h2>
                
                <form method="POST" class="bg-gray-50 rounded-lg p-8 shadow-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2" for="name">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-input" placeholder="Your full name" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2" for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" class="form-input" placeholder="+94 77 123 4567" required>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-2" for="email">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-input" placeholder="your.email@gmail.com" required>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2" for="pilgrimage_type">Pilgrimage Type</label>
                            <select id="pilgrimage_type" name="pilgrimage_type" class="form-select">
                                <option value="">Select pilgrimage type</option>
                                <option value="hajj">Hajj</option>
                                <option value="umrah">Umrah</option>
                                <option value="both">Both Hajj & Umrah</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2" for="departure_city">Departure City</label>
                            <select id="departure_city" name="departure_city" class="form-select">
                                <option value="">Select city</option>
                                <option value="colombo">Colombo</option>
                                <option value="kandy">Kandy</option>
                                <option value="galle">Galle</option>
                                <option value="matara">Matara</option>
                                <option value="batticaloa">Batticaloa</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-2" for="travel_date">Preferred Travel Date</label>
                        <input type="date" id="travel_date" name="travel_date" class="form-input">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-2" for="message">Additional Information</label>
                        <textarea id="message" name="message" class="form-textarea" rows="4" placeholder="Tell us about your group size, special requirements, preferred language (Sinhala/Tamil/English), dietary needs, etc."></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-green-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-green-700 transition">
                        Submit Inquiry
                        <i class="fas fa-paper-plane ml-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-amiri font-bold text-green-800 mb-8 text-center">Find Our Colombo Office</h2>
        
        <div class="bg-white rounded-lg p-8 shadow-lg max-w-4xl mx-auto">
            <div class="bg-gray-200 rounded-lg h-96 flex items-center justify-center">
                <div class="text-center">
                    <i class="fas fa-map-marked-alt text-6xl text-green-700 mb-4"></i>
                    <p class="text-gray-600 text-lg">Interactive map showing our office location</p>
                    <p class="text-gray-500 mt-2">No. 125, Galle Road, Colombo 03, Sri Lanka</p>
                    <p class="text-gray-500">Near Liberty Plaza & Galle Face Green</p>
                </div>
            </div>
            
            <div class="mt-8 text-center">
                <h3 class="text-xl font-bold text-green-800 mb-4">How to Reach Us</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <i class="fas fa-bus text-green-600 text-2xl mb-2"></i>
                        <h4 class="font-semibold">By Bus</h4>
                        <p class="text-sm text-gray-600">Routes 1, 2, 3 from Pettah</p>
                    </div>
                    <div>
                        <i class="fas fa-train text-green-600 text-2xl mb-2"></i>
                        <h4 class="font-semibold">By Train</h4>
                        <p class="text-sm text-gray-600">Bambalapitiya Station (5 min walk)</p>
                    </div>
                    <div>
                        <i class="fas fa-car text-green-600 text-2xl mb-2"></i>
                        <h4 class="font-semibold">By Car</h4>
                        <p class="text-sm text-gray-600">Free parking available</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
