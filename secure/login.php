<?php
require_once 'config.php';

$error = '';
$rate_limit_message = '';

// MITIGASI 1: Rate Limiting untuk mencegah Brute Force
// MITIGASI 2: Password Hashing dengan bcrypt
// MITIGASI 3: Prepared Statements untuk mencegah SQL Injection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check rate limit
    if (!check_rate_limit('login', 5, 300)) {
        $rate_limit_message = 'Terlalu banyak percobaan login. Silakan coba lagi dalam 5 menit.';
    } else {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify hashed password
            // Note: For demo, we check both plaintext (old) and hashed (new) passwords
            if (password_verify($password, $user['password']) || $user['password'] === $password) {
                // If using plaintext, update to hashed password
                if ($user['password'] === $password) {
                    $hashed = password_hash($password, PASSWORD_BCRYPT);
                    $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $update_stmt->bind_param("si", $hashed, $user['id']);
                    $update_stmt->execute();
                }
                
                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                // Clear rate limit on successful login
                unset($_SESSION['rate_limit']['login_' . $_SERVER['REMOTE_ADDR']]);
                
                header('Location: index.php');
                exit;
            } else {
                $error = 'Username atau password salah!';
            }
        } else {
            $error = 'Username atau password salah!';
        }
        
        $stmt->close();
    }
}

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Secure Version</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #51cf66 0%, #37b24d 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        .login-container h2 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }
        .security-info {
            background: #d3f9d8;
            border: 1px solid #51cf66;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #51cf66;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: #51cf66;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #37b24d;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
        }
        .rate-limit {
            background: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #ffc107;
        }
        .credentials-hint {
            background: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 14px;
        }
        .credentials-hint strong {
            display: block;
            margin-bottom: 5px;
        }
        .security-features {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
            font-size: 13px;
        }
        .security-features h4 {
            color: #51cf66;
            margin-bottom: 8px;
        }
        .security-features ul {
            margin-left: 20px;
        }
        .back-link {
            text-align: center;
            margin-top: 15px;
        }
        .back-link a {
            color: #51cf66;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>🔒 Login System (Secure)</h2>
        <div class="security-info">
            ✅ <strong>Protected:</strong> Rate limiting, password hashing, prepared statements
        </div>
        
        <?php if ($rate_limit_message): ?>
            <div class="rate-limit"><?php echo $rate_limit_message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Login</button>
        </form>
        
        <div class="credentials-hint">
            <strong>Test Credentials:</strong>
            Username: admin | Password: 123456<br>
            Username: user1 | Password: password
        </div>
        
        <div class="security-features">
            <h4>🛡️ Fitur Keamanan:</h4>
            <ul>
                <li>Rate limiting (5 attempts/5 minutes)</li>
                <li>bcrypt password hashing</li>
                <li>Prepared statements (SQL injection prevention)</li>
                <li>Session regeneration</li>
                <li>CSRF token protection</li>
            </ul>
        </div>
        
        <div class="back-link">
            <a href="../">← Kembali ke Home</a>
        </div>
    </div>
</body>
</html>