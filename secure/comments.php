<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// MITIGASI 1: XSS Prevention - Output encoding dengan htmlspecialchars
// MITIGASI 2: CSRF Protection - Token validation
// MITIGASI 3: Input Validation - Panjang dan karakter

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment'])) {
    // Validate CSRF token
    if (!validate_csrf_token($_POST['csrf_token'])) {
        $error_message = 'Invalid CSRF token!';
    } else {
        $comment = $_POST['comment'];
        $user_id = $_SESSION['user_id'];
        
        // Input validation
        if (strlen($comment) < 3) {
            $error_message = 'Komentar minimal 3 karakter!';
        } elseif (strlen($comment) > 500) {
            $error_message = 'Komentar maksimal 500 karakter!';
        } else {
            // Use prepared statement
            $stmt = $conn->prepare("INSERT INTO comments (user_id, comment) VALUES (?, ?)");
            $stmt->bind_param("is", $user_id, $comment);
            
            if ($stmt->execute()) {
                $success_message = 'Komentar berhasil ditambahkan!';
                // Regenerate CSRF token after successful submission
                unset($_SESSION['csrf_token']);
            } else {
                $error_message = 'Gagal menambahkan komentar!';
            }
            
            $stmt->close();
        }
    }
}

// Fetch all comments with prepared statement
$stmt = $conn->prepare("SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC");
$stmt->execute();
$result = $stmt->get_result();

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comments - Secure</title>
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
            max-width: 800px;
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
        .comment-form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .comment-form h3 {
            margin-bottom: 15px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            resize: vertical;
            min-height: 100px;
            font-family: Arial, sans-serif;
        }
        .form-group textarea:focus {
            outline: none;
            border-color: #51cf66;
        }
        .char-count {
            text-align: right;
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .btn {
            padding: 10px 25px;
            background: #51cf66;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn:hover {
            background: #37b24d;
        }
        .success {
            background: #d3f9d8;
            color: #2b8a3e;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #51cf66;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
        }
        .comments-list {
            margin-top: 20px;
        }
        .comment-item {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        .comment-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .comment-author {
            font-weight: bold;
            color: #51cf66;
        }
        .comment-date {
            color: #999;
            font-size: 14px;
        }
        .comment-content {
            color: #333;
            line-height: 1.6;
            word-wrap: break-word;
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
        <h1>💬 Comment System (Secure)</h1>
    </div>
    
    <div class="container">
        <div class="security-info">
            <strong>✅ Mitigasi Keamanan:</strong>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li><strong>XSS Prevention:</strong> Output di-encode dengan htmlspecialchars()</li>
                <li><strong>CSRF Protection:</strong> Token validation pada setiap form submission</li>
                <li><strong>Input Validation:</strong> Validasi panjang dan karakter input</li>
                <li><strong>Prepared Statements:</strong> Mencegah SQL Injection</li>
            </ul>
        </div>
        
        <?php if ($success_message): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <div class="comment-form">
            <h3>Tambah Komentar</h3>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="form-group">
                    <label>Komentar:</label>
                    <textarea name="comment" id="comment" maxlength="500" required></textarea>
                    <div class="char-count">
                        <span id="charCount">0</span>/500 karakter
                    </div>
                </div>
                <button type="submit" class="btn">Submit Comment</button>
            </form>
        </div>
        
        <div class="comments-list">
            <h3>Semua Komentar:</h3>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($comment = $result->fetch_assoc()): ?>
                    <div class="comment-item">
                        <div class="comment-header">
                            <span class="comment-author"><?php echo htmlspecialchars($comment['username']); ?></span>
                            <span class="comment-date"><?php echo htmlspecialchars($comment['created_at']); ?></span>
                        </div>
                        <div class="comment-content">
                            <!-- SECURE: Output encoding to prevent XSS -->
                            <?php echo nl2br(htmlspecialchars($comment['comment'])); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; color: #666; padding: 20px;">Belum ada komentar.</p>
            <?php endif; ?>
        </div>
        
        <div class="security-features">
            <h4>🛡️ Perbedaan dengan Versi Vulnerable:</h4>
            <ul>
                <li><strong>htmlspecialchars():</strong> Semua output user di-encode, script tidak akan dieksekusi</li>
                <li><strong>CSRF Token:</strong> Setiap form memiliki token unik yang divalidasi</li>
                <li><strong>Input Validation:</strong> Panjang karakter dibatasi (3-500)</li>
                <li><strong>Prepared Statements:</strong> Query menggunakan parameterized query</li>
            </ul>
        </div>
        
        <a href="index.php" class="back-link">← Kembali ke Dashboard</a>
    </div>
    
    <script>
        // Character counter
        const textarea = document.getElementById('comment');
        const charCount = document.getElementById('charCount');
        
        textarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
    </script>
</body>
</html>