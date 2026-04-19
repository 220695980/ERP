<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/layout.php';
require_login();

$employees = db()->query('SELECT name, department, position, salary, hire_date FROM employees ORDER BY hire_date DESC')->fetchAll();

render_header('HR Module');
?>
<section class="card">
    <h2>Human Resources</h2>
    <p>Store and review staff information across departments.</p>
    <div class="metric-row">
        <div class="metric"><div class="label">Employees</div><div class="value"><?= count($employees) ?></div></div>
        <div class="metric"><div class="label">Departments</div><div class="value"><?= count(array_unique(array_column($employees, 'department'))) ?></div></div>
        <div class="metric"><div class="label">Newest Hire</div><div class="value"><?= htmlspecialchars($employees[0]['name'] ?? 'N/A') ?></div></div>
        <div class="metric"><div class="label">Module</div><div class="value">HR</div></div>
    </div>
</section>

<section class="card" style="margin-top:18px;">
    <h2>Employee Directory</h2>
    <table>
        <thead><tr><th>Name</th><th>Department</th><th>Position</th><th>Salary</th><th>Hire Date</th></tr></thead>
        <tbody>
        <?php foreach ($employees as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['department']) ?></td>
                <td><?= htmlspecialchars($row['position']) ?></td>
                <td>R <?= number_format((float)$row['salary'], 2) ?></td>
                <td><?= htmlspecialchars($row['hire_date']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php render_footer(); ?>
