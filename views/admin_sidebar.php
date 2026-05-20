<aside class="w-64 bg-black border-r border-white/10 flex flex-col h-full">
    <div class="h-16 flex items-center justify-center border-b border-white/10">
        <a href="<?= url('/') ?>" class="text-xl font-sans font-bold text-philia-gold tracking-widest">
            PHILIA ADMIN
        </a>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2">
        <a href="<?= url('/admin/index.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">📊</span> Overview
        </a>
        <a href="<?= url('/admin/quotes.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">📝</span> Quotes & Inquiries
        </a>
        <a href="<?= url('/admin/bookings.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">🎟️</span> Bookings
        </a>
        <a href="<?= url('/admin/calendar.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">📅</span> Calendar
        </a>
        <a href="<?= url('/admin/portfolio.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">🖼️</span> Portfolio / Gallery
        </a>
        <a href="<?= url('/admin/customers.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">👥</span> Customers
        </a>
        <a href="<?= url('/admin/settings.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">⚙️</span> Settings
        </a>
    </nav>
</aside>
