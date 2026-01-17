<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UAS Keamanan Web - Pilih Versi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 800px;
            width: 100%;
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            text-align: center;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .version-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
        }
        .version-card {
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        .version-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .vulnerable {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
        }
        .secure {
            background: linear-gradient(135deg, #51cf66 0%, #37b24d 100%);
            color: white;
        }
        .version-card h2 {
            margin-bottom: 15px;
            font-size: 24px;
        }
        .version-card p {
            margin-bottom: 20px;
            opacity: 0.9;
        }
        .version-card a {
            display: inline-block;
            padding: 12px 30px;
            background: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .vulnerable a {
            color: #ff6b6b;
        }
        .secure a {
            color: #51cf66;
        }
        .version-card a:hover {
            background: rgba(255,255,255,0.9);
        }
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 30px;
            border-left: 4px solid #667eea;
        }
        .info-box h3 {
            color: #333;
            margin-bottom: 10px;
        }
        .info-box ul {
            margin-left: 20px;
            color: #666;
        }
        .info-box li {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔒 UAS Keamanan Aplikasi Web</h1>
        <p class="subtitle">Simulasi Kerentanan & Mitigasi Keamanan Web</p>
        
        <div class="version-container">
            <div class="version-card vulnerable">
                <h2>⚠️ Vulnerable</h2>
                <p>Versi dengan kerentanan keamanan untuk pembelajaran</p>
                <a href="vulnerable/">Buka Versi Vulnerable</a>
            </div>
            
            <div class="version-card secure">
                <h2>✅ Secure</h2>
                <p>Versi aman dengan mitigasi keamanan</p>
                <a href="secure/">Buka Versi Secure</a>
            </div>
        </div>
        
        <div class="info-box">
            <h3>📋 Modul yang Tersedia:</h3>
            <ul>
                <li><strong>Login System</strong> - Rentan Brute Force & Password Lemah</li>
                <li><strong>Comment System</strong> - Rentan XSS & CSRF</li>
                <li><strong>File Viewer</strong> - Rentan Local File Inclusion (LFI)</li>
                <li><strong>URL Fetcher</strong> - Rentan Server-Side Request Forgery (SSRF)</li>
            </ul>
        </div>
    </div>
</body>
</html>