<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'], $_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Secure Version</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .header { background: #51cf66; color: white; padding: 20px; }
        .header h1 { display: inline-block; }
        .user-info { float: right; margin-top: 5px; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .security-banner {
            background: #d3f9d8;
            border: 2px solid #51cf66;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .modules {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .module-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .security-tag {
            background: #51cf66;
            color: white;
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 12px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #51cf66;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .logout-btn {
            background: #666;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>✅ Secure Version</h1>
    <div class="user-info">
        Welcome,
        <strong><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></strong>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    <div style="clear: both;"></div>
</div>

<div class="container">
    <div class="security-banner">
        <strong>✅ SECURE:</strong> Versi ini telah dimitigasi dengan berbagai kontrol keamanan.
    </div>

    <div class="modules">
        <div class="module-card">
            <h3>💬 Comment System</h3>
            <span class="security-tag">XSS Protected</span>
            <span class="security-tag">CSRF Protected</span>
            <p>Output di-encode, CSRF token validation, dan input validation.</p>
            <a href="comments.php" class="btn">Buka Modul</a>
        </div>

        <div class="module-card">
            <h3>📁 File Viewer</h3>
            <span class="security-tag">LFI Protected</span>
            <p>UUID mapping, whitelist directory, dan path validation.</p>
            <a href="file_viewer.php" class="btn">Buka Modul</a>
        </div>

        <div class="module-card">
            <h3>🌐 URL Fetcher</h3>
            <span class="security-tag">SSRF Protected</span>
            <p>Domain whitelist, IP validation, dan rate limiting.</p>
            <a href="url_fetcher.php" class="btn">Buka Modul</a>
        </div>

        <div class="module-card">
            <h3>🔑 Login System</h3>
            <span class="security-tag">Brute Force Protected</span>
            <span class="security-tag">Hashed Password</span>
            <p>Rate limiting, bcrypt hashing, dan prepared statements.</p>
            <a href="logout.php" class="btn">Test Login</a>
        </div>
    </div>
</div>

</body>
</html>
