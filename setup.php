<?php
require_once __DIR__ . '/includes/db.php';

try {
    $pdo = db();

    $queries = [
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(120) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS finance_records (
            id INT AUTO_INCREMENT PRIMARY KEY,
            description VARCHAR(150) NOT NULL,
            category VARCHAR(80) NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            status VARCHAR(50) NOT NULL,
            created_at DATE NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS employees (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            department VARCHAR(100) NOT NULL,
            position VARCHAR(100) NOT NULL,
            salary DECIMAL(10,2) NOT NULL,
            hire_date DATE NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
        "CREATE TABLE IF NOT EXISTS inventory (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_name VARCHAR(120) NOT NULL,
            sku VARCHAR(50) NOT NULL UNIQUE,
            stock_qty INT NOT NULL,
            reorder_level INT NOT NULL,
            supplier VARCHAR(120) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    ];

    foreach ($queries as $sql) {
        $pdo->exec($sql);
    }

    $existingUser = $pdo->query("SELECT COUNT(*) AS total FROM users")->fetch()['total'] ?? 0;
    if ((int)$existingUser === 0) {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Admin User', 'admin@example.com', password_hash('password', PASSWORD_DEFAULT), 'Administrator']);
    }

    $existingFinance = $pdo->query("SELECT COUNT(*) AS total FROM finance_records")->fetch()['total'] ?? 0;
    if ((int)$existingFinance === 0) {
        $rows = [
            ['Office Rent', 'Expense', 18000, 'Paid', '2026-01-05'],
            ['Consulting Invoice', 'Income', 46000, 'Paid', '2026-01-08'],
            ['Software Licenses', 'Expense', 5200, 'Pending', '2026-01-10'],
            ['Supplier Payment', 'Expense', 12400, 'Paid', '2026-01-15'],
            ['Maintenance Contract', 'Income', 22000, 'Paid', '2026-01-18'],
        ];
        $stmt = $pdo->prepare("INSERT INTO finance_records (description, category, amount, status, created_at) VALUES (?, ?, ?, ?, ?)");
        foreach ($rows as $row) { $stmt->execute($row); }
    }

    $existingEmployees = $pdo->query("SELECT COUNT(*) AS total FROM employees")->fetch()['total'] ?? 0;
    if ((int)$existingEmployees === 0) {
        $rows = [
            ['Takalani Mathanya', 'Operations', 'Systems Analyst', 28000, '2025-08-01'],
            ['Lerato Dube', 'Finance', 'Account Assistant', 22000, '2025-09-12'],
            ['Chris Nkosi', 'HR', 'HR Officer', 24000, '2025-10-02'],
            ['Anele Mokoena', 'Inventory', 'Store Controller', 21000, '2025-11-21'],
            ['Zinhle Maseko', 'IT', 'Support Technician', 20000, '2025-12-10'],
        ];
        $stmt = $pdo->prepare("INSERT INTO employees (name, department, position, salary, hire_date) VALUES (?, ?, ?, ?, ?)");
        foreach ($rows as $row) { $stmt->execute($row); }
    }

    $existingInventory = $pdo->query("SELECT COUNT(*) AS total FROM inventory")->fetch()['total'] ?? 0;
    if ((int)$existingInventory === 0) {
        $rows = [
            ['Laptop Dock', 'ERP-001', 16, 8, 'Nova Tech'],
            ['Barcode Scanner', 'ERP-002', 7, 10, 'Retail Source'],
            ['Receipt Printer', 'ERP-003', 12, 5, 'PrintFast'],
            ['Office Chair', 'ERP-004', 4, 6, 'Workspace Co'],
            ['Router', 'ERP-005', 9, 4, 'Net Supply'],
            ['POS Tablet', 'ERP-006', 3, 5, 'Retail Source'],
        ];
        $stmt = $pdo->prepare("INSERT INTO inventory (product_name, sku, stock_qty, reorder_level, supplier) VALUES (?, ?, ?, ?, ?)");
        foreach ($rows as $row) { $stmt->execute($row); }
    }

    echo "<h2>Setup complete</h2>";
    echo "<p>Demo data created successfully.</p>";
    echo "<p><a href='index.php'>Go to login</a></p>";
} catch (Throwable $e) {
    http_response_code(500);
    echo "<h2>Setup failed</h2>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}
