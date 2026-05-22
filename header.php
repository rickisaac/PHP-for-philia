<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Philia Events - Hyderabad's premier event planners, special effects rental, 360 video booth, and wedding decorators in Hyderabad.">
    <meta name="keywords" content="Hyderabad event planners, Special effects rental Hyderabad, 360 video booth Hyderabad, wedding decorators Hyderabad">
    <title>Philia Events | Premium Event Planners & SFX Hyderabad</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        midnight: '#0A0A0A',
                        electric: '#8A2BE2',
                        champagne: '#D4AF37',
                        lightgrey: '#EAEAEA',
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        html { scroll-behavior: smooth; }
        body { background-color: #0A0A0A; color: #EAEAEA; }
    </style>

    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-midnight text-lightgrey font-sans antialiased'); ?>>
<?php wp_body_open(); ?>

<!-- GLOBAL HEADER (Navbar) -->
<header class="fixed top-0 left-0 right-0 z-50 bg-midnight/80 backdrop-blur-md border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Left: Brand Name -->
            <div class="flex-shrink-0">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="text-2xl font-bold text-champagne tracking-wider">
                    Philia Events
                </a>
            </div>

            <!-- Center: Links -->
            <nav class="hidden md:block">
                <ul class="flex space-x-8">
                    <li><a href="#surprises" class="text-lightgrey hover:text-electric transition-colors duration-300 font-medium">Surprises</a></li>
                    <li><a href="#decor" class="text-lightgrey hover:text-electric transition-colors duration-300 font-medium">Décor</a></li>
                    <li><a href="#sfx" class="text-lightgrey hover:text-electric transition-colors duration-300 font-medium">Special Effects</a></li>
                    <li><a href="#rentals" class="text-lightgrey hover:text-electric transition-colors duration-300 font-medium">Rentals & Entertainment</a></li>
                </ul>
            </nav>

            <!-- Right: High-visibility Pulsing Button -->
            <div class="hidden md:flex items-center">
                <a href="http://wa.me/919032537733?text=Hi%20Philia%20Events,%20I%20would%20like%20to%20get%20a%20quote%20for%20an%20event." target="_blank" rel="noopener noreferrer" class="relative inline-flex items-center justify-center px-6 py-3 font-semibold text-white bg-green-500 rounded-full group hover:bg-green-600 transition-colors duration-300">
                    <span class="absolute w-full h-full rounded-full bg-green-500 opacity-75 animate-ping"></span>
                    <span class="relative flex items-center gap-2 z-10"><i class="fab fa-whatsapp text-xl"></i> WhatsApp for Quote</span>
                </a>
            </div>

            <!-- Mobile menu button (optional visual structure) -->
            <div class="md:hidden flex items-center">
                <button type="button" class="text-lightgrey hover:text-white focus:outline-none focus:text-white">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </div>
</header>
