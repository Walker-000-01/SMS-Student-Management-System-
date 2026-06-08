<?php
session_start();
$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");

// I-check kung naka-login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Kunin ang details ng logged-in user para sa Topbar
$user_query = $conn->query("SELECT * FROM users WHERE id = '$user_id'");
$u = $user_query->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Submissions - <?= htmlspecialchars($u['first_name']) ?></title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="payments.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
    
     <style>
   .logout-item a { color: #e74c3c !important; font-weight: bold; }
        .logout-item a:hover { background: rgba(231, 76, 60, 0.1) !important; }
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
      <li>
  <a href="UserEnrollment.php">
    <span class="icon"><i class="fa-solid fa-file-signature"></i></span>
    <span class="text">Online Enrollment</span>
  </a>
</li>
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

        <div class="upload-container">
            <h3>UPLOAD FILES</h3>
            <p class="upload-subtitle">Upload your payment screenshots or official receipts here.</p>

            <form action="upload_logic.php" method="POST" enctype="multipart/form-data">
                <div class="drop-zone">
                    <div class="drop-icon">☁️</div>
                    <p>Drag & Drop your files here</p>
                    <span>OR</span>
                    <input type="file" name="payment_screenshot" id="real-file" hidden="hidden" required />
                    <button type="button" class="btn-browse" id="custom-button">Browse Files</button>
                    <p id="file-text" style="margin-top:10px; font-size: 0.8rem; color: #666;">No file chosen</p>
                    <button type="submit" name="submit_upload" class="btn-submit" style="margin-top:20px; background:#2ecc71; color:white; border:none; padding:12px 25px; border-radius:5px; cursor:pointer; font-weight:bold;">
                        <i class="fa-solid fa-upload"></i> Upload Official Receipt
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Toggle Sidebar Script
    const toggleBtn = document.getElementById('toggleBtn');
    const sidebar = document.getElementById('sidebar');

    toggleBtn.onclick = function() {
        sidebar.classList.toggle('active');
    };

    // File Upload Script
    const realFileBtn = document.getElementById("real-file");
    const customBtn = document.getElementById("custom-button");
    const customTxt = document.getElementById("file-text");

    customBtn.addEventListener("click", function() {
        realFileBtn.click();
    });

    realFileBtn.addEventListener("change", function() {
        if (realFileBtn.value) {
            customTxt.innerHTML = realFileBtn.value.match(/[\/\\]([\w\d\s\.\-\(\)]+)$/)[1];
        } else {
            customTxt.innerHTML = "No file chosen";
        }
    });
</script>
</body>
</html>