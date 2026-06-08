<?php
session_start();
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 

$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");
if($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// I-check kung naka-login ang user
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Kunin ang info ng logged-in user para sa Topbar
$user_query = $conn->query("SELECT * FROM users WHERE id = '$user_id'");
$u = $user_query->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Schedule - <?= htmlspecialchars($u['first_name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="schedule.css?v=<?php echo time(); ?>">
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

        <div class="schedule-container" style="padding: 20px;">
            <h2 style="margin-bottom: 20px; color: #1e2a38;">📅 MY CLASS SCHEDULE</h2>
            <div class="table-wrapper" style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa; text-align: left;">
                            <th style="padding: 12px; border-bottom: 2px solid #eee;">CODE</th>
                            <th style="padding: 12px; border-bottom: 2px solid #eee;">SUBJECT TITLE</th>
                            <th style="padding: 12px; border-bottom: 2px solid #eee;">CREDITS</th>
                            <th style="padding: 12px; border-bottom: 2px solid #eee;">SECTION</th>
                            <th style="padding: 12px; border-bottom: 2px solid #eee;">DAY</th>
                            <th style="padding: 12px; border-bottom: 2px solid #eee;">TIME</th>
                            <th style="padding: 12px; border-bottom: 2px solid #eee;">ROOM</th>
                            <th style="padding: 12px; border-bottom: 2px solid #eee;">TEACHER</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Dynamic SQL query base sa logged-in user
                        $sql = "SELECT * FROM schedule WHERE user_id = '$user_id'";
                        $result = $conn->query($sql);

                        if($result->num_rows > 0){
                            while($row = $result->fetch_assoc()){
                                echo "<tr>
                                    <td style='padding: 12px; border-bottom: 1px solid #eee;'>".$row['code']."</td>
                                    <td style='padding: 12px; border-bottom: 1px solid #eee;'>".$row['subject_title']."</td>
                                    <td style='padding: 12px; border-bottom: 1px solid #eee;'>".$row['credits']."</td>
                                    <td style='padding: 12px; border-bottom: 1px solid #eee;'>".$row['section']."</td>
                                    <td style='padding: 12px; border-bottom: 1px solid #eee;'>".$row['day']."</td>
                                    <td style='padding: 12px; border-bottom: 1px solid #eee;'>".$row['time_slot']."</td>
                                    <td style='padding: 12px; border-bottom: 1px solid #eee;'>".$row['room']."</td>
                                    <td style='padding: 12px; border-bottom: 1px solid #eee;'>".$row['teacher']."</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8' style='padding: 20px; text-align: center; color: #888;'>No schedule found for your account.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle functionality para sa sidebar
    const toggleBtn = document.getElementById('toggleBtn');
    const sidebar = document.getElementById('sidebar');

    toggleBtn.onclick = function() {
        sidebar.classList.toggle('active');
    };
</script>
</body>
</html>