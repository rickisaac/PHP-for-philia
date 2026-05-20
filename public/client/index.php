<?php require_once __DIR__ . '/../../views/client_header.php'; ?>

<h1 class="text-3xl font-sans font-bold text-white mb-8">Welcome to Your Portal</h1>

<!-- Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    <div class="bg-black/40 border border-white/10 rounded-xl p-6">
        <h3 class="text-gray-400 text-sm mb-2 uppercase tracking-wider">Active Quotes</h3>
        <p class="text-3xl font-sans font-bold text-white">1</p>
        <a href="<?= url('/client/quotes.php') ?>" class="text-philia-gold text-sm mt-4 inline-block hover:text-white transition">View Details &rarr;</a>
    </div>
    <div class="bg-black/40 border border-white/10 rounded-xl p-6">
        <h3 class="text-gray-400 text-sm mb-2 uppercase tracking-wider">Upcoming Events</h3>
        <p class="text-3xl font-sans font-bold text-white">0</p>
        <a href="<?= url('/client/events.php') ?>" class="text-philia-gold text-sm mt-4 inline-block hover:text-white transition">View Details &rarr;</a>
    </div>
    <div class="bg-black/40 border border-white/10 rounded-xl p-6">
        <h3 class="text-gray-400 text-sm mb-2 uppercase tracking-wider">Pending Invoices</h3>
        <p class="text-3xl font-sans font-bold text-white">0</p>
        <a href="<?= url('/client/invoices.php') ?>" class="text-philia-gold text-sm mt-4 inline-block hover:text-white transition">View Details &rarr;</a>
    </div>
</div>

<!-- Recent Activity -->
<div class="bg-black/40 border border-white/10 rounded-xl p-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-sans font-bold text-white">Recent Activity</h2>
        <a href="<?= url('/quote-request.php') ?>" class="px-4 py-2 bg-philia-gold text-black text-sm font-bold uppercase tracking-wider rounded hover:bg-yellow-500 transition">New Request</a>
    </div>

    <div class="space-y-6">
        <div class="flex items-start border-l-2 border-philia-gold pl-4 pb-4">
            <div>
                <p class="text-white font-semibold">Quote Request Submitted</p>
                <p class="text-gray-400 text-sm mt-1">Your request for Corporate Event on Jan 15th has been received and is under review.</p>
                <span class="text-xs text-gray-500 mt-2 block">2 days ago</span>
            </div>
        </div>
        <div class="flex items-start border-l-2 border-gray-700 pl-4 pb-4">
            <div>
                <p class="text-white font-semibold">Account Created</p>
                <p class="text-gray-400 text-sm mt-1">Welcome to PHILIA EVENTS client portal.</p>
                <span class="text-xs text-gray-500 mt-2 block">2 days ago</span>
            </div>
        </div>
    </div>
</div>

        </main>
    </div>
</body>
</html>
