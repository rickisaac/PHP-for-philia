<?php require_once __DIR__ . '/../../views/client_header.php'; ?>
<h1 class="text-3xl font-sans font-bold text-white mb-8">My Profile</h1>
<div class="bg-black/40 border border-white/10 rounded-xl p-8 max-w-2xl">
    <form class="space-y-6">
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">First Name</label>
                <input type="text" value="<?= htmlspecialchars($_SESSION['first_name'] ?? '') ?>" class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Last Name</label>
                <input type="text" value="User" class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold outline-none">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
            <input type="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>" readonly class="w-full bg-black/50 border border-gray-800 rounded p-3 text-gray-500 cursor-not-allowed outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-400 mb-2">Phone Number</label>
            <input type="text" class="w-full bg-black/50 border border-gray-700 rounded p-3 text-white focus:border-philia-gold outline-none">
        </div>
        <button type="button" class="bg-philia-gold text-black px-6 py-3 rounded font-bold uppercase tracking-wider hover:bg-yellow-500 transition">Update Profile</button>
    </form>
</div>
        </main>
    </div>
</body>
</html>
