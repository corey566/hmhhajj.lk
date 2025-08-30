
<?php
$page_title = "Resources";
$page_heading = "Hajj & Umrah Resources";
$page_tagline = "Essential information and guidance for your sacred journey";
include 'includes/header.php';
?>

<style>
    .resource-card {
        background-color: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
    }
    .resource-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }
    .resource-icon {
        font-size: 36px;
        color: #D4AF37;
        margin-bottom: 20px;
    }
    .resource-title {
        font-size: 22px;
        font-weight: 600;
        color: #006400;
        margin-bottom: 15px;
    }
</style>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">Educational Resources</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Comprehensive guides and information to help you prepare for your Hajj or Umrah journey</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="resource-card">
                <i class="fas fa-book-open resource-icon"></i>
                <h3 class="resource-title">Hajj Guide</h3>
                <p class="text-gray-600 mb-4">Complete step-by-step guide to performing Hajj, including all rituals, supplications, and important dates.</p>
                <a href="#" class="text-green-600 font-semibold hover:text-green-700">Download PDF</a>
            </div>
            
            <div class="resource-card">
                <i class="fas fa-mosque resource-icon"></i>
                <h3 class="resource-title">Umrah Guide</h3>
                <p class="text-gray-600 mb-4">Detailed instructions for performing Umrah, including preparation, rituals, and recommended supplications.</p>
                <a href="#" class="text-green-600 font-semibold hover:text-green-700">Download PDF</a>
            </div>
            
            <div class="resource-card">
                <i class="fas fa-suitcase resource-icon"></i>
                <h3 class="resource-title">Packing Checklist</h3>
                <p class="text-gray-600 mb-4">Essential items to pack for your pilgrimage, including religious items, clothing, and personal necessities.</p>
                <a href="#" class="text-green-600 font-semibold hover:text-green-700">Download PDF</a>
            </div>
            
            <div class="resource-card">
                <i class="fas fa-pray resource-icon"></i>
                <h3 class="resource-title">Duas & Supplications</h3>
                <p class="text-gray-600 mb-4">Collection of important prayers and supplications for different stages of Hajj and Umrah in Arabic with translations.</p>
                <a href="#" class="text-green-600 font-semibold hover:text-green-700">Download PDF</a>
            </div>
            
            <div class="resource-card">
                <i class="fas fa-map-marked-alt resource-icon"></i>
                <h3 class="resource-title">Holy Sites Map</h3>
                <p class="text-gray-600 mb-4">Detailed maps of Makkah and Madinah showing important locations, hotels, and transportation routes.</p>
                <a href="#" class="text-green-600 font-semibold hover:text-green-700">Download PDF</a>
            </div>
            
            <div class="resource-card">
                <i class="fas fa-first-aid resource-icon"></i>
                <h3 class="resource-title">Health & Safety Tips</h3>
                <p class="text-gray-600 mb-4">Important health advice, vaccination requirements, and safety guidelines for pilgrims traveling from Sri Lanka.</p>
                <a href="#" class="text-green-600 font-semibold hover:text-green-700">Download PDF</a>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-gray-100">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-amiri font-bold text-green-800 mb-4">Pre-departure Information</h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">Important information for Sri Lankan pilgrims before departure</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <div class="bg-white rounded-lg p-8 shadow-lg">
                <h3 class="text-2xl font-bold text-green-800 mb-6">Required Documents</h3>
                <ul class="space-y-3">
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-600 mr-3"></i>
                        <span>Valid Sri Lankan passport (minimum 6 months validity)</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-600 mr-3"></i>
                        <span>Saudi visa (we assist with processing)</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-600 mr-3"></i>
                        <span>Vaccination certificates (Meningitis, COVID-19)</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-600 mr-3"></i>
                        <span>Travel insurance documents</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-check text-green-600 mr-3"></i>
                        <span>Flight tickets and hotel confirmations</span>
                    </li>
                </ul>
            </div>
            
            <div class="bg-white rounded-lg p-8 shadow-lg">
                <h3 class="text-2xl font-bold text-green-800 mb-6">Important Reminders</h3>
                <ul class="space-y-3">
                    <li class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                        <span>Arrive at airport 3 hours before departure</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                        <span>Keep all documents in hand luggage</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                        <span>Inform bank about international travel</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                        <span>Carry emergency contact information</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                        <span>Download offline maps and translation apps</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
