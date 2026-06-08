<?php
session_start();
// HINDI PINALITAN ANG CONNECTION
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 

$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$session_user_id = $_SESSION['user_id'];

$user_query = $conn->query("SELECT * FROM users WHERE id = '$session_user_id'");
$u = $user_query->fetch_assoc();

// ETO YUNG DAGDAG: Check kung may record na sa user_status
$status_res = $conn->query("SELECT * FROM user_status WHERE user_id = '$session_user_id'");
$data = $status_res->fetch_assoc();
$has_record = ($status_res->num_rows > 0); 

$curr = isset($data['current_step']) ? $data['current_step'] : 1;
$is_ok = isset($data['is_passed']) ? $data['is_passed'] : 1;
$admin_remarks = isset($data['remarks']) ? $data['remarks'] : "";

$messages = [
    1 => [
        "true"  => "Step 1: Submitted. Reviewing your application. This may take a few minutes.",
        "false" => "Step 1 Issue: May mali sa iyong documents. <a href='UserEnrollment.php' style='color:red; font-weight:bold;'>Re-upload Here</a>"
    ],
    2 => [
        "true"  => "Step 2: Reviewing. We are currently verifying your profile details.",
        "false" => "Step 2 Issue: Hindi malinaw ang iyong ID. <a href='UserProfile.php' style='color:red; font-weight:bold;'>Update Profile</a>"
    ],
    3 => [
        "true"  => "Step 3: Processing. Your application is being processed by the system.",
        "false" => "Step 3 Issue: Payment error detected. <a href='UserPayments.php'  style='color:red; font-weight:bold;'>Message Support</a>"
    ],
    4 => [
        "true"  => "Step 4: Approved! Your application is now complete.",
        "false" => "Step 4: Rejected. <a href='UserPayments.php' style='color:red; font-weight:bold;'>File an Appeal</a>"
    ]
];

$status_key = ($is_ok == 1) ? "true" : "false";
$display_text = isset($messages[$curr][$status_key]) ? $messages[$curr][$status_key] : "Reviewing your application...";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Tracking - <?= htmlspecialchars($u['first_name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="status.css">
    <style>
        .arrow-steps .step.error { background-color: #e74c3c !important; color: white !important; }
        .arrow-steps .step.error::after { border-left-color: #e74c3c !important; }
        .arrow-steps .step.error span { color: white !important; }
        .logout-item a { color: #e74c3c !important; font-weight: bold; }
        .logout-item a:hover { background: rgba(231, 76, 60, 0.1) !important; }
        
        /* Glassmorphism Lock Overlay */
        .lock-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
            background: rgba(255, 255, 255, 0.1); 
            backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
            z-index: 100; display: flex; align-items: center; justify-content: center;
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
            <h3 class="text">Nexus Academy</h3>
        </div>
        <ul>
            <li><a href="UserDashboard.php"><span class="icon"><i class="fa-solid fa-house"></i></span><span class="text">Dashboard</span></a></li>
            <li><a href="UserEnrollment.php"><span class="icon"><i class="fa-solid fa-file-signature"></i></span><span class="text">Online Enrollment</span></a></li>
            <li><a href="UserProfile.php"><span class="icon"><i class="fa-solid fa-user"></i></span><span class="text">Profile</span></a></li>
            <li><a href="UserSchedule.php"><span class="icon"><i class="fa-solid fa-calendar-days"></i></span><span class="text">View Class Schedule</span></a></li>
            <li><a href="UserPayments.php"><span class="icon"><i class="fa-solid fa-credit-card"></i></span><span class="text">Payment Submissions</span></a></li>
            <li><a href="UserBalance.php"><span class="icon"><i class="fa-solid fa-chart-line"></i></span><span class="text">View Balance</span></a></li>
            <li><a href="UserStatus.php"><span class="icon"><i class="fa-solid fa-spinner"></i></span><span class="text">Status Tracking</span></a></li>
            <li class="logout-item">
                <a href="logout.php" onclick="return confirm('Are you sure you want to logout?')">
                    <span class="icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                    <span class="text">Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main">
        <div class="topbar">
            <button id="toggleBtn">☰</button>
            <a href="profile.php" class="profile">
                <?php $pic = !empty($u['profile_pic']) ? $u['profile_pic'] : 'https://via.placeholder.com/40'; ?>
                <img src="<?= $pic ?>">
                <span><?= htmlspecialchars($u['first_name'] . " " . $u['last_name']) ?></span>
            </a>
        </div>

        <div class="status-container" style="padding: 20px; position: relative;">
            
            <?php if (!$has_record): ?>
            <div class="lock-overlay">
                <div style="text-align: center; padding: 40px; background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 400px; border: 1px solid #eee;">
                    <i class="fa-solid fa-lock" style="font-size: 50px; color: #1e2a38; margin-bottom: 20px;"></i>
                    <h3 style="color: #1e2a38;">Tracking Locked</h3>
                    <p style="color: #666; margin: 15px 0;">No current submitted enrollment yet. Please submit your enrollment intent to track your status.</p>
                    <a href="UserEnrollment.php" style="display: inline-block; padding: 12px 25px; background: #1e2a38; color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">Go to Enrollment Form</a>
                </div>
            </div>
            <?php endif; ?>

            <h2 style="margin-bottom: 20px; color: #1e2a38;">📊 Registration Progress</h2>
            
            <div class="arrow-steps">
                <?php 
                $step_names = ["Submitted", "Reviewing", "Processing", "Approved"];
                foreach($step_names as $index => $name):
                    $num = $index + 1;
                    if ($num < $curr) { $class = "done"; } 
                    elseif ($num == $curr) { $class = ($is_ok == 0) ? "active error" : "active"; } 
                    else { $class = ""; }
                ?>
                    <div class="step <?= $class ?>">
                        <span>Step <?= $num ?>: <?= $name ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="status-info-box" style="margin-top: 30px; padding: 20px; border-radius: 10px; <?= ($is_ok == 0) ? 'border-left: 5px solid red; background: #fff5f5;' : 'border-left: 5px solid #2ecc71; background: #f9fdfa;' ?>">
                <p style="font-size: 1.1rem;"><?= $display_text ?></p>
                <?php if(!empty($admin_remarks)): ?>
                    <p style="margin-top: 10px; color: #555;"><small><strong>Note from Admin:</strong> <?= htmlspecialchars($admin_remarks) ?></small></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    const toggleBtn = document.getElementById('toggleBtn');
    const sidebar = document.getElementById('sidebar');
    toggleBtn.onclick = function() { sidebar.classList.toggle('active'); };
</script>
</body>
</html>