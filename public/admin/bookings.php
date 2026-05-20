<?php require_once __DIR__ . '/../../views/admin_header.php'; ?>
<?php
// Fetch bookings from DB
$bookings = [];
if (isset($pdo) && $pdo !== null) {
    try {
        $stmt = $pdo->query("SELECT b.*, u.first_name, u.last_name, u.email FROM bookings b JOIN users u ON b.user_id = u.id ORDER BY b.event_date ASC");
        $bookings = $stmt->fetchAll();
    } catch (\Exception $e) {
        $error = "Failed to load bookings.";
    }
}
?>

<div class="flex justify-between items-center mb-8">
    <h1 class="text-2xl font-sans font-bold text-white">Bookings</h1>
</div>

<?php if (isset($error)): ?>
    <div class="bg-red-500/20 text-red-500 p-4 rounded mb-6"><?= $error ?></div>
<?php endif; ?>

<div class="bg-black/40 border border-white/10 rounded-lg overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-white/5 text-gray-400 text-sm">
                <th class="p-4 border-b border-white/10">Booking ID</th>
                <th class="p-4 border-b border-white/10">Client</th>
                <th class="p-4 border-b border-white/10">Event Date</th>
                <th class="p-4 border-b border-white/10">Total Amount</th>
                <th class="p-4 border-b border-white/10">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($bookings)): ?>
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">No confirmed bookings found. (Or database is offline).</td>
                </tr>
            <?php else: ?>
                <?php foreach ($bookings as $b): ?>
                <tr class="border-b border-white/5 hover:bg-white/5 transition">
                    <td class="p-4 text-white">#<?= htmlspecialchars($b['id']) ?></td>
                    <td class="p-4 text-white">
                        <?= htmlspecialchars($b['first_name'] . ' ' . $b['last_name']) ?>
                    </td>
                    <td class="p-4 text-gray-300"><?= htmlspecialchars($b['event_date']) ?></td>
                    <td class="p-4 text-gray-300">₹<?= number_format($b['total_amount'], 2) ?></td>
                    <td class="p-4">
                        <span class="px-3 py-1 bg-green-500/20 text-green-500 text-xs rounded-full capitalize"><?= htmlspecialchars($b['status']) ?></span>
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
