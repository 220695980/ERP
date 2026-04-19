<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';
require_login();

$summary = [
    'revenue' => 185000,
    'employees' => 24,
    'products' => 132,
    'low_stock' => 8,
];

$inventory = db()->query('SELECT product_name, stock_qty, reorder_level FROM inventory ORDER BY stock_qty ASC LIMIT 5')->fetchAll();
$employees = db()->query('SELECT name, department, position FROM employees ORDER BY id DESC LIMIT 5')->fetchAll();
$payments = db()->query('SELECT description, amount, status, created_at FROM finance_records ORDER BY id DESC LIMIT 5')->fetchAll();

render_header('ERP Dashboard');
?>
<div class="metric-row">
    <div class="metric"><div class="label">Monthly Revenue</div><div class="value">R <?= number_format($summary['revenue']) ?></div></div>
    <div class="metric"><div class="label">Employees</div><div class="value"><?= $summary['employees'] ?></div></div>
    <div class="metric"><div class="label">Products</div><div class="value"><?= $summary['products'] ?></div></div>
    <div class="metric"><div class="label">Low Stock Alerts</div><div class="value"><?= $summary['low_stock'] ?></div></div>
</div>

<div class="two-col" style="margin-top:18px;">
    <section class="card">
        <h2>Operations Overview</h2>
        <p>Core business operations are grouped into finance, HR, and inventory for quick management.</p>
        <span class="pill">Finance</span>
        <span class="pill">HR</span>
        <span class="pill">Inventory</span>

        <h3 style="margin-top:22px;">Process Health</h3>
        <div>Finance Automation<div class="chart-bar"><span style="width:78%"></span></div></div>
        <div style="margin-top:10px;">HR Record Accuracy<div class="chart-bar"><span style="width:88%"></span></div></div>
        <div style="margin-top:10px;">Inventory Visibility<div class="chart-bar"><span style="width:69%"></span></div></div>
    </section>

    <section class="card">
        <h2>Recent Finance Records</h2>
        <table>
            <thead><tr><th>Description</th><th>Amount</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($payments as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>R <?= number_format((float)$row['amount'], 2) ?></td>
                    <td class="<?= $row['status'] === 'Paid' ? 'status-ok' : 'status-low' ?>"><?= htmlspecialchars($row['status']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</div>

<div class="two-col" style="margin-top:18px;">
    <section class="card">
        <h2>Inventory Snapshot</h2>
        <table>
            <thead><tr><th>Product</th><th>Stock</th><th>Reorder Level</th></tr></thead>
            <tbody>
            <?php foreach ($inventory as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                    <td class="<?= (int)$row['stock_qty'] <= (int)$row['reorder_level'] ? 'status-low' : 'status-ok' ?>"><?= (int)$row['stock_qty'] ?></td>
                    <td><?= (int)$row['reorder_level'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section class="card">
        <h2>Latest Employees</h2>
        <table>
            <thead><tr><th>Name</th><th>Department</th><th>Position</th></tr></thead>
            <tbody>
            <?php foreach ($employees as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['department']) ?></td>
                    <td><?= htmlspecialchars($row['position']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</div>
<?php render_footer(); ?>
