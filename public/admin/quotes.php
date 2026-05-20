<?php require_once __DIR__ . '/../../views/admin_header.php'; ?>
<?php
// Fetch quotes from DB
$quotes = [];
if (isset($pdo) && $pdo !== null) {
    try {
        $stmt = $pdo->query("SELECT q.*, u.first_name, u.last_name, u.email FROM quotes q JOIN users u ON q.user_id = u.id ORDER BY q.created_at DESC");
        $quotes = $stmt->fetchAll();
    } catch (\Exception $e) {
        $error = "Failed to load quotes.";
    }
}
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-sans font-bold text-white">Quotes & Inquiries</h1>
    <button class="bg-philia-gold text-black px-4 py-2 rounded text-sm font-bold uppercase tracking-wider hover:bg-yellow-500 transition">Create New Quote</button>
</div>

<?php if (isset($error)): ?>
    <div class="bg-red-500/20 text-red-500 p-4 rounded mb-6"><?= $error ?></div>
<?php endif; ?>

<div class="bg-black/40 border border-white/10 rounded-lg overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-white/5 text-gray-400 text-sm">
                <th class="p-4 border-b border-white/10">ID</th>
                <th class="p-4 border-b border-white/10">Client</th>
                <th class="p-4 border-b border-white/10">Event Type</th>
                <th class="p-4 border-b border-white/10">Date</th>
                <th class="p-4 border-b border-white/10">Status</th>
                <th class="p-4 border-b border-white/10">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($quotes)): ?>
                <tr>
                    <td colspan="6" class="p-4 text-center text-gray-500">No quotes found. (Or database is offline).</td>
                </tr>
            <?php else: ?>
                <?php foreach ($quotes as $q): ?>
                <tr class="border-b border-white/5 hover:bg-white/5 transition">
                    <td class="p-4 text-white">#<?= htmlspecialchars($q['id']) ?></td>
                    <td class="p-4 text-white">
                        <?= htmlspecialchars($q['first_name'] . ' ' . $q['last_name']) ?><br>
                        <span class="text-xs text-gray-500"><?= htmlspecialchars($q['email']) ?></span>
                    </td>
                    <td class="p-4 text-gray-300"><?= htmlspecialchars($q['event_type']) ?></td>
                    <td class="p-4 text-gray-300"><?= htmlspecialchars($q['event_date']) ?></td>
                    <td class="p-4">
                        <?php
                        $statusClass = $q['status'] === 'pending' ? 'bg-yellow-500/20 text-yellow-500' : 'bg-green-500/20 text-green-500';
                        ?>
                        <span class="px-3 py-1 <?= $statusClass ?> text-xs rounded-full capitalize"><?= htmlspecialchars($q['status']) ?></span>
                    </td>
                    <td class="p-4">
                        <a href="#" class="text-philia-gold hover:text-white mr-3 text-sm">View</a>
                        <?php if($q['status'] === 'pending'): ?>
                        <a href="#" class="text-blue-400 hover:text-white text-sm">Send Quote</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
        </main>
    </div>
</body>
</html>
