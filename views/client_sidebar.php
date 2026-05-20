<aside class="w-64 border-r border-white/10 hidden md:block py-8 pr-8">
    <nav class="space-y-2">
        <a href="<?= url('/client/index.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">🏠</span> Dashboard
        </a>
        <a href="<?= url('/client/quotes.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">📄</span> My Quotes
        </a>
        <a href="<?= url('/client/events.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">🎟️</span> My Events
        </a>
        <a href="<?= url('/client/invoices.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">💳</span> Invoices
        </a>
        <a href="<?= url('/client/profile.php') ?>" class="flex items-center px-4 py-3 text-gray-300 hover:bg-white/5 hover:text-philia-gold rounded transition">
            <span class="mr-3">👤</span> Profile
        </a>
    </nav>
</aside>

<!-- Mobile nav -->
<div class="md:hidden flex overflow-x-auto border-b border-white/10 py-4 px-4 bg-black w-full space-x-4 no-scrollbar">
    <a href="<?= url('/client/index.php') ?>" class="whitespace-nowrap px-4 py-2 text-sm text-gray-300 bg-white/5 rounded-full hover:text-philia-gold">Dashboard</a>
    <a href="<?= url('/client/quotes.php') ?>" class="whitespace-nowrap px-4 py-2 text-sm text-gray-300 bg-white/5 rounded-full hover:text-philia-gold">Quotes</a>
    <a href="<?= url('/client/events.php') ?>" class="whitespace-nowrap px-4 py-2 text-sm text-gray-300 bg-white/5 rounded-full hover:text-philia-gold">Events</a>
    <a href="<?= url('/client/invoices.php') ?>" class="whitespace-nowrap px-4 py-2 text-sm text-gray-300 bg-white/5 rounded-full hover:text-philia-gold">Invoices</a>
</div>
