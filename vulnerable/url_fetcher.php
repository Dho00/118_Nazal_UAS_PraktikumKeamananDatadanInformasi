<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// KERENTANAN: Server-Side Request Forgery (SSRF)
// URL tidak divalidasi, memungkinkan akses ke internal resources

$content = '';
$error = '';

if (isset($_POST['url'])) {
    $url = $_POST['url']; // Vulnerable: No URL validation or whitelist
    
    // Vulnerable: Direct cURL request without validation
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $content = curl_exec($ch);
    
    if (curl_errno($ch)) {
        $error = 'Error: ' . curl_error($ch);
    }
    
    curl_close($ch);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Fetcher - Vulnerable</title>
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
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .warning {
            background: #fff3cd;
            border: 2px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .url-form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn {
            padding: 10px 25px;
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background: #ee5a6f;
        }
        .result-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .result-box pre {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            max-height: 400px;
            overflow-y: auto;
        }
        .ssrf-example {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .ssrf-example h4 {
            color: #721c24;
            margin-bottom: 10px;
        }
        .ssrf-example code {
            background: #fff;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
            display: block;
            margin: 5px 0;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #ff6b6b;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🌐 URL Fetcher (Vulnerable)</h1>
    </div>
    
    <div class="container">
        <div class="warning">
            <strong>⚠️ Kerentanan: Server-Side Request Forgery (SSRF)</strong>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li>URL tidak divalidasi atau di-whitelist</li>
                <li>Memungkinkan akses ke internal network (localhost, 127.0.0.1)</li>
                <li>Bisa digunakan untuk port scanning internal</li>
                <li>Akses ke cloud metadata endpoints (AWS, GCP, Azure)</li>
            </ul>
        </div>
        
        <div class="url-form">
            <h3>Fetch URL Content:</h3>
            <form method="POST">
                <div class="form-group">
                    <label>URL:</label>
                    <input type="text" name="url" placeholder="https://example.com" 
                           value="<?php echo isset($_POST['url']) ? htmlspecialchars($_POST['url']) : ''; ?>" required>
                </div>
                <button type="submit" class="btn">Fetch Content</button>
            </form>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($content): ?>
            <div class="result-box">
                <h3>Response:</h3>
                <pre><?php echo htmlspecialchars(substr($content, 0, 5000)); ?></pre>
            </div>
        <?php endif; ?>
        
        <div class="ssrf-example">
            <h4>🧪 Test SSRF Payload:</h4>
            <p>Coba fetch URL berikut untuk mengakses internal resources:</p>
            <code>http://localhost/phpmyadmin/</code>
            <code>http://127.0.0.1:80</code>
            <code>http://169.254.169.254/latest/meta-data/ (AWS metadata)</code>
            <code>http://metadata.google.internal/computeMetadata/v1/ (GCP metadata)</code>
            <p style="margin-top: 10px;"><strong>Safe external test:</strong></p>
            <code>https://api.github.com</code>
            <code>https://httpbin.org/get</code>
        </div>
        
        <a href="index.php" class="back-link">← Kembali ke Dashboard</a>
    </div>
</body>
</html>