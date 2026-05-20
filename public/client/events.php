<?php require_once __DIR__ . '/../../views/client_header.php'; ?>
<h1 class="text-3xl font-sans font-bold text-white mb-8">My Events</h1>
<?php
// Fetch user's bookings (events) from DB
$userEvents = [];
$userId = $_SESSION['user']['id'] ?? 0;
if (isset($pdo) && $pdo !== null) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY event_date ASC");
        $stmt->execute([$userId]);
        $userEvents = $stmt->fetchAll();
    } catch (\Exception $e) {
        $error = "Failed to load your events.";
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
                <th class="p-4 border-b border-white/10">Booking ID</th>
                <th class="p-4 border-b border-white/10">Date</th>
                <th class="p-4 border-b border-white/10">Location / Venue</th>
                <th class="p-4 border-b border-white/10">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($userEvents)): ?>
                <tr>
                    <td colspan="4" class="p-4 text-center text-gray-500">No events found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($userEvents as $e): ?>
                <tr class="border-b border-white/5 hover:bg-white/5 transition">
                    <td class="p-4 text-white">#<?= htmlspecialchars($e['id']) ?></td>
                    <td class="p-4 text-gray-300"><?= htmlspecialchars($e['event_date']) ?></td>
                    <td class="p-4 text-gray-300">TBD / See Contract</td>
                    <td class="p-4">
                        <span class="px-3 py-1 bg-green-500/20 text-green-500 text-xs rounded-full capitalize"><?= htmlspecialchars($e['status']) ?></span>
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
