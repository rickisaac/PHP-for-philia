<?php require_once __DIR__ . '/../views/partials/header.php'; ?>

<section class="min-h-screen flex items-center justify-center bg-black py-20 px-4">
    <div class="max-w-md w-full glass-panel p-8 reveal-up">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-sans font-bold text-philia-gold mb-2">WELCOME BACK</h2>
            <p class="text-gray-400 text-sm">Sign in to your client portal</p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <div class="bg-red-500/20 border border-red-500 text-red-500 p-3 rounded mb-6 text-sm text-center">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <form action="<?= url('/actions/process_login.php') ?>" method="POST" class="space-y-6">
            <input type="hidden" name="action" value="login">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                <input type="email" name="email" required class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
            </div>
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-sm font-medium text-gray-400">Password</label>
                    <a href="#" class="text-xs text-philia-gold hover:text-white transition">Forgot Password?</a>
                </div>
                <input type="password" name="password" required class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold focus:ring-1 focus:ring-philia-gold outline-none transition">
            </div>

            <button type="submit" class="w-full btn-gold">Sign In</button>
        </form>

        <div class="mt-8 text-center border-t border-white/10 pt-6">
            <p class="text-gray-400 text-sm">Don't have an account? <a href="#" class="text-philia-gold hover:text-white transition">Request Access</a></p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>
