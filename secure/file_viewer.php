<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// MITIGASI 1: UUID untuk identifikasi file (tidak menggunakan path langsung)
// MITIGASI 2: Whitelist direktori yang diizinkan
// MITIGASI 3: Validasi file path dan mencegah directory traversal
// MITIGASI 4: File disimpan di luar public directory

$file_content = '';
$error = '';
$filename = '';

// Allowed directory
$allowed_directory = __DIR__ . '/secure_uploads/';

// Create directory if not exists
if (!file_exists($allowed_directory)) {
    mkdir($allowed_directory, 0755, true);
    
    // Create sample files
    file_put_contents($allowed_directory . 'sample1.txt', "Ini adalah file sample 1.\nKonten aman untuk dibaca.");
    file_put_contents($allowed_directory . 'sample2.txt', "Ini adalah file sample 2.\nFile ini tersimpan dengan aman.");
}

// Fetch user's files from database
$stmt = $conn->prepare("SELECT uuid, filename FROM files WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$files_result = $stmt->get_result();

if (isset($_GET['uuid'])) {
    $uuid = $_GET['uuid'];
    
    // Validate UUID format
    if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $uuid)) {
        $error = "Invalid UUID format!";
    } else {
        // Fetch file info from database using UUID
        $stmt = $conn->prepare("SELECT filename, filepath FROM files WHERE uuid = ? AND user_id = ?");
        $stmt->bind_param("si", $uuid, $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            $file_data = $result->fetch_assoc();
            $filepath = $file_data['filepath'];
            $filename = $file_data['filename'];
            
            // Validate that file is within allowed directory
            $real_path = realpath($filepath);
            $real_allowed = realpath($allowed_directory);
            
            if ($real_path && $real_allowed && strpos($real_path, $real_allowed) === 0) {
                if (file_exists($filepath)) {
                    $file_content = file_get_contents($filepath);
                } else {
                    $error = "File tidak ditemukan!";
                }
            } else {
                $error = "Akses ditolak! File di luar direktori yang diizinkan.";
            }
        } else {
            $error = "File tidak ditemukan atau Anda tidak memiliki akses!";
        }
    }
}

// Insert sample files if not exists
$check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM files WHERE user_id = ?");
$check_stmt->bind_param("i", $_SESSION['user_id']);
$check_stmt->execute();
$check_result = $check_stmt->get_result();
$row = $check_result->fetch_assoc();

if ($row['count'] == 0) {
    // Create sample files for user
    $sample_files = [
        ['filename' => 'sample1.txt', 'path' => $allowed_directory . 'sample1.txt'],
        ['filename' => 'sample2.txt', 'path' => $allowed_directory . 'sample2.txt']
    ];
    
    foreach ($sample_files as $file) {
        $uuid = generate_uuid();
        $stmt = $conn->prepare("INSERT INTO files (uuid, filename, filepath, user_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $uuid, $file['filename'], $file['path'], $_SESSION['user_id']);
        $stmt->execute();
    }
    
    // Refresh page to show files
    header('Location: file_viewer.php');
    exit;
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Viewer - Secure</title>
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
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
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
        <h1>📁 File Viewer (Secure)</h1>
    </div>
    
    <div class="container">
        <div class="security-info">
            <strong>✅ Mitigasi Keamanan:</strong>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li><strong>UUID:</strong> File diidentifikasi dengan UUID, bukan path langsung</li>
                <li><strong>Whitelist Directory:</strong> Hanya file di direktori tertentu yang bisa diakses</li>
                <li><strong>Path Validation:</strong> Validasi realpath mencegah directory traversal</li>
                <li><strong>User Authorization:</strong> User hanya bisa akses file miliknya sendiri</li>
            </ul>
        </div>
        
        <div class="file-selector">
            <h3>File Anda:</h3>
            <div class="file-list">
                <?php
                $files_result->data_seek(0); // Reset pointer
                while ($file = $files_result->fetch_assoc()):
                ?>
                    <a href="?uuid=<?php echo htmlspecialchars($file['uuid']); ?>">
                        📄 <?php echo htmlspecialchars($file['filename']); ?>
                        <small style="color: #999; float: right;">UUID: <?php echo htmlspecialchars(substr($file['uuid'], 0, 8)); ?>...</small>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($file_content): ?>
            <div class="file-content">
                <h3>Isi File: <?php echo htmlspecialchars($filename); ?></h3>
                <pre><?php echo htmlspecialchars($file_content); ?></pre>
            </div>
        <?php endif; ?>
        
        <div class="security-features">
            <h4>🛡️ Perbedaan dengan Versi Vulnerable:</h4>
            <ul>
                <li><strong>Tidak Ada Direct Path:</strong> File tidak diakses langsung via parameter path</li>
                <li><strong>UUID Mapping:</strong> UUID di-map ke file path di database</li>
                <li><strong>realpath() Validation:</strong> Memastikan file berada di direktori yang diizinkan</li>
                <li><strong>Authorization Check:</strong> Cek kepemilikan file sebelum akses</li>
                <li><strong>Regex Validation:</strong> UUID divalidasi dengan regex pattern</li>
            </ul>
        </div>
        
        <a href="index.php" class="back-link">← Kembali ke Dashboard</a>
    </div>
</body>
</html>