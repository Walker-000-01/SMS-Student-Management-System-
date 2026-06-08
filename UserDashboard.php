<?php
session_start();
$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");

// I-check kung naka-login; kung hindi, ibalik sa login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Kunin ang info ng logged-in student
$user_query = $conn->query("SELECT * FROM users WHERE id = '$user_id'");
$u = $user_query->fetch_assoc();

// Kunin ang announcements
$announcements = $conn->query("SELECT * FROM announcements ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= htmlspecialchars($u['first_name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
    <style>
        /* Announcement Styles */
        .announcement-wrapper { max-width: 800px; margin: 0 auto; padding: 20px; }
        .vertical-feed { display: flex; flex-direction: column; gap: 30px; }
        .announcement-card { 
            background: white; 
            border-radius: 15px; 
            overflow: hidden; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .announcement-card:hover { transform: translateY(-5px); }
        .announcement-card img { width: 100%; height: auto; display: block; }
        .announcement-content { padding: 20px; }
        .announcement-content h3 { margin: 0 0 10px 0; color: #2c3e50; font-size: 1.4rem; }
        .announcement-date { font-size: 0.8rem; color: #999; display: flex; align-items: center; gap: 5px; }
        
        /* Logout Button Custom Style */
        .logout-item a { color: #e74c3c !important; font-weight: bold; }
        .logout-item a:hover { background: rgba(231, 76, 60, 0.1) !important; }

        /* Modern Hero Greeting Styles */
        .welcome-hero {
            background: linear-gradient(135deg, #1e2a38 0%, #34495e 100%);
            padding: 40px;
            border-radius: 20px;
            color: white;
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            position: relative;
            overflow: hidden;
        }
        .welcome-hero::after {
            content: "";
            position: absolute;
            top: -30px;
            right: -30px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }
        .welcome-text h1 { font-size: 2.2rem; margin: 0; font-weight: 700; }
        .name-highlight { color: #3498db; text-shadow: 0 0 15px rgba(52, 152, 219, 0.4); }
        .welcome-text p { margin: 10px 0 20px; opacity: 0.9; font-size: 1.1rem; }
        .hero-badges { display: flex; gap: 15px; font-size: 0.85rem; }
        .badge-item { 
            background: rgba(255,255,255,0.1); 
            padding: 6px 15px; 
            border-radius: 50px; 
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .welcome-icon { font-size: 4.5rem; opacity: 0.15; transform: rotate(-10deg); }
        .section-header { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            margin-bottom: 25px; 
            color: #2c3e50; 
        }
        .section-header h2 { margin: 0; font-size: 1.5rem; }
        .section-header .line { height: 3px; flex-grow: 1; background: #eee; border-radius: 3px; }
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
                <?php 
                    $profile_pic = !empty($u['profile_pic']) ? $u['profile_pic'] : 'https://via.placeholder.com/40'; 
                ?>
                <img src="<?= $profile_pic ?>" alt="Profile">
                <span><?= htmlspecialchars($u['first_name'] . " " . $u['last_name']) ?></span>
            </a>
        </div>

        <div class="content">
            <div class="announcement-wrapper">
                
                <div class="welcome-hero">
                    <div class="welcome-text">
                        <?php 
                            $hour = date('H');
                            if ($hour < 12) $greet = "Good Morning";
                            elseif ($hour < 17) $greet = "Good Afternoon";
                            else $greet = "Good Evening";
                        ?>
                        <h1><?= $greet ?>, <span class="name-highlight"><?= htmlspecialchars($u['first_name']) ?>!</span> 👋</h1>
                        <p>Welcome to your <strong>Nexus Academy</strong> portal. Stay updated with the latest campus news.</p>
                        <div class="hero-badges">
                            <span class="badge-item"><i class="fa-solid fa-circle-check"></i> Portal Active</span>
                            <span class="badge-item"><i class="fa-solid fa-shield-halved"></i> Secured Session</span>
                        </div>
                    </div>
                    <div class="welcome-icon">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                </div>

                <div class="section-header">
                    <h2>📢 Announcements</h2>
                    <div class="line"></div>
                </div>
                
                <div class="vertical-feed">
                    <?php if ($announcements && $announcements->num_rows > 0): ?>
                        <?php while($row = $announcements->fetch_assoc()): ?>
                            <div class="announcement-card">
                                <img src="uploads/<?= $row['image_path'] ?>" alt="Announcement">
                                <div class="announcement-content">
                                    <h3><?= htmlspecialchars($row['title']) ?></h3>
                                    <div class="announcement-date">
                                        <i class="fa-regular fa-calendar"></i> 
                                        Posted on <?= htmlspecialchars($row['date_posted'] ?? 'Recent') ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 50px; background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                            <i class="fa-solid fa-box-open" style="font-size: 3rem; color: #ccc;"></i>
                            <p style="color: #888; margin-top: 15px;">No announcements posted pa sa ngayon.</p>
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