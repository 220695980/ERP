<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';
require_login();

$financeTotal = (float)(db()->query("SELECT COALESCE(SUM(amount),0) AS total FROM finance_records WHERE status = 'Paid'")->fetch()['total'] ?? 0);
$employeeCount = (int)(db()->query("SELECT COUNT(*) AS total FROM employees")->fetch()['total'] ?? 0);
$productCount = (int)(db()->query("SELECT COUNT(*) AS total FROM inventory")->fetch()['total'] ?? 0);
$lowStockCount = (int)(db()->query("SELECT COUNT(*) AS total FROM inventory WHERE stock_qty <= reorder_level")->fetch()['total'] ?? 0);

render_header('Reports');
?>
<section class="card">
    <h2>KPI Summary</h2>
    <p>Simple reporting page for a PHP and MariaDB ERP starter project.</p>
    <div class="metric-row">
        <div class="metric"><div class="label">Paid Revenue</div><div class="value">R <?= number_format($financeTotal, 2) ?></div></div>
        <div class="metric"><div class="label">Employees</div><div class="value"><?= $employeeCount ?></div></div>
        <div class="metric"><div class="label">Products</div><div class="value"><?= $productCount ?></div></div>
        <div class="metric"><div class="label">Low Stock Items</div><div class="value"><?= $lowStockCount ?></div></div>
    </div>
</section>

<section class="card" style="margin-top:18px;">
    <h2>Management Notes</h2>
    <ul>
        <li>Finance data is pulled from the finance_records table.</li>
        <li>HR data is pulled from the employees table.</li>
        <li>Inventory alerts are based on stock quantity versus reorder level.</li>
        <li>You can extend this project with purchase orders, payroll, audit logs, and role-based access.</li>
    </ul>
</section>
<?php render_footer(); ?>
