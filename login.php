<?php
session_start();

// --- 1. CONFIGURATION ---
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 

$dashboard_file = "UserDashboard.php"; 
$register_file = "register.php"; // Siguraduhin na may register.php ka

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
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $query = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $conn->prepare($query);
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // I-verify ang password (support hashed or plain text for now based sa code mo)
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                
                // I-set ang session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role']; // Mahalaga: I-save ang role sa session
                $_SESSION['is_logged_in'] = true;

                // --- DITO ANG REDIRECT LOGIC ---
                if ($user['role'] === 'admin') {
                    header("Location: AdminDashboard.php"); // Palitan mo ng tamang filename ng admin dashboard mo
                } else {
                    header("Location: UserDashboard.php");
                }
                exit();
                
            } else {
                $error = "Mali ang password!";
            }
        } else {
            $error = "Hindi rehistrado ang email na ito.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Nexus Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
    <style>
        body {
            margin: 0; font-family: 'Poppins', sans-serif; height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('s1c.png');
            background-size: cover; background-position: center;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 20px;
            padding: 40px; width: 400px; color: white; box-shadow: 0 15px 35px rgba(0,0,0,0.6);
        }
        h2 { margin-bottom: 30px; font-weight: 600; text-align: center; letter-spacing: 1px; }
        
        .input-group { margin-bottom: 20px; position: relative; }
        .input-group label { display: block; font-size: 0.85rem; margin-bottom: 8px; color: #ddd; }
        .input-group input {
            width: 100%; padding: 12px 15px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.3);
            background: rgba(255, 255, 255, 0.15); color: white; outline: none; box-sizing: border-box;
            transition: 0.3s;
        }
        .input-group input:focus { background: rgba(255, 255, 255, 0.25); border-color: #fff; }
        .input-group input::placeholder { color: #eee; font-size: 0.8rem; }

        .form-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; }
        
        .btn-login {
            background: #fff; color: #000; border: none; padding: 12px 30px;
            border-radius: 10px; font-weight: 600; cursor: pointer; transition: 0.3s;
            box-shadow: 0 4px 15px rgba(255,255,255,0.2);
        }
        .btn-login:hover { background: #000; color: #fff; transform: translateY(-2px); }

        .register-box { margin-top: 25px; text-align: center; font-size: 0.9rem; }
        .register-box a { color: #fff; font-weight: 600; text-decoration: none; border-bottom: 1px solid #fff; padding-bottom: 2px; }
        .register-box a:hover { color: #ddd; border-color: #ddd; }

        .error-msg { 
            background: rgba(255, 107, 107, 0.2); padding: 10px; border-radius: 8px;
            color: #ff6b6b; font-size: 0.8rem; margin-bottom: 20px; text-align: center;
            border: 1px solid #ff6b6b;
        }
        
        .divider { margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.2); text-align: center; position: relative; }
        .divider span { position: absolute; top: -10px; left: 50%; transform: translateX(-50%); background: rgba(50,50,50,0.8); padding: 0 15px; font-size: 0.7rem; border-radius: 10px; }
        
        .socials { display: flex; justify-content: center; gap: 25px; margin-top: 25px; }
        .socials i { font-size: 1.4rem; cursor: pointer; transition: 0.3s; opacity: 0.8; }
        .socials i:hover { opacity: 1; transform: scale(1.2); }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>Nexus Academy Login </h2>
        
        <?php if($error): ?>
            <div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="example@gmail.com">
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>
            
            <div class="form-footer">
                <span style="font-size: 0.75rem; cursor: pointer; opacity: 0.7;">Forgot Password?</span>
                <button type="submit" class="btn-login">Log In</button>
            </div>
        </form>

        <div class="register-box">
            Don't have an account? <a href="<?php echo $register_file; ?>">Sign Up</a>
        </div>

        <div class="divider"><span>CONNECT WITH</span></div>
        
        <div class="socials">
            <i class="fab fa-google"></i>
            <i class="fab fa-facebook"></i>
            <i class="fab fa-github"></i>
        </div>
    </div>

</body>
</html>