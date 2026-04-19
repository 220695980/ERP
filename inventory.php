<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';
require_login();

$items = db()->query('SELECT product_name, sku, stock_qty, reorder_level, supplier FROM inventory ORDER BY product_name ASC')->fetchAll();

render_header('Inventory Module');
?>
<section class="card">
    <h2>Inventory Control</h2>
    <p>Track stock levels and suppliers to reduce overstock and shortages.</p>
    <div class="metric-row">
        <div class="metric"><div class="label">Products</div><div class="value"><?= count($items) ?></div></div>
        <div class="metric"><div class="label">Suppliers</div><div class="value"><?= count(array_unique(array_column($items, 'supplier'))) ?></div></div>
        <div class="metric"><div class="label">Low Stock</div><div class="value"><?= count(array_filter($items, fn($i) => $i['stock_qty'] <= $i['reorder_level'])) ?></div></div>
        <div class="metric"><div class="label">Module</div><div class="value">Inventory</div></div>
    </div>
</section>

<section class="card" style="margin-top:18px;">
    <h2>Stock List</h2>
    <table>
        <thead><tr><th>Product</th><th>SKU</th><th>Stock Qty</th><th>Reorder Level</th><th>Supplier</th></tr></thead>
        <tbody>
        <?php foreach ($items as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td><?= htmlspecialchars($row['sku']) ?></td>
                <td class="<?= (int)$row['stock_qty'] <= (int)$row['reorder_level'] ? 'status-low' : 'status-ok' ?>"><?= (int)$row['stock_qty'] ?></td>
                <td><?= (int)$row['reorder_level'] ?></td>
                <td><?= htmlspecialchars($row['supplier']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php render_footer(); ?>
