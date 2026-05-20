<?php require_once __DIR__ . '/../views/partials/header.php'; ?>

<section class="pt-32 pb-16 bg-black border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal-up">
        <h1 class="text-4xl md:text-6xl font-sans font-bold text-white mb-4">REQUEST A <span class="text-philia-gold">QUOTE</span></h1>
        <div class="w-24 h-1 bg-philia-gold mx-auto mb-6"></div>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">Tell us about your upcoming event, and we will craft a bespoke proposal for you.</p>
    </div>
</section>

<section class="py-20 bg-philia-black">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="glass-panel p-8 md:p-12 reveal-up">
            <form action="<?= url('/actions/process_quote_req.php') ?>" method="POST" class="space-y-8">

                <!-- Personal Info -->
                <div>
                    <h3 class="text-xl font-sans font-bold text-philia-gold mb-6 border-b border-white/10 pb-2">1. Your Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">First Name</label>
                            <input type="text" name="first_name" required class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Last Name</label>
                            <input type="text" name="last_name" required class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                            <input type="email" name="email" required class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Phone Number</label>
                            <input type="text" name="phone" required class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                        </div>
                    </div>
                </div>

                <!-- Event Details -->
                <div>
                    <h3 class="text-xl font-sans font-bold text-philia-gold mb-6 border-b border-white/10 pb-2">2. Event Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Event Type</label>
                            <select name="event_type" required class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                                <option value="" disabled selected>Select an option</option>
                                <option value="Wedding">Wedding</option>
                                <option value="Corporate">Corporate Event</option>
                                <option value="Birthday">Birthday Party</option>
                                <option value="Anniversary">Anniversary</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Event Date</label>
                            <input type="date" name="event_date" class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Expected Guests</label>
                            <input type="number" name="guest_count" class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Estimated Budget (₹)</label>
                            <input type="text" name="budget" placeholder="e.g. 50000" class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Specific Requirements / Services Needed</label>
                        <textarea name="requirements" rows="5" class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition" placeholder="Tell us what special effects, entertainment, or decor you are looking for..."></textarea>
                    </div>
                </div>

                <div class="text-center pt-4">
                    <button type="submit" class="w-full md:w-auto btn-gold px-12">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>
