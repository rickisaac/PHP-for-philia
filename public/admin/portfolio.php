<?php require_once __DIR__ . '/../../views/admin_header.php'; ?>
<div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-sans font-bold text-white">Portfolio / Gallery Management</h1>
    <button class="bg-philia-gold text-black px-4 py-2 rounded text-sm font-bold uppercase tracking-wider hover:bg-yellow-500 transition">Upload Images</button>
</div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <div class="relative group rounded overflow-hidden border border-white/10">
        <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="w-full h-40 object-cover" alt="">
        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center space-x-4">
            <button class="text-red-500 hover:text-red-400">Delete</button>
        </div>
    </div>
</div>
        </main>
    </div>
</body>
</html>
