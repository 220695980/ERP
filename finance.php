<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';
require_login();

$records = db()->query('SELECT description, category, amount, status, created_at FROM finance_records ORDER BY created_at DESC')->fetchAll();
$total = db()->query("SELECT COALESCE(SUM(amount),0) AS total FROM finance_records WHERE status = 'Paid'")->fetch()['total'] ?? 0;

render_header('Finance Module');
?>
<section class="card">
    <h2>Finance Overview</h2>
    <p>Track business income and expenses in one place.</p>
    <div class="metric-row">
        <div class="metric"><div class="label">Paid Total</div><div class="value">R <?= number_format((float)$total, 2) ?></div></div>
        <div class="metric"><div class="label">Records</div><div class="value"><?= count($records) ?></div></div>
        <div class="metric"><div class="label">Open Items</div><div class="value"><?= count(array_filter($records, fn($r) => $r['status'] !== 'Paid')) ?></div></div>
        <div class="metric"><div class="label">Module</div><div class="value">Finance</div></div>
    </div>
</section>

<section class="card" style="margin-top:18px;">
    <h2>Transactions</h2>
    <table>
        <thead>
            <tr><th>Description</th><th>Category</th><th>Amount</th><th>Status</th><th>Date</th></tr>
        </thead>
        <tbody>
            <?php foreach ($records as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td><?= htmlspecialchars($row['category']) ?></td>
                <td>R <?= number_format((float)$row['amount'], 2) ?></td>
                <td class="<?= $row['status'] === 'Paid' ? 'status-ok' : 'status-low' ?>"><?= htmlspecialchars($row['status']) ?></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php render_footer(); ?>
