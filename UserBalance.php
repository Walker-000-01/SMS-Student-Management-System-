<?php
session_start();
$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// 1. Kuhanin ang ID mula sa session
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    header("Location: login.php");
    exit();
}

// 2. DYNAMIC NAME AT PICTURE (May Error Checking na ito)
// TANDAAN: Kung mag-error ulit, i-check kung tama ang 'first_name', 'last_name', at 'profile_pic' sa users table mo.
$user_query = "SELECT * FROM users WHERE id = '$user_id'";
$user_res = $conn->query($user_query);

if ($user_res && $user_res->num_rows > 0) {
    $user_data = $user_res->fetch_assoc();
    $full_name = $user_data['first_name'] . " " . $user_data['last_name'];
    // I-check kung may 'profile_pic' column. Kung wala, gamitin ang logo.jfif
    $profile_img = (isset($user_data['profile_pic']) && !empty($user_data['profile_pic'])) ? $user_data['profile_pic'] : 'logo.jfif';
} else {
    // Fallback kung walang nahanap na user o may error sa table
    $full_name = "User Not Found";
    $profile_img = "logo.jfif";
}

// 3. Ledger/Balance Queries
$total_query = "SELECT SUM(amount) as total_bill, SUM(paid_amount) as total_paid FROM student_ledger WHERE user_id = '$user_id'";
$total_res = $conn->query($total_query);
$total_data = ($total_res) ? $total_res->fetch_assoc() : ['total_bill' => 0, 'total_paid' => 0];

$current_balance = ($total_data['total_bill'] ?? 0) - ($total_data['total_paid'] ?? 0);

$ledger_res = $conn->query("SELECT * FROM student_ledger WHERE user_id = '$user_id' ORDER BY billing_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - View Balance</title>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  
  <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
  <link rel="stylesheet" href="balance.css">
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
      <h3>Nexus Academy</h3>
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
        <img src="<?= htmlspecialchars($profile_img) ?>">
        <span><?= htmlspecialchars($full_name) ?></span>
      </a>
    </div>

    <div class="content">
        <div class="balance-card">
            <div class="balance-info">
                <p>Current Semester</p>
                <p>Current Balance</p>
                <h2>₱ <?= number_format($current_balance, 2) ?></h2>
            </div>
            <div class="balance-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>

        <h3 class="section-title">SUMMARY OF PAYMENTS</h3>

        <?php if ($ledger_res->num_rows > 0): ?>
            <?php while($item = $ledger_res->fetch_assoc()): 
                $remaining = $item['amount'] - $item['paid_amount'];
                $status_class = ($remaining <= 0) ? "paid" : "partial";
                $status_text = ($remaining <= 0) ? "Fully Paid" : "Partially Paid";
            ?>
                <div class="summary-card">
                    <div class="card-header">
                        <div>
                            <span class="fee-type"><?= strtoupper($item['fee_type']) ?></span>
                            <span class="status-badge <?= $status_class ?>"><?= $status_text ?></span>
                        </div>
                        <div class="header-stats">
                            <?php if($item['units'] > 0): ?>
                                <div><span>Units:</span> <p><?= $item['units'] ?></p></div>
                            <?php endif; ?>
                            <div><span>Total:</span> <p class="text-green">₱ <?= number_format($item['amount'], 2) ?></p></div>
                            <div><span>Paid:</span> <p style="color: blue;">₱ <?= number_format($item['paid_amount'], 2) ?></p></div>
                            <div><span>Balance:</span> <p style="color: red;">₱ <?= number_format($remaining, 2) ?></p></div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="summary-card" style="text-align: center; padding: 50px; border: 2px dashed #ddd;">
                <p style="color: #999;">No billing records found as of the moment.</p>
            </div>
        <?php endif; ?>
    </div>
  </div>

</div>

<script src="script.js"></script>
</body>
</html>