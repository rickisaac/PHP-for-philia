<nav class="fixed w-full z-50 transition-all duration-300 bg-black/80 backdrop-blur-md border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="<?= url('/') ?>" class="text-2xl font-sans font-bold text-philia-gold tracking-widest">
                    PHILIA EVENTS
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="<?= url('/') ?>" class="text-sm uppercase tracking-wider hover:text-philia-gold transition-colors duration-300">Home</a>
                <a href="<?= url('/services.php') ?>" class="text-sm uppercase tracking-wider hover:text-philia-gold transition-colors duration-300">Services</a>
                <a href="<?= url('/gallery.php') ?>" class="text-sm uppercase tracking-wider hover:text-philia-gold transition-colors duration-300">Gallery</a>
                <a href="<?= url('/about.php') ?>" class="text-sm uppercase tracking-wider hover:text-philia-gold transition-colors duration-300">About</a>
                <a href="<?= url('/contact.php') ?>" class="text-sm uppercase tracking-wider hover:text-philia-gold transition-colors duration-300">Contact</a>

                <a href="<?= url('/quote-request.php') ?>" class="px-5 py-2 border border-philia-gold text-philia-gold text-sm uppercase tracking-wider hover:bg-philia-gold hover:text-black transition-all duration-300">
                    Get Quote
                </a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?= isset($_SESSION['role']) && $_SESSION['role'] === 'admin' ? url('/admin/index.php') : url('/client/index.php') ?>" class="text-sm uppercase tracking-wider hover:text-philia-gold transition-colors duration-300">Dashboard</a>
                    <a href="<?= url('/actions/process_login.php?action=logout') ?>" class="text-sm uppercase tracking-wider hover:text-philia-gold transition-colors duration-300">Logout</a>
                <?php else: ?>
                    <a href="<?= url('/login.php') ?>" class="text-sm uppercase tracking-wider hover:text-philia-gold transition-colors duration-300">Login</a>
                <?php endif; ?>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-btn" class="text-white hover:text-philia-gold focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-black/95 backdrop-blur-md border-b border-white/10">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a href="<?= url('/') ?>" class="block px-3 py-2 text-base font-medium hover:text-philia-gold transition-colors duration-300">Home</a>
            <a href="<?= url('/services.php') ?>" class="block px-3 py-2 text-base font-medium hover:text-philia-gold transition-colors duration-300">Services</a>
            <a href="<?= url('/gallery.php') ?>" class="block px-3 py-2 text-base font-medium hover:text-philia-gold transition-colors duration-300">Gallery</a>
            <a href="<?= url('/about.php') ?>" class="block px-3 py-2 text-base font-medium hover:text-philia-gold transition-colors duration-300">About</a>
            <a href="<?= url('/contact.php') ?>" class="block px-3 py-2 text-base font-medium hover:text-philia-gold transition-colors duration-300">Contact</a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= isset($_SESSION['role']) && $_SESSION['role'] === 'admin' ? url('/admin/index.php') : url('/client/index.php') ?>" class="block px-3 py-2 text-base font-medium hover:text-philia-gold transition-colors duration-300">Dashboard</a>
                <a href="<?= url('/actions/process_login.php?action=logout') ?>" class="block px-3 py-2 text-base font-medium hover:text-philia-gold transition-colors duration-300">Logout</a>
            <?php else: ?>
                <a href="<?= url('/login.php') ?>" class="block px-3 py-2 text-base font-medium hover:text-philia-gold transition-colors duration-300">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
