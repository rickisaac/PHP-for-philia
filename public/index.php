<?php require_once __DIR__ . '/../views/partials/header.php'; ?>

<!-- Hero Section -->
<section class="relative h-screen flex items-center justify-center overflow-hidden hero-section">
    <!-- Background Video / Image (Fallback) -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-black/60 z-10"></div>
        <!-- Use an image as a fallback to background video for this setup -->
        <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-4.0.3&auto=format&fit=crop&w=2000&q=80" alt="Luxury Event" class="hero-bg w-full h-full object-cover object-center transform scale-110">
    </div>

    <div class="relative z-20 text-center px-4 max-w-5xl mx-auto mt-20">
        <h1 class="text-5xl md:text-7xl lg:text-8xl font-sans font-bold text-transparent bg-clip-text bg-gradient-to-r from-philia-gold via-yellow-200 to-philia-gold mb-6 reveal-up tracking-wider">
            CINEMATIC LUXURY
        </h1>
        <p class="text-xl md:text-2xl text-gray-300 mb-10 reveal-up font-light tracking-wide">
            Elevating events into unforgettable masterpieces.
        </p>
        <div class="reveal-up">
            <a href="<?= url('/quote-request.php') ?>" class="btn-gold inline-block mr-4">Plan Your Event</a>
            <a href="<?= url('/gallery.php') ?>" class="btn-outline inline-block">View Portfolio</a>
        </div>
    </div>
</section>

<!-- Services Preview Section -->
<section class="py-24 bg-philia-black relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal-up">
            <h2 class="text-3xl md:text-5xl font-sans font-bold text-white mb-4"><span class="text-philia-gold">OUR</span> EXPERTISE</h2>
            <div class="w-24 h-1 bg-philia-gold mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 stagger-cards">
            <!-- Service 1 -->
            <div class="glass-panel p-8 text-center group hover:border-philia-gold transition duration-500">
                <div class="w-16 h-16 mx-auto bg-black rounded-full flex items-center justify-center border border-philia-gold mb-6 group-hover:bg-philia-gold group-hover:text-black transition duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="text-xl font-sans font-bold text-white mb-3">Special Effects</h3>
                <p class="text-gray-400 text-sm mb-6">Cold Pyro, Low Fog, Snow Effects, and breathtaking CO2 shots.</p>
                <a href="<?= url('/services.php#special-effects') ?>" class="text-philia-gold text-sm font-bold uppercase tracking-wider hover:text-white transition">Explore &rarr;</a>
            </div>

            <!-- Service 2 -->
            <div class="glass-panel p-8 text-center group hover:border-philia-gold transition duration-500">
                <div class="w-16 h-16 mx-auto bg-black rounded-full flex items-center justify-center border border-philia-gold mb-6 group-hover:bg-philia-gold group-hover:text-black transition duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
                </div>
                <h3 class="text-xl font-sans font-bold text-white mb-3">Entertainment</h3>
                <p class="text-gray-400 text-sm mb-6">360 Video Booths, DJs, Live Music, and Themed Performers.</p>
                <a href="<?= url('/services.php#entertainment') ?>" class="text-philia-gold text-sm font-bold uppercase tracking-wider hover:text-white transition">Explore &rarr;</a>
            </div>

            <!-- Service 3 -->
            <div class="glass-panel p-8 text-center group hover:border-philia-gold transition duration-500">
                <div class="w-16 h-16 mx-auto bg-black rounded-full flex items-center justify-center border border-philia-gold mb-6 group-hover:bg-philia-gold group-hover:text-black transition duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h3 class="text-xl font-sans font-bold text-white mb-3">Corporate Events</h3>
                <p class="text-gray-400 text-sm mb-6">Product Launches, Annual Days, and Professional Conferences.</p>
                <a href="<?= url('/services.php#corporate') ?>" class="text-philia-gold text-sm font-bold uppercase tracking-wider hover:text-white transition">Explore &rarr;</a>
            </div>

            <!-- Service 4 -->
            <div class="glass-panel p-8 text-center group hover:border-philia-gold transition duration-500">
                <div class="w-16 h-16 mx-auto bg-black rounded-full flex items-center justify-center border border-philia-gold mb-6 group-hover:bg-philia-gold group-hover:text-black transition duration-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                </div>
                <h3 class="text-xl font-sans font-bold text-white mb-3">Decor</h3>
                <p class="text-gray-400 text-sm mb-6">Elegant Wedding, Haldi, Birthday, and Anniversary setups.</p>
                <a href="<?= url('/services.php#decor') ?>" class="text-philia-gold text-sm font-bold uppercase tracking-wider hover:text-white transition">Explore &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-24 bg-gradient-to-b from-[#0C0C0C] to-[#1a1a1a] border-t border-white/5">
    <div class="max-w-4xl mx-auto text-center px-4 reveal-up">
        <h2 class="text-4xl md:text-5xl font-sans font-bold text-white mb-6">READY TO MAKE MEMORIES?</h2>
        <p class="text-xl text-gray-400 mb-10 font-light">Let us architect your next grand celebration with our premium touch.</p>
        <a href="<?= url('/contact.php') ?>" class="btn-gold">Contact Us Today</a>
    </div>
</section>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>
