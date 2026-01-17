<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// KERENTANAN: Local File Inclusion (LFI)
// Parameter 'file' tidak divalidasi, memungkinkan akses file sistem

$file_content = '';
$error = '';

if (isset($_GET['file'])) {
    $file = $_GET['file']; // Vulnerable: No sanitization or validation
    
    // Vulnerable: Direct file inclusion
    if (file_exists($file)) {
        $file_content = file_get_contents($file);
    } else {
        $error = "File tidak ditemukan: " . htmlspecialchars($file);
    }
}

// Sample files for testing
$sample_files = [
    'uploads/sample1.txt',
    'uploads/sample2.txt',
    'config.php' // Showing this demonstrates the vulnerability
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Viewer - Vulnerable</title>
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
        .file-selector {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .file-list {
            margin-top: 15px;
        }
        .file-list a {
            display: block;
            padding: 10px;
            background: #f8f9fa;
            margin-bottom: 5px;
            text-decoration: none;
            color: #333;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .file-list a:hover {
            background: #e9ecef;
        }
        .file-content {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .file-content pre {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            border: 1px solid #dee2e6;
        }
        .lfi-example {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .lfi-example h4 {
            color: #721c24;
            margin-bottom: 10px;
        }
        .lfi-example code {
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
        <h1>📁 File Viewer (Vulnerable)</h1>
    </div>
    
    <div class="container">
        <div class="warning">
            <strong>⚠️ Kerentanan: Local File Inclusion (LFI)</strong>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li>Parameter 'file' tidak divalidasi</li>
                <li>Memungkinkan akses ke file sistem</li>
                <li>Bisa membaca file sensitif seperti config.php, /etc/passwd (Linux)</li>
            </ul>
        </div>
        
        <div class="file-selector">
            <h3>Pilih File:</h3>
            <div class="file-list">
                <a href="?file=uploads/sample1.txt">📄 sample1.txt</a>
                <a href="?file=uploads/sample2.txt">📄 sample2.txt</a>
                <a href="?file=config.php">🔓 config.php (Sensitive!)</a>
            </div>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($file_content): ?>
            <div class="file-content">
                <h3>Isi File:</h3>
                <pre><?php echo htmlspecialchars($file_content); ?></pre>
            </div>
        <?php endif; ?>
        
        <div class="lfi-example">
            <h4>🧪 Test LFI Payload:</h4>
            <p>Coba akses URL berikut untuk membaca file sistem:</p>
            <code>?file=config.php</code>
            <code>?file=../index.php</code>
            <code>?file=../../../../etc/passwd (Linux)</code>
            <code>?file=../../../../windows/system32/drivers/etc/hosts (Windows)</code>
        </div>
        
        <a href="index.php" class="back-link">← Kembali ke Dashboard</a>
    </div>
    
    <script>
        // Create sample files if they don't exist (for demo purposes)
        // In real scenario, files would already exist
    </script>
</body>
</html>