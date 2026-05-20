<?php require_once __DIR__ . '/../views/partials/header.php'; ?>

<!-- Page Header -->
<section class="pt-32 pb-16 bg-black border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal-up">
        <h1 class="text-4xl md:text-6xl font-sans font-bold text-white mb-4"><span class="text-philia-gold">OUR</span> SERVICES</h1>
        <div class="w-24 h-1 bg-philia-gold mx-auto mb-6"></div>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">Discover our comprehensive range of luxury event management services tailored to create unforgettable experiences.</p>
    </div>
</section>

<!-- Special Effects -->
<section id="special-effects" class="py-20 bg-philia-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center gap-12">
            <div class="w-full md:w-1/2 reveal-up">
                <img src="https://images.unsplash.com/photo-1533174000222-65f1266b3e83?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Special Effects" class="rounded-lg shadow-2xl border border-white/10">
            </div>
            <div class="w-full md:w-1/2 reveal-up">
                <h2 class="text-3xl font-sans font-bold text-philia-gold mb-6">SPECIAL EFFECTS</h2>
                <p class="text-gray-300 mb-6 leading-relaxed">Elevate the atmosphere of your event with our state-of-the-art special effects. We bring the magic to the stage and the dance floor.</p>
                <ul class="grid grid-cols-2 gap-4 text-gray-400 mb-8">
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> Low Fog</li>
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> Cold Pyro / Fire</li>
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> Snow Effect</li>
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> Fire Machine</li>
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> Smoke Effects</li>
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> CO2 Shots</li>
                </ul>
                <a href="<?= url('/quote-request.php?service=special_effects') ?>" class="btn-outline">Inquire Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Party Entertainment -->
<section id="entertainment" class="py-20 bg-[#111]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row-reverse items-center gap-12">
            <div class="w-full md:w-1/2 reveal-up">
                <img src="https://images.unsplash.com/photo-1470229722913-7c090be5c5b5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Entertainment" class="rounded-lg shadow-2xl border border-white/10">
            </div>
            <div class="w-full md:w-1/2 reveal-up">
                <h2 class="text-3xl font-sans font-bold text-philia-gold mb-6">PARTY ENTERTAINMENT</h2>
                <p class="text-gray-300 mb-6 leading-relaxed">Keep your guests engaged and entertained throughout the event with our premium entertainment options.</p>
                <ul class="grid grid-cols-2 gap-4 text-gray-400 mb-8">
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> 360 Video Booth</li>
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> Instant Photo Booth</li>
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> DJs & Live Music</li>
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> Dance Floors</li>
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> Themed Performers</li>
                    <li class="flex items-center"><span class="text-philia-gold mr-2">✦</span> Fireworks & Lights</li>
                </ul>
                <a href="<?= url('/quote-request.php?service=entertainment') ?>" class="btn-outline">Inquire Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Corporate & Decor sections follow similar pattern... -->

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>
