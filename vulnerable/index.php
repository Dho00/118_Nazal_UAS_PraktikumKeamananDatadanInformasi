<?php
require_once 'config.php';

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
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
    <title>Dashboard - Vulnerable Version</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        .header {
            background: #ff6b6b;
            color: white;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .header h1 {
            display: inline-block;
        }
        .user-info {
            float: right;
            margin-top: 5px;
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .warning-banner {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .modules {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .module-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .module-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .module-card h3 {
            color: #333;
            margin-bottom: 10px;
        }
        .vulnerability-tag {
            background: #ff6b6b;
            color: white;
            padding: 3px 10px;
            border-radius: 3px;
            font-size: 12px;
            display: inline-block;
            margin-bottom: 15px;
        }
        .module-card p {
            color: #666;
            margin-bottom: 15px;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #ff6b6b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #ee5a6f;
        }
        .logout-btn {
            background: #666;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>⚠️ Vulnerable Version</h1>
        <div class="user-info">
            Welcome, <strong><?php echo $username; ?></strong>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        <div style="clear: both;"></div>
    </div>
    
    <div class="container">
        <div class="warning-banner">
            <strong>⚠️ WARNING:</strong> This is a VULNERABLE version for educational purposes only. 
            DO NOT use in production!
        </div>
        
        <div class="modules">
            <div class="module-card">
                <h3>💬 Comment System</h3>
                <span class="vulnerability-tag">XSS Vulnerable</span>
                <span class="vulnerability-tag">CSRF Vulnerable</span>
                <p>Submit dan lihat komentar. Tidak ada validasi input atau CSRF protection.</p>
                <a href="comments.php" class="btn">Buka Modul</a>
            </div>
            
            <div class="module-card">
                <h3>📁 File Viewer</h3>
                <span class="vulnerability-tag">LFI Vulnerable</span>
                <p>Lihat file yang tersimpan. Parameter 'file' tidak divalidasi dengan baik.</p>
                <a href="file_viewer.php" class="btn">Buka Modul</a>
            </div>
            
            <div class="module-card">
                <h3>🌐 URL Fetcher</h3>
                <span class="vulnerability-tag">SSRF Vulnerable</span>
                <p>Fetch konten dari URL eksternal. Tidak ada whitelist atau validasi URL.</p>
                <a href="url_fetcher.php" class="btn">Buka Modul</a>
            </div>
            
            <div class="module-card">
                <h3>🔑 Login System</h3>
                <span class="vulnerability-tag">Brute Force</span>
                <span class="vulnerability-tag">Weak Password</span>
                <p>Sistem login tanpa rate limiting dan password tidak di-hash.</p>
                <a href="logout.php" class="btn">Test Login</a>
            </div>
        </div>
    </div>
</body>
</html>