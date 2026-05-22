<?php
/* Template Name: Home Page */

// Top of index.php - Form handling and Data Structure
$success_msg = '';
$error_msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
    $date = filter_input(INPUT_POST, 'event_date', FILTER_SANITIZE_SPECIAL_CHARS);
    $pincode = filter_input(INPUT_POST, 'pincode', FILTER_SANITIZE_SPECIAL_CHARS);
    $selected_service = filter_input(INPUT_POST, 'service', FILTER_SANITIZE_SPECIAL_CHARS);

    if ($name && $phone && $date && $pincode && $selected_service) {
        // Logic to send email or redirect to WhatsApp with data goes here
        $success_msg = "Thank you $name! Your quote request for $selected_service has been received. We will contact you at $phone shortly. Note: We require a 50% advance payment to finalize bookings.";
    } else {
        $error_msg = "Please fill in all required fields.";
    }
}

// Dry structure for all your services
$services = [
    "Surprises" => [
        "id" => "surprises",
        "icon" => "fa-gift",
        "items" => ["Proposals", "Birthdays", "Anniversaries", "Bride to be", "Flashmob", "Metro surprise", "Virtual wishes", "Mid night wishes"]
    ],
    "Décor" => [
        "id" => "decor",
        "icon" => "fa-holly-berry",
        "items" => ["Haldi décor", "Balloon décor", "Sangeet décor", "Flower décor", "Draping", "Car décor", "Baby shower"]
    ],
    "Special Effects" => [
        "id" => "sfx",
        "icon" => "fa-fire-alt",
        "items" => ["Cold fire", "Low fog", "Co2 jets", "Flower shower", "Snow effects", "Bubble machine", "Fire machines", "Lazer machine", "Smoke machine", "Paper confetti"]
    ],
    "Rentals & Entertainment" => [
        "id" => "rentals",
        "icon" => "fa-compact-disc",
        "items" => ["LED screen", "Sound", "Lighting", "Drone", "LC-500", "360 video booth", "Instant photo booth", "Magic photo booth", "Dance floor"]
    ],
    "Complete Services" => [
        "id" => "complete-services",
        "icon" => "fa-star",
        "items" => ["Weddings", "Corporate events", "School/college events", "Retirement parties", "Theme party"]
    ]
];

get_header(); ?>

<main class="pt-20"> <!-- Padding top to account for fixed navbar -->

    <!-- HERO SECTION -->
    <section class="relative bg-black h-screen min-h-[600px] flex items-center justify-center overflow-hidden">
        <!-- Placeholder for a looping promo video -->
        <div class="absolute inset-0 z-0 opacity-40">
            <div class="w-full h-full bg-gradient-to-br from-midnight via-gray-900 to-black"></div>
            <!-- Example integration point for video -->
            <!-- <video autoplay loop muted playsinline class="w-full h-full object-cover">
                <source src="your-promo-video.mp4" type="video/mp4">
            </video> -->
            <div class="absolute inset-0 bg-black bg-opacity-60"></div>
        </div>

        <div class="relative z-10 text-center px-4 max-w-5xl mx-auto">
            <h1 class="text-5xl md:text-7xl font-extrabold text-white mb-6 leading-tight drop-shadow-lg">
                Hyderabad’s Premier Event & <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-electric to-purple-400">Special Effects Planners</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-300 mb-10 max-w-3xl mx-auto">
                Transforming ordinary moments into unforgettable memories with premium decor, stunning SFX, and seamless event management.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-6">
                <a href="#quote-form" class="px-8 py-4 bg-electric text-white font-bold rounded-full hover:bg-purple-700 transition-all duration-300 shadow-[0_0_20px_rgba(138,43,226,0.5)] hover:shadow-[0_0_30px_rgba(138,43,226,0.8)] transform hover:-translate-y-1">
                    Get a Custom Quote
                </a>
                <a href="http://wa.me/919032537733?text=Hi%20Philia%20Events,%20I%20would%20like%20to%20get%20a%20quote%20for%20an%20event." target="_blank" rel="noopener noreferrer" class="px-8 py-4 bg-transparent border-2 border-green-500 text-green-400 font-bold rounded-full hover:bg-green-500 hover:text-white transition-all duration-300 flex items-center gap-2">
                    <i class="fab fa-whatsapp text-xl"></i> WhatsApp Us
                </a>
            </div>
        </div>
    </section>

    <!-- THE DYNAMIC SERVICES HUB -->
    <section class="py-20 bg-midnight" id="services">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">Our Premium Services</h2>
                <div class="w-24 h-1 bg-champagne mx-auto"></div>
            </div>

            <div class="space-y-24">
                <?php foreach ($services as $category_name => $category_data): ?>
                    <div id="<?php echo esc_attr($category_data['id']); ?>" class="scroll-mt-32">
                        <div class="flex items-center mb-8">
                            <i class="fas <?php echo esc_attr($category_data['icon']); ?> text-3xl text-electric mr-4 bg-gray-900 p-4 rounded-full border border-gray-800 shadow-[0_0_15px_rgba(138,43,226,0.3)]"></i>
                            <h3 class="text-3xl font-bold text-champagne"><?php echo esc_html($category_name); ?></h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                            <?php foreach ($category_data['items'] as $item): ?>
                                <div class="group bg-gray-900 rounded-xl p-6 border border-gray-800 hover:border-electric transition-all duration-300 transform hover:-translate-y-2 hover:shadow-[0_10px_30px_rgba(138,43,226,0.15)] flex flex-col justify-between h-full">
                                    <div class="mb-6">
                                        <h4 class="text-xl font-semibold text-white mb-2 group-hover:text-electric transition-colors"><?php echo esc_html($item); ?></h4>
                                    </div>
                                    <a href="#quote-form" onclick="document.getElementById('service_select').value='<?php echo esc_js($item); ?>';" class="inline-block w-full text-center py-2 px-4 bg-black border border-gray-700 text-gray-300 rounded hover:bg-electric hover:text-white hover:border-electric transition-colors duration-300 font-medium text-sm">
                                        Check Availability
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- THE "HOW IT WORKS" WORKFLOW -->
    <section class="py-20 bg-black border-y border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">How It Works</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">Our seamless 4-step process ensures a hassle-free experience from planning to execution.</p>
            </div>

            <div class="relative">
                <!-- Connecting line -->
                <div class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-gray-800 -translate-y-1/2 z-0"></div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                    <!-- Step 1 -->
                    <div class="bg-gray-900 p-8 rounded-2xl text-center border border-gray-800 relative">
                        <div class="w-16 h-16 bg-electric rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6 shadow-[0_0_15px_rgba(138,43,226,0.5)] relative z-10">1</div>
                        <h3 class="text-xl font-bold text-champagne mb-3">Share Your Vision</h3>
                        <p class="text-sm text-gray-400">Reach out via our Form or WhatsApp to discuss your event requirements.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="bg-gray-900 p-8 rounded-2xl text-center border border-gray-800 relative">
                        <div class="w-16 h-16 bg-electric rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6 shadow-[0_0_15px_rgba(138,43,226,0.5)] relative z-10">2</div>
                        <h3 class="text-xl font-bold text-champagne mb-3">Get Custom Quote</h3>
                        <p class="text-sm text-gray-400">Receive a detailed quote. Transport calculated separately (Hyderabad/Secunderabad).</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="bg-gray-900 p-8 rounded-2xl text-center border border-gray-800 relative">
                        <div class="w-16 h-16 bg-electric rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6 shadow-[0_0_15px_rgba(138,43,226,0.5)] relative z-10">3</div>
                        <h3 class="text-xl font-bold text-champagne mb-3">Lock the Date</h3>
                        <p class="text-sm text-gray-400">Confirm your booking with a 50% advance payment to secure our services.</p>
                    </div>

                    <!-- Step 4 -->
                    <div class="bg-gray-900 p-8 rounded-2xl text-center border border-gray-800 relative">
                        <div class="w-16 h-16 bg-electric rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6 shadow-[0_0_15px_rgba(138,43,226,0.5)] relative z-10">4</div>
                        <h3 class="text-xl font-bold text-champagne mb-3">We Execute</h3>
                        <p class="text-sm text-gray-400">Our professional team arrives on-site to execute flawless setups and effects.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS & TRUST -->
    <section class="py-20 bg-midnight">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-white mb-4">Trusted by the Best</h2>
                <p class="text-gray-400">Proudly serving top corporate clients including <strong>Spinny</strong> and <strong>Rel-Event</strong>.</p>
                <div class="mt-4 inline-flex items-center gap-2 bg-gray-900 px-6 py-2 rounded-full border border-gray-800">
                    <span class="text-yellow-400 flex gap-1">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </span>
                    <span class="text-white font-medium">5.0 on Google</span>
                    <a href="https://share.google/PESOJ3G00YQfNR138" target="_blank" class="text-blue-400 hover:text-blue-300 text-sm ml-2 underline">View Reviews</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Review 1 -->
                <div class="bg-gray-900 p-8 rounded-2xl border border-gray-800 relative">
                    <i class="fas fa-quote-left text-4xl text-gray-800 absolute top-4 left-4"></i>
                    <div class="relative z-10">
                        <div class="text-yellow-400 text-sm mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="text-gray-300 italic mb-6">"Philia Events made our corporate launch absolutely spectacular. The Co2 jets and lighting were perfectly timed. Highly recommended in Hyderabad!"</p>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-electric rounded-full flex items-center justify-center text-white font-bold">R</div>
                            <div>
                                <h4 class="text-white font-medium">Rahul K.</h4>
                                <p class="text-xs text-gray-500">Corporate Event</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Review 2 -->
                <div class="bg-gray-900 p-8 rounded-2xl border border-gray-800 relative">
                    <i class="fas fa-quote-left text-4xl text-gray-800 absolute top-4 left-4"></i>
                    <div class="relative z-10">
                        <div class="text-yellow-400 text-sm mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="text-gray-300 italic mb-6">"We hired them for a 360 video booth and cold fire effects for our wedding. The team was professional, on time, and delivered beyond expectations."</p>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-champagne rounded-full flex items-center justify-center text-black font-bold">P</div>
                            <div>
                                <h4 class="text-white font-medium">Priya S.</h4>
                                <p class="text-xs text-gray-500">Wedding</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Review 3 -->
                <div class="bg-gray-900 p-8 rounded-2xl border border-gray-800 relative">
                    <i class="fas fa-quote-left text-4xl text-gray-800 absolute top-4 left-4"></i>
                    <div class="relative z-10">
                        <div class="text-yellow-400 text-sm mb-4"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        <p class="text-gray-300 italic mb-6">"Best surprise planners! Organized a midnight birthday surprise with balloon decor that left my wife speechless. Thank you Philia team!"</p>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white font-bold">V</div>
                            <div>
                                <h4 class="text-white font-medium">Vikram M.</h4>
                                <p class="text-xs text-gray-500">Birthday Surprise</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PHP POST CONTACT FORM (The Conversion Engine) -->
    <section class="py-20 bg-black border-t border-gray-800" id="quote-form">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-900 p-8 md:p-12 rounded-3xl border border-gray-800 shadow-2xl relative overflow-hidden">
                <!-- Decorative background elements -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-electric opacity-10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-champagne opacity-5 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

                <div class="relative z-10">
                    <div class="text-center mb-10">
                        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Request a Custom Quote</h2>
                        <p class="text-gray-400">Fill out the form below and our team will get back to you with availability and pricing.</p>
                    </div>

                    <?php if (!empty($success_msg)): ?>
                        <div class="bg-green-900/50 border border-green-500 text-green-200 p-4 rounded-lg mb-8 text-center">
                            <i class="fas fa-check-circle mr-2"></i> <?php echo esc_html($success_msg); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error_msg)): ?>
                        <div class="bg-red-900/50 border border-red-500 text-red-200 p-4 rounded-lg mb-8 text-center">
                            <i class="fas fa-exclamation-circle mr-2"></i> <?php echo esc_html($error_msg); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>#quote-form" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Full Name *</label>
                                <input type="text" id="name" name="name" required class="w-full bg-black border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-electric focus:ring-1 focus:ring-electric transition-colors">
                            </div>
                            <!-- WhatsApp Number -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-300 mb-2">WhatsApp Number *</label>
                                <input type="tel" id="phone" name="phone" required pattern="[0-9]{10}" placeholder="10 digit number" class="w-full bg-black border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-electric focus:ring-1 focus:ring-electric transition-colors">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Event Date -->
                            <div>
                                <label for="event_date" class="block text-sm font-medium text-gray-300 mb-2">Event Date *</label>
                                <input type="date" id="event_date" name="event_date" required class="w-full bg-black border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-electric focus:ring-1 focus:ring-electric transition-colors [color-scheme:dark]">
                            </div>
                            <!-- Location Pincode -->
                            <div>
                                <label for="pincode" class="block text-sm font-medium text-gray-300 mb-2">Location Pincode (Hyderabad) *</label>
                                <input type="text" id="pincode" name="pincode" required pattern="[0-9]{6}" placeholder="e.g. 500081" class="w-full bg-black border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-electric focus:ring-1 focus:ring-electric transition-colors">
                            </div>
                        </div>

                        <!-- Service Selection -->
                        <div>
                            <label for="service_select" class="block text-sm font-medium text-gray-300 mb-2">Primary Service Interested In *</label>
                            <select id="service_select" name="service" required class="w-full bg-black border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-electric focus:ring-1 focus:ring-electric transition-colors appearance-none">
                                <option value="">-- Select a Service --</option>
                                <?php foreach ($services as $cat_name => $cat_data): ?>
                                    <optgroup label="<?php echo esc_attr($cat_name); ?>">
                                        <?php foreach ($cat_data['items'] as $item): ?>
                                            <option value="<?php echo esc_attr($item); ?>"><?php echo esc_html($item); ?></option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="pt-4 text-center">
                            <button type="submit" class="w-full md:w-auto px-10 py-4 bg-electric text-white font-bold rounded-lg hover:bg-purple-700 transition-colors duration-300 shadow-[0_0_15px_rgba(138,43,226,0.4)] text-lg">
                                Request Quote Now
                            </button>
                            <p class="text-xs text-gray-500 mt-4"><i class="fas fa-lock mr-1"></i> Your information is secure. No spam, just event magic.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>