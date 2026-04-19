ERP PHP Demo Project

This is a simple ERP demo project generated from the provided project card:
- Project: ERP
- Description: A comprehensive system to manage core business operations including finance, HR, and inventory under one platform.
- Tech stack requested: HTML, CSS, Javascript, MariaDB, PHP
- Requirement applied: all code files are in PHP

How to run:
1. Copy the project folder to your PHP server root (for example htdocs in XAMPP).
2. Rename config.sample.php to config.php and update the database settings.
3. Open your browser and run setup.php once to create the database tables.
4. Open index.php

Default demo login:
- Email: admin@example.com
- Password: password

Files:
- index.php               Login page
- dashboard.php           Main ERP dashboard
- finance.php             Finance module
- hr.php                  HR module
- inventory.php           Inventory module
- reports.php             KPI summary page
- logout.php              Logout
- setup.php               Creates demo tables and seed data
- config.sample.php       Database configuration template
- includes/db.php         PDO database connection
- includes/auth.php       Authentication check
- includes/layout.php     Shared header/footer/layout helpers

Notes:
- Styling and small client-side interactions are embedded inside PHP files to keep code files in PHP only.
- This is a beginner-friendly demo starter and can be extended into a full ERP system.
