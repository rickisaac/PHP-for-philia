<?php
require_once __DIR__ . '/../views/partials/header.php';

// Fetch images from DB (Placeholder for now)
$images = [
    'https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1511556532299-8f662fc26c06?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1505236858219-8359eb29e329?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
    'https://images.unsplash.com/photo-1531058020387-3be344556be6?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80',
];
?>

<section class="pt-32 pb-16 bg-black border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal-up">
        <h1 class="text-4xl md:text-6xl font-sans font-bold text-white mb-4"><span class="text-philia-gold">OUR</span> GALLERY</h1>
        <div class="w-24 h-1 bg-philia-gold mx-auto mb-6"></div>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">A visual journey through our most spectacular moments.</p>
    </div>
</section>

<section class="py-20 bg-philia-black min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="columns-1 sm:columns-2 lg:columns-3 gap-6 space-y-6 stagger-cards">
            <?php foreach($images as $img): ?>
                <div class="break-inside-avoid relative group overflow-hidden rounded-lg cursor-pointer">
                    <img src="<?= $img ?>" class="w-full object-cover transition duration-700 transform group-hover:scale-110" alt="Gallery Image">
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition duration-500 flex items-center justify-center">
                        <span class="text-philia-gold font-sans font-bold tracking-widest border border-philia-gold px-4 py-2">VIEW</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>
