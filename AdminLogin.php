<?php
session_start();

// --- 1. CONFIGURATION ---
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 

$admin_dashboard = "AdminDashboard.php"; 

$error = "";

// --- 2. DATABASE CONNECTION ---
try {
    $conn = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// --- 3. LOGIN LOGIC ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $query = "SELECT * FROM admins WHERE username = :username LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin) {
            // Check password (Hashed or Plain Text)
            if (password_verify($password, $admin['password']) || $password === $admin['password']) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['username'];
                $_SESSION['is_admin_logged_in'] = true;
                
                header("Location: " . $admin_dashboard);
                exit();
            } else {
                $error = "Access Denied: Invalid Password.";
            }
        } else {
            $error = "Admin credentials not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Control Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --accent-gold: #D4AF37;
            --royal-blue: #4169E1;
            --glass-bg: rgba(255, 255, 255, 0.05);
        }

        body {
            margin: 0; font-family: 'Inter', sans-serif; height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: #0a0a0a; overflow: hidden;
        }

        /* Ambient Glow */
        .bg-glow {
            position: absolute; width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(65, 105, 225, 0.2) 0%, transparent 70%);
            top: -150px; right: -150px; z-index: -1;
        }

        .login-card {
            background: var(--glass-bg);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 50px 40px;
            width: 380px; color: white;
            box-shadow: 0 25px 50px rgba(0,0,0,0.6);
            text-align: center;
        }

        .brand-icon { font-size: 3.5rem; color: var(--accent-gold); margin-bottom: 15px; }
        h2 { margin: 0 0 10px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; }
        p { color: #888; font-size: 0.85rem; margin-bottom: 30px; }

        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label {
            display: block; font-size: 0.7rem; color: var(--accent-gold);
            text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; font-weight: 600;
        }

        .input-wrapper { position: relative; }
        .input-wrapper i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666; }
        .input-group input {
            width: 100%; padding: 14px 15px 14px 45px; border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.4);
            color: white; outline: none; box-sizing: border-box; transition: 0.3s;
        }

        .input-group input:focus { border-color: var(--royal-blue); box-shadow: 0 0 15px rgba(65, 105, 225, 0.3); }

        .btn-admin {
            width: 100%; background: linear-gradient(135deg, #D4AF37, #B8860B);
            color: #000; border: none; padding: 15px; border-radius: 12px;
            font-weight: 700; cursor: pointer; text-transform: uppercase;
            letter-spacing: 1px; transition: 0.4s; margin-top: 10px;
        }

        .btn-admin:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(212, 175, 55, 0.3); filter: brightness(1.1); }
        .error-msg { background: rgba(255, 107, 107, 0.1); color: #ff6b6b; padding: 12px; border-radius: 10px; font-size: 0.8rem; margin-bottom: 20px; border-left: 4px solid #ff6b6b; }
    </style>
</head>
<body>
    <div class="bg-glow"></div>
    <div class="login-card">
        <div class="brand-icon"><i class="fas fa-user-lock"></i></div>
        <h2>Admin Login</h2>
        <p>Restricted access for system administrators only.</p>
        
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Admin Username</label>
                <div class="input-wrapper">
                    <i class="fas fa-shield-alt"></i>
                    <input type="text" name="username" required placeholder="Enter Username">
                </div>
            </div>
            <div class="input-group">
                <label>System Password</label>
                <div class="input-wrapper">
                    <i class="fas fa-key"></i>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
            </div>
            <button type="submit" class="btn-admin">Authenticate Now</button>
        </form>
    </div>
</body>
</html>