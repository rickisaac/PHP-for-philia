<?php require_once __DIR__ . '/../../views/admin_header.php'; ?>

<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-black/40 border border-white/10 rounded-lg p-6">
        <h3 class="text-gray-400 text-sm mb-2">Total Inquiries</h3>
        <p class="text-3xl font-sans font-bold text-white">124</p>
    </div>
    <div class="bg-black/40 border border-white/10 rounded-lg p-6">
        <h3 class="text-gray-400 text-sm mb-2">Active Quotes</h3>
        <p class="text-3xl font-sans font-bold text-white">18</p>
    </div>
    <div class="bg-black/40 border border-white/10 rounded-lg p-6">
        <h3 class="text-gray-400 text-sm mb-2">Upcoming Events</h3>
        <p class="text-3xl font-sans font-bold text-white">5</p>
    </div>
    <div class="bg-black/40 border border-white/10 rounded-lg p-6">
        <h3 class="text-gray-400 text-sm mb-2">Revenue (YTD)</h3>
        <p class="text-3xl font-sans font-bold text-philia-gold">₹12.5L</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Inquiries -->
    <div class="bg-black/40 border border-white/10 rounded-lg p-6">
        <h3 class="text-xl font-sans font-bold text-white mb-6 border-b border-white/10 pb-4">Recent Inquiries</h3>
        <div class="space-y-4">
            <div class="flex justify-between items-center border-b border-white/5 pb-4">
                <div>
                    <p class="font-semibold text-white">Rahul Sharma</p>
                    <p class="text-sm text-gray-400">Wedding - Dec 15</p>
                </div>
                <span class="px-3 py-1 bg-yellow-500/20 text-yellow-500 text-xs rounded-full">Pending</span>
            </div>
            <div class="flex justify-between items-center border-b border-white/5 pb-4">
                <div>
                    <p class="font-semibold text-white">Priya Patel</p>
                    <p class="text-sm text-gray-400">Corporate - Jan 10</p>
                </div>
                <span class="px-3 py-1 bg-blue-500/20 text-blue-500 text-xs rounded-full">Quoted</span>
            </div>
            <div class="flex justify-between items-center border-b border-white/5 pb-4">
                <div>
                    <p class="font-semibold text-white">Tech Corp India</p>
                    <p class="text-sm text-gray-400">Annual Day - Nov 30</p>
                </div>
                <span class="px-3 py-1 bg-green-500/20 text-green-500 text-xs rounded-full">Confirmed</span>
            </div>
        </div>
        <a href="<?= url('/admin/quotes.php') ?>" class="block text-center mt-6 text-sm text-philia-gold hover:text-white transition">View All &rarr;</a>
    </div>

    <!-- Upcoming Events -->
    <div class="bg-black/40 border border-white/10 rounded-lg p-6">
        <h3 class="text-xl font-sans font-bold text-white mb-6 border-b border-white/10 pb-4">Upcoming Schedule</h3>
        <div class="space-y-4">
             <div class="flex items-center space-x-4 border-b border-white/5 pb-4">
                <div class="w-16 h-16 bg-white/5 rounded flex flex-col items-center justify-center border border-philia-gold/30">
                    <span class="text-xs text-gray-400">NOV</span>
                    <span class="text-xl font-bold text-white">30</span>
                </div>
                <div>
                    <p class="font-semibold text-white">Tech Corp Annual Day</p>
                    <p class="text-sm text-gray-400">Special Effects & Decor</p>
                </div>
            </div>
            <div class="flex items-center space-x-4 border-b border-white/5 pb-4">
                <div class="w-16 h-16 bg-white/5 rounded flex flex-col items-center justify-center border border-white/10">
                    <span class="text-xs text-gray-400">DEC</span>
                    <span class="text-xl font-bold text-white">05</span>
                </div>
                <div>
                    <p class="font-semibold text-white">Sharma Wedding</p>
                    <p class="text-sm text-gray-400">Entertainment & 360 Booth</p>
                </div>
            </div>
        </div>
        <a href="<?= url('/admin/calendar.php') ?>" class="block text-center mt-6 text-sm text-philia-gold hover:text-white transition">Full Calendar &rarr;</a>
    </div>
</div>

        </main>
    </div>
</body>
</html>
