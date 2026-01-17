<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// MITIGASI 1: URL Whitelist - Hanya domain tertentu yang diizinkan
// MITIGASI 2: Validasi URL scheme (hanya http/https)
// MITIGASI 3: Blacklist internal IP addresses
// MITIGASI 4: Rate limiting untuk mencegah abuse

$content = '';
$error = '';
$success = false;

// Whitelist of allowed domains
$allowed_domains = [
    'api.github.com',
    'httpbin.org',
    'jsonplaceholder.typicode.com'
];

function is_private_ip($ip) {
    // Check if IP is private/internal
    $private_ranges = [
        '10.0.0.0|10.255.255.255',
        '172.16.0.0|172.31.255.255',
        '192.168.0.0|192.168.255.255',
        '127.0.0.0|127.255.255.255',
        '169.254.0.0|169.254.255.255'
    ];
    
    $ip_long = ip2long($ip);
    foreach ($private_ranges as $range) {
        list($start, $end) = explode('|', $range);
        if ($ip_long >= ip2long($start) && $ip_long <= ip2long($end)) {
            return true;
        }
    }
    return false;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate CSRF token
    if (!validate_csrf_token($_POST['csrf_token'])) {
        $error = 'Invalid CSRF token!';
    } elseif (!check_rate_limit('url_fetch', 10, 300)) {
        $error = 'Rate limit exceeded! Please wait 5 minutes.';
    } else {
        $url = $_POST['url'];
        
        // Validate URL format
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            $error = 'URL tidak valid!';
        } else {
            $parsed_url = parse_url($url);
            
            // Check scheme (only http/https)
            if (!in_array($parsed_url['scheme'], ['http', 'https'])) {
                $error = 'Hanya HTTP/HTTPS yang diizinkan!';
            } 
            // Check if domain is in whitelist
            elseif (!in_array($parsed_url['host'], $allowed_domains)) {
                $error = 'Domain tidak ada dalam whitelist! Allowed: ' . implode(', ', $allowed_domains);
            } 
            else {
                // Resolve hostname to IP
                $ip = gethostbyname($parsed_url['host']);
                
                // Check if IP is private/internal
                if (is_private_ip($ip)) {
                    $error = 'Tidak dapat mengakses IP internal/private!';
                } else {
                    // Safe to fetch
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false); // Prevent redirect to malicious URL
                    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
                    curl_setopt($ch, CURLOPT_MAXREDIRS, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
                    
                    $content = curl_exec($ch);
                    
                    if (curl_errno($ch)) {
                        $error = 'Error: ' . curl_error($ch);
                    } else {
                        $success = true;
                    }
                    
                    curl_close($ch);
                }
            }
        }
    }
}

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Fetcher - Secure</title>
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
            background: #51cf66;
            color: white;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .security-info {
            background: #d3f9d8;
            border: 2px solid #51cf66;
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
        .form-group input:focus {
            outline: none;
            border-color: #51cf66;
        }
        .btn {
            padding: 10px 25px;
            background: #51cf66;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background: #37b24d;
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
            border: 1px solid #dee2e6;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }
        .whitelist-box {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .whitelist-box h4 {
            color: #1971c2;
            margin-bottom: 10px;
        }
        .whitelist-box ul {
            margin-left: 20px;
        }
        .security-features {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .security-features h4 {
            color: #1971c2;
            margin-bottom: 10px;
        }
        .security-features ul {
            margin-left: 20px;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #51cf66;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🌐 URL Fetcher (Secure)</h1>
    </div>
    
    <div class="container">
        <div class="security-info">
            <strong>✅ Mitigasi Keamanan:</strong>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li><strong>Domain Whitelist:</strong> Hanya domain tertentu yang diizinkan</li>
                <li><strong>Scheme Validation:</strong> Hanya HTTP/HTTPS yang diterima</li>
                <li><strong>IP Blacklist:</strong> Private/internal IP addresses diblokir</li>
                <li><strong>No Redirect:</strong> FOLLOWLOCATION dimatikan untuk prevent redirect attacks</li>
                <li><strong>Rate Limiting:</strong> Maksimal 10 request per 5 menit</li>
            </ul>
        </div>
        
        <div class="whitelist-box">
            <h4>✅ Allowed Domains:</h4>
            <ul>
                <?php foreach ($allowed_domains as $domain): ?>
                    <li><code><?php echo $domain; ?></code></li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <div class="url-form">
            <h3>Fetch URL Content:</h3>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="form-group">
                    <label>URL:</label>
                    <input type="text" name="url" placeholder="https://api.github.com" 
                           value="<?php echo isset($_POST['url']) ? htmlspecialchars($_POST['url']) : ''; ?>" required>
                </div>
                <button type="submit" class="btn">Fetch Content</button>
            </form>
            
            <div style="margin-top: 15px; font-size: 13px; color: #666;">
                <strong>Contoh URL yang valid:</strong><br>
                • https://api.github.com<br>
                • https://httpbin.org/get<br>
                • https://jsonplaceholder.typicode.com/posts/1
            </div>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success && $content): ?>
            <div class="result-box">
                <h3>Response (First 5000 characters):</h3>
                <pre><?php echo htmlspecialchars(substr($content, 0, 5000)); ?></pre>
            </div>
        <?php endif; ?>
        
        <div class="security-features">
            <h4>🛡️ Perbedaan dengan Versi Vulnerable:</h4>
            <ul>
                <li><strong>Whitelist:</strong> Hanya domain yang terdaftar bisa diakses</li>
                <li><strong>parse_url():</strong> Parsing dan validasi URL sebelum request</li>
                <li><strong>gethostbyname():</strong> Resolve hostname dan cek IP address</li>
                <li><strong>is_private_ip():</strong> Fungsi custom untuk deteksi private IP</li>
                <li><strong>FOLLOWLOCATION = false:</strong> Mencegah redirect ke URL berbahaya</li>
                <li><strong>CSRF Protection:</strong> Token validation di setiap request</li>
            </ul>
        </div>
        
        <a href="index.php" class="back-link">← Kembali ke Dashboard</a>
    </div>
</body>
</html>