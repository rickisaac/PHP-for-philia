<?php require_once __DIR__ . '/../../views/client_header.php'; ?>
<h1 class="text-3xl font-sans font-bold text-white mb-8">My Quotes</h1>
<?php
// Fetch user's quotes from DB
$userQuotes = [];
$userId = $_SESSION['user']['id'] ?? 0;
if (isset($pdo) && $pdo !== null) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM quotes WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        $userQuotes = $stmt->fetchAll();
    } catch (\Exception $e) {
        $error = "Failed to load your quotes.";
    }
}
?>

<?php if (isset($error)): ?>
    <div class="bg-red-500/20 text-red-500 p-4 rounded mb-6"><?= $error ?></div>
<?php endif; ?>

<div class="bg-black/40 border border-white/10 rounded-xl overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-white/5 text-gray-400 text-sm">
                <th class="p-4 border-b border-white/10">ID</th>
                <th class="p-4 border-b border-white/10">Event Type</th>
                <th class="p-4 border-b border-white/10">Date</th>
                <th class="p-4 border-b border-white/10">Budget</th>
                <th class="p-4 border-b border-white/10">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($userQuotes)): ?>
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">No quotes found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($userQuotes as $q): ?>
                <tr class="border-b border-white/5 hover:bg-white/5 transition">
                    <td class="p-4 text-white">#<?= htmlspecialchars($q['id']) ?></td>
                    <td class="p-4 text-white"><?= htmlspecialchars($q['event_type']) ?></td>
                    <td class="p-4 text-gray-300"><?= htmlspecialchars($q['event_date']) ?></td>
                    <td class="p-4 text-gray-300">₹<?= number_format($q['budget'], 2) ?></td>
                    <td class="p-4">
                        <?php
                        $statusClass = $q['status'] === 'pending' ? 'bg-yellow-500/20 text-yellow-500' : 'bg-green-500/20 text-green-500';
                        ?>
                        <span class="px-3 py-1 <?= $statusClass ?> text-xs rounded-full capitalize"><?= htmlspecialchars($q['status']) ?></span>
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
