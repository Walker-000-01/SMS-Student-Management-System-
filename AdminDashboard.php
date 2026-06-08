<?php
// Inalis ang session_start()

// --- 1. CONFIGURATION ---
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 

// --- 2. SESSION GUARD REMOVED ---
// Inalis na ang check para sa login.php redirect.
// Nag-set tayo ng default value para sa $user_id para hindi mag-error ang mga susunod na query.
$user_id = 1; 

// --- 3. DATABASE CONNECTION (PDO) ---
try {
    $conn = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
    // Kunin ang announcements
    $ann_stmt = $conn->query("SELECT * FROM announcements ORDER BY id DESC");
    $announcements = $ann_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= htmlspecialchars($u['first_name'] ?? 'User') ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
     <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
      <link rel="stylesheet" href="dashboard.css?v=<?php echo time(); ?>">
   <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="wrapper">
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
            <h3 class="text">Nexus Academy</h3>
        </div>
        <ul>
            
               <li><a href="AdminDashboard.php"><span class="icon"><i class="fa-solid fa-house"></i></span><span class="text">Dashboard</span></a></li>
            <li><a href="StudentRegistration.php"><span class="icon"><i class="fa-solid fa-file-signature"></i></span><span class="text">Student Registration</span></a></li>
            <li><a href="SubjectManagement.php"><span class="icon"><i class="fa-solid fa-book"></i></span><span class="text">Subject Management</span></a></li>
            <li><a href="enrollment_processing.php"><span class="icon"><i class="fa-solid fa-calendar-days"></i></span><span class="text">Enrollment Processing</span></a></li>
            <li><a href="payments.php"><span class="icon"><i class="fa-solid fa-credit-card"></i></span><span class="text">Payment and Billings</span></a></li>
            <li><a href="Reports.php" class="active"><span class="icon"><i class="fa-solid fa-chart-line"></i></span><span class="text">Reports</span></a></li>
              <li><a href="announcement.php"><span class="icon"><i class="fa-solid fa-bullhorn"></i></span><span class="text">Announcement</span></a></li>
            <li class="logout-item">
                <a href="logout.php" onclick="return confirm('Logout?')">
                    <span class="icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                    <span class="text">Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main">
        <div class="topbar">
            <button id="toggleBtn"><i class="fa-solid fa-bars"></i></button>
            <a href="UserProfile.php" class="profile">
                <?php $profile_pic = !empty($u['profile_pic']) ? $u['profile_pic'] : 'https://via.placeholder.com/40'; ?>
               
                <span>Admin</span>
            </a>
        </div>

        <div class="content">
            <div class="announcement-wrapper">
                

                <h2 style="margin-bottom: 25px; color: #333; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-bullhorn" style="color: var(--accent-gold);"></i> School Announcements
                </h2>
                
                <div class="vertical-feed">
                    <?php if (count($announcements) > 0): ?>
                        <?php foreach($announcements as $row): ?>
                            <div class="announcement-card">
                                <?php if(!empty($row['image_path'])): ?>
                                    <img src="uploads/<?= htmlspecialchars($row['image_path']) ?>" alt="Announcement Image">
                                <?php endif; ?>
                                <div class="announcement-content">
                                    <h3><?= htmlspecialchars($row['title']) ?></h3>
                                    <div style="font-size: 0.85rem; color: #999; margin-bottom: 15px;">
                                        <i class="fa-regular fa-calendar-check"></i> 
                                        Posted on <?= date('F j, Y', strtotime($row['date_posted'] ?? 'now')) ?>
                                    </div>
                                    <p style="color: #555; line-height: 1.6;"><?= nl2br(htmlspecialchars($row['description'] ?? '')) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 60px; background: white; border-radius: 20px; border: 1px dashed #ccc;">
                            <i class="fa-solid fa-inbox" style="font-size: 3rem; color: #ddd; margin-bottom: 15px;"></i>
                            <p style="color: #999;">Wala pang anunsyo sa kasalukuyan.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const toggleBtn = document.getElementById('toggleBtn');
    const sidebar = document.getElementById('sidebar');

    toggleBtn.onclick = function() {
        sidebar.classList.toggle('active');
    };
</script>

</body>
</html>