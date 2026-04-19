<?php
require_once __DIR__ . '/auth.php';

function render_header(string $title): void
{
    $user = current_user();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title><?= htmlspecialchars($title) ?></title>
        <style>
            :root {
                --bg1: #07111e;
                --bg2: #0a2237;
                --panel: rgba(16, 29, 43, 0.90);
                --border: rgba(88, 150, 193, 0.25);
                --text: #e7f3ff;
                --muted: #9fb7ca;
                --accent: #3cc5ff;
                --accent2: #7f7cff;
                --success: #5ad08c;
                --warning: #ffcc66;
                --danger: #ff7a7a;
            }

            * { box-sizing: border-box; }
            body {
                margin: 0;
                font-family: Arial, Helvetica, sans-serif;
                color: var(--text);
                background:
                    radial-gradient(circle at top left, rgba(60,197,255,0.18), transparent 32%),
                    radial-gradient(circle at bottom center, rgba(127,124,255,0.18), transparent 30%),
                    linear-gradient(135deg, var(--bg1), #06121f 45%, #0b1629 100%);
                min-height: 100vh;
            }
            a { color: inherit; text-decoration: none; }
            .shell { display: grid; grid-template-columns: 250px 1fr; min-height: 100vh; }
            .sidebar {
                border-right: 1px solid var(--border);
                background: rgba(5, 15, 27, 0.68);
                backdrop-filter: blur(8px);
                padding: 28px 18px;
            }
            .brand {
                font-size: 28px;
                font-weight: 800;
                margin-bottom: 28px;
                letter-spacing: 1px;
            }
            .brand span { color: var(--accent); }
            .nav a {
                display: block;
                padding: 12px 14px;
                margin-bottom: 10px;
                border: 1px solid var(--border);
                border-radius: 14px;
                color: var(--muted);
                transition: 0.2s ease;
            }
            .nav a:hover, .nav a.active {
                color: var(--text);
                border-color: rgba(60,197,255,0.55);
                box-shadow: 0 0 0 1px rgba(60,197,255,0.15) inset;
                background: rgba(60,197,255,0.08);
            }
            .content { padding: 28px; }
            .topbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 16px;
                margin-bottom: 24px;
                padding: 18px 20px;
                border: 1px solid var(--border);
                border-radius: 18px;
                background: var(--panel);
            }
            .topbar small { color: var(--muted); display: block; margin-top: 6px; }
            .user-badge {
                padding: 10px 14px;
                border-radius: 999px;
                border: 1px solid var(--border);
                background: rgba(255,255,255,0.03);
                color: var(--muted);
            }
            .grid {
                display: grid;
                grid-template-columns: repeat(12, 1fr);
                gap: 18px;
            }
            .card {
                grid-column: span 12;
                border: 1px solid var(--border);
                border-radius: 22px;
                background: var(--panel);
                padding: 22px;
                box-shadow: 0 10px 24px rgba(0,0,0,0.18);
            }
            .card h2, .card h3 { margin-top: 0; }
            .metric-row {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 18px;
            }
            .metric {
                padding: 20px;
                border: 1px solid var(--border);
                border-radius: 18px;
                background: rgba(255,255,255,0.02);
            }
            .metric .label { color: var(--muted); font-size: 13px; }
            .metric .value { font-size: 28px; font-weight: 700; margin-top: 10px; }
            .pill {
                display: inline-block;
                padding: 6px 10px;
                border-radius: 999px;
                border: 1px solid var(--border);
                color: var(--muted);
                font-size: 12px;
                margin-right: 8px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 14px;
            }
            th, td {
                text-align: left;
                padding: 12px 10px;
                border-bottom: 1px solid rgba(255,255,255,0.08);
            }
            th { color: var(--muted); font-size: 13px; }
            .btn {
                display: inline-block;
                padding: 10px 16px;
                border-radius: 12px;
                background: linear-gradient(135deg, var(--accent), #4fa6ff);
                color: #052033;
                font-weight: 700;
                border: none;
                cursor: pointer;
            }
            .btn.secondary {
                background: transparent;
                color: var(--text);
                border: 1px solid var(--border);
            }
            .two-col { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 18px; }
            .chart-bar {
                height: 12px; border-radius: 999px; background: rgba(255,255,255,0.08); overflow: hidden; margin-top: 8px;
            }
            .chart-bar > span {
                display: block; height: 100%;
                background: linear-gradient(90deg, var(--accent), var(--accent2));
            }
            .status-ok { color: var(--success); }
            .status-low { color: var(--warning); }
            .status-bad { color: var(--danger); }
            @media (max-width: 900px) {
                .shell { grid-template-columns: 1fr; }
                .sidebar { border-right: none; border-bottom: 1px solid var(--border); }
                .metric-row, .two-col { grid-template-columns: 1fr; }
            }
        </style>
    </head>
    <body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">ERP<span>.</span></div>
            <nav class="nav">
                <a href="dashboard.php">Dashboard</a>
                <a href="finance.php">Finance</a>
                <a href="hr.php">HR</a>
                <a href="inventory.php">Inventory</a>
                <a href="reports.php">Reports</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>
        <main class="content">
            <div class="topbar">
                <div>
                    <strong><?= htmlspecialchars($title) ?></strong>
                    <small>Manage finance, HR, and inventory in one place.</small>
                </div>
                <div class="user-badge">
                    <?= $user ? 'Signed in as ' . htmlspecialchars($user['name']) : 'ERP Demo' ?>
                </div>
            </div>
    <?php
}

function render_footer(): void
{
    ?>
        </main>
    </div>
    <script>
        document.querySelectorAll('.nav a').forEach(function(link) {
            if (location.pathname.endsWith(link.getAttribute('href'))) {
                link.classList.add('active');
            }
        });
    </script>
    </body>
    </html>
    <?php
}
