<?php
session_start();

// --- 1. CONFIGURATION ---
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 

$login_file = "login.php"; // Siguraduhin na ito ang filename ng login page mo

try {
    $conn = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) { die("Error: " . $e->getMessage()); }

$message = "";

// --- 2. REGISTRATION LOGIC ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname   = $_POST['first_name'];
    $mname   = $_POST['middle_name'];
    $lname   = $_POST['last_name'];
    $suffix  = $_POST['suffix'];
    $uname   = $_POST['username'];
    $role    = "student"; 
    $email   = $_POST['email'];
    $pass    = $_POST['password']; 
    $contact = $_POST['contact'];
    $status  = $_POST['civil_status'];
    $bday    = $_POST['birthday'];

    try {
        $sql = "INSERT INTO users (first_name, middle_name, last_name, suffix, username, role, email, password, contact_number, civil_status, birthday) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$fname, $mname, $lname, $suffix, $uname, $role, $email, $pass, $contact, $status, $bday]);
        
        $message = "<div class='success-msg'>Registered Successfully! <a href='$login_file'>Login here</a></div>";
    } catch(PDOException $e) {
        $message = "<div class='error-msg'>Error: " . $e->getMessage() . "</div>";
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
            margin: 0; font-family: 'Poppins', sans-serif; min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('s1c.png');
            background-size: cover; background-attachment: fixed; padding: 40px 20px;
        }
        .glass-box {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 20px;
            padding: 35px; width: 100%; max-width: 650px; color: white;
            box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        }
        h2 { margin: 0; font-weight: 600; letter-spacing: 1px; }
        .row { display: flex; gap: 15px; margin-bottom: 15px; }
        .col { flex: 1; }
        
        label { font-size: 0.75rem; display: block; margin-bottom: 5px; color: #ddd; }
        
        input, select {
            width: 100%; padding: 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255, 255, 255, 0.15); color: white; outline: none; box-sizing: border-box;
            transition: 0.3s;
        }
        input:focus, select:focus { background: rgba(255, 255, 255, 0.25); border-color: #fff; }
        option { background: #333; color: white; }

        .section-title { 
            border-bottom: 1px solid rgba(255,255,255,0.2); 
            margin: 25px 0 15px 0; padding-bottom: 5px; 
            font-size: 0.85rem; font-weight: 600; color: #fff; text-transform: uppercase; letter-spacing: 1px;
        }

        .btn {
            width: 100%; padding: 14px; margin-top: 10px; border-radius: 10px; border: none;
            background: #fff; color: #000; font-weight: bold; cursor: pointer;
            transition: 0.3s; box-shadow: 0 4px 15px rgba(255,255,255,0.2);
        }
        .btn:hover { background: #000; color: #fff; transform: translateY(-2px); }

        .login-footer {
            margin-top: 25px; text-align: center; font-size: 0.9rem;
        }
        .login-footer a {
            color: #fff; font-weight: 600; text-decoration: none;
            border-bottom: 1px solid #fff; padding-bottom: 2px;
        }
        .login-footer a:hover { color: #ddd; border-color: #ddd; }

        .success-msg { background: rgba(76, 209, 55, 0.2); padding: 12px; border-radius: 8px; color: #4cd137; border: 1px solid #4cd137; margin-bottom: 20px; font-size: 0.85rem; }
        .error-msg { background: rgba(255, 107, 107, 0.2); padding: 12px; border-radius: 8px; color: #ff6b6b; border: 1px solid #ff6b6b; margin-bottom: 20px; font-size: 0.85rem; }
    </style>
</head>
<body>
    <div class="glass-box">
        <h2>Create Profile</h2>
        <p style="font-size: 0.8rem; opacity: 0.7; margin-bottom: 25px;">Enter your details to join Nexus Academy.</p>
        
        <?php echo $message; ?>

        <form method="POST">
            <div class="row">
                <div class="col"><label>First Name</label><input type="text" name="first_name" required placeholder="Juan"></div>
                <div class="col"><label>Middle Name</label><input type="text" name="middle_name" placeholder="Santos"></div>
            </div>
            <div class="row">
                <div class="col"><label>Last Name</label><input type="text" name="last_name" required placeholder="Dela Cruz"></div>
                <div class="col"><label>Suffix</label><input type="text" name="suffix" placeholder="Jr. / III"></div>
            </div>
            <div class="row">
                <div class="col"><label>Username</label><input type="text" name="username" required placeholder="juandelacruz123"></div>
                <div class="col">
                    <label>Role</label>
                    <input type="text" value="Student" disabled style="background: rgba(255,255,255,0.05); cursor: not-allowed; opacity: 0.6;">
                </div>
            </div>

            <div class="section-title">Account & Contact Details</div>
            <div class="row">
                <div class="col"><label>Email Address</label><input type="email" name="email" required placeholder="juan@email.com"></div>
                <div class="col"><label>Password</label><input type="password" name="password" required placeholder="********"></div>
            </div>
            <div class="row">
                <div class="col"><label>Contact Number</label><input type="text" name="contact" placeholder="09123456789"></div>
                <div class="col">
                    <label>Civil Status</label>
                    <select name="civil_status">
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Widowed">Widowed</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col"><label>Birthday</label><input type="date" name="birthday"></div>
            </div>

            <button type="submit" class="btn">Register Profile</button>
        </form>

        <div class="login-footer">
            Already have an account? <a href="<?php echo $login_file; ?>">Log In</a>
        </div>
    </div>
</body>
</html>