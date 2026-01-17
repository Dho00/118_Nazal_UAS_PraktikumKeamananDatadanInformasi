<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// KERENTANAN 1: XSS - Tidak ada sanitasi output
// KERENTANAN 2: CSRF - Tidak ada CSRF token

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment'])) {
    $comment = $_POST['comment']; // Vulnerable: No sanitization
    $user_id = $_SESSION['user_id'];
    
    // Insert comment directly without sanitization
    $query = "INSERT INTO comments (user_id, comment) VALUES ($user_id, '" . mysqli_real_escape_string($conn, $comment) . "')";
    mysqli_query($conn, $query);
    
    header('Location: comments.php');
    exit;
}

// Fetch all comments
$query = "SELECT c.*, u.username FROM comments c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comments - Vulnerable</title>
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
            max-width: 800px;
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
        .btn {
            padding: 10px 25px;
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn:hover {
            background: #ee5a6f;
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
            color: #ff6b6b;
        }
        .comment-date {
            color: #999;
            font-size: 14px;
        }
        .comment-content {
            color: #333;
            line-height: 1.6;
        }
        .xss-example {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .xss-example h4 {
            color: #721c24;
            margin-bottom: 10px;
        }
        .xss-example code {
            background: #fff;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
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
        <h1>💬 Comment System (Vulnerable)</h1>
    </div>
    
    <div class="container">
        <div class="warning">
            <strong>⚠️ Kerentanan:</strong>
            <ul style="margin-left: 20px; margin-top: 10px;">
                <li><strong>XSS (Cross-Site Scripting):</strong> Komentar tidak di-sanitasi, memungkinkan injeksi JavaScript</li>
                <li><strong>CSRF:</strong> Tidak ada CSRF token, memungkinkan request palsu</li>
            </ul>
        </div>
        
        <div class="comment-form">
            <h3>Tambah Komentar</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Komentar:</label>
                    <textarea name="comment" required></textarea>
                </div>
                <button type="submit" class="btn">Submit Comment</button>
            </form>
        </div>
        
        <div class="xss-example">
            <h4>🧪 Test XSS Payload:</h4>
            <p>Coba submit komentar dengan payload berikut:</p>
            <code>&lt;script&gt;alert('XSS Vulnerable!')&lt;/script&gt;</code><br>
            <code>&lt;img src=x onerror="alert('XSS')"&gt;</code><br>
            <code>&lt;svg onload="alert('XSS')"&gt;&lt;/svg&gt;</code>
        </div>
        
        <div class="comments-list">
            <h3>Semua Komentar:</h3>
            <?php while ($comment = mysqli_fetch_assoc($result)): ?>
                <div class="comment-item">
                    <div class="comment-header">
                        <span class="comment-author"><?php echo $comment['username']; ?></span>
                        <span class="comment-date"><?php echo $comment['created_at']; ?></span>
                    </div>
                    <div class="comment-content">
                        <!-- VULNERABLE: Direct output without sanitization -->
                        <?php echo $comment['comment']; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        
        <a href="index.php" class="back-link">← Kembali ke Dashboard</a>
    </div>
</body>
</html>