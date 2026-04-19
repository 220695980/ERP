<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$error = '';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    try {
        $stmt = db()->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];
            header('Location: dashboard.php');
            exit;
        }

        $error = 'Invalid email or password.';
    } catch (Throwable $e) {
        $error = 'Database connection failed. Run setup.php after creating config.php.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ERP Login</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: Arial, Helvetica, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(60,197,255,0.18), transparent 32%),
                radial-gradient(circle at bottom center, rgba(127,124,255,0.18), transparent 30%),
                linear-gradient(135deg, #07111e, #06121f 45%, #0b1629 100%);
            color: #e7f3ff;
        }
        .panel {
            width: min(420px, calc(100vw - 32px));
            padding: 28px;
            border-radius: 24px;
            border: 1px solid rgba(88,150,193,0.25);
            background: rgba(16,29,43,0.92);
            box-shadow: 0 14px 38px rgba(0,0,0,0.30);
        }
        h1 { margin: 0 0 10px; font-size: 34px; }
        h1 span { color: #3cc5ff; }
        p { color: #9fb7ca; }
        label { display: block; margin: 16px 0 8px; color: #cde5f7; }
        input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid rgba(88,150,193,0.25);
            background: rgba(255,255,255,0.03);
            color: #fff;
        }
        button {
            width: 100%;
            margin-top: 18px;
            padding: 14px 16px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #3cc5ff, #4fa6ff);
            color: #052033;
            font-weight: 700;
            cursor: pointer;
        }
        .info, .error {
            margin-top: 14px;
            padding: 12px 14px;
            border-radius: 12px;
        }
        .info { background: rgba(255,255,255,0.04); color: #9fb7ca; }
        .error { background: rgba(255,122,122,0.10); color: #ffb6b6; border: 1px solid rgba(255,122,122,0.22); }
        small { color: #9fb7ca; }
    </style>
</head>
<body>
    <div class="panel">
        <h1>ERP<span>.</span></h1>
        <p>A comprehensive system to manage finance, HR, and inventory under one platform.</p>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="admin@example.com" required />

            <label for="password">Password</label>
            <input id="password" name="password" type="password" value="password" required />

            <button type="submit">Sign In</button>
        </form>

        <div class="info">
            <strong>Demo account</strong><br />
            admin@example.com / password
        </div>
        <small>Before logging in, set up the database with config.php and setup.php.</small>
    </div>
</body>
</html>
