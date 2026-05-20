<?php require_once __DIR__ . '/../views/partials/header.php'; ?>

<section class="pt-32 pb-16 bg-black border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal-up">
        <h1 class="text-4xl md:text-6xl font-sans font-bold text-white mb-4">GET IN <span class="text-philia-gold">TOUCH</span></h1>
        <div class="w-24 h-1 bg-philia-gold mx-auto mb-6"></div>
        <p class="text-gray-400 max-w-2xl mx-auto text-lg">Let's discuss how we can make your next event extraordinary.</p>
    </div>
</section>

<section class="py-20 bg-philia-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
            <!-- Contact Info -->
            <div class="reveal-up">
                <h3 class="text-2xl font-sans font-bold text-philia-gold mb-8">CONTACT INFORMATION</h3>

                <div class="space-y-8">
                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-black border border-philia-gold rounded-full flex items-center justify-center text-philia-gold mr-6 flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold mb-1">Phone</h4>
                            <p class="text-gray-400">+91 9032537733</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-black border border-philia-gold rounded-full flex items-center justify-center text-philia-gold mr-6 flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold mb-1">Email</h4>
                            <p class="text-gray-400">hello@philiaevents.com</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-12 h-12 bg-black border border-philia-gold rounded-full flex items-center justify-center text-philia-gold mr-6 flex-shrink-0">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.385 0 12.031c0 2.651.846 5.111 2.274 7.152L.617 23.383l4.341-1.139c1.947 1.258 4.256 1.986 6.732 1.986 6.646 0 12.031-5.385 12.031-12.031S18.677 0 12.031 0z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold mb-1">WhatsApp</h4>
                            <p class="text-gray-400"><a href="https://wa.me/919032537733" class="hover:text-philia-gold transition">Chat with us</a></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="glass-panel p-8 reveal-up">
                <form action="<?= url('/actions/process_contact.php') ?>" method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Name</label>
                        <input type="text" name="name" required class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                            <input type="email" name="email" required class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Phone</label>
                            <input type="text" name="phone" class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Subject</label>
                        <input type="text" name="subject" class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-2">Message</label>
                        <textarea name="message" rows="4" required class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition"></textarea>
                    </div>
                    <button type="submit" class="w-full btn-gold">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>
