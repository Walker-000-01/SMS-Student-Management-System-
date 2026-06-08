<?php
// 1. DATABASE CONNECTION
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 

$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Default Admin ID para sa Topbar profile
$user_id_session = 1; 
$user_query = $conn->query("SELECT * FROM admins WHERE id = '$user_id_session'");
$u = $user_query->fetch_assoc();

// --- ANNOUNCEMENT LOGIC ---

// POST ANNOUNCEMENT 
if (isset($_POST['post_announcement'])) {
    $title = $_POST['ann_title'];
    $file = $_FILES['ann_img'];
    
    $file_name = time() . "_" . basename($file['name']);
    $target_path = "uploads/" . $file_name;

    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        $conn->query("INSERT INTO announcements (title, image_path) VALUES ('$title', '$file_name')");
        echo "<script>alert('Announcement Posted!'); window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
    } else {
        echo "<script>alert('Error uploading image.');</script>";
    }
}

// DELETE ANNOUNCEMENT 
if (isset($_GET['delete_ann'])) {
    $id = $_GET['delete_ann'];
    $res = $conn->query("SELECT image_path FROM announcements WHERE id = $id");
    $row = $res->fetch_assoc();
    if ($row) {
        if (file_exists("uploads/" . $row['image_path'])) {
            unlink("uploads/" . $row['image_path']); 
        }
    }
    $conn->query("DELETE FROM announcements WHERE id = $id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements | Nexus Academy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
    <style>
        .card { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px; }
        h3 { margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; display: flex; align-items: center; gap: 10px; color: #1e2a38; }
        input[type="text"], input[type="file"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn { border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; color: #fff; transition: 0.2s; font-weight: 600; }
        .btn-blue { background: #3498db; }
        .announcement-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; margin-top: 10px; }
        .ann-item { position: relative; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background: #fff; }
        .ann-item img { width: 100%; height: 120px; object-fit: cover; }
        .ann-details { padding: 8px; font-size: 0.85rem; }
        .delete-link { color: #e74c3c; text-decoration: none; font-weight: bold; font-size: 0.75rem; }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar" id="sidebar">
        <div class="logo"><img src="logo.jpg" alt="Logo"><h3 class="text">Nexus Academy</h3></div>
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
            <button id="toggleBtn">☰</button>
            <div class="profile">
                <?php $pic = !empty($u['profile_pic']) ? "../".$u['profile_pic'] : 'https://via.placeholder.com/40'; ?>
              
                <span><?= htmlspecialchars(($u['first_name'] ?? 'Admin') . " " . ($u['last_name'] ?? '')) ?></span>
            </div>
        </div>

        <div class="content" style="padding: 20px;">
            
            <div class="card">
                <h3><i class="fa-solid fa-bullhorn" style="color: #f39c12;"></i> Post New Announcement</h3>
                <form method="POST" enctype="multipart/form-data" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end; background: #f9f9f9; padding: 15px; border-radius: 8px;">
                    <div style="flex: 1; min-width: 250px;">
                        <label style="display: block; font-size: 0.8rem; margin-bottom: 5px;">Announcement Title / Caption</label>
                        <input type="text" name="ann_title" placeholder="e.g. 24th Founding Anniversary" required style="width: 100%;">
                    </div>
                    <div style="flex: 1; min-width: 200px;">
                        <label style="display: block; font-size: 0.8rem; margin-bottom: 5px;">Upload Banner/Photo</label>
                        <input type="file" name="ann_img" accept="image/*" required style="width: 100%;">
                    </div>
                    <button type="submit" name="post_announcement" class="btn btn-blue" style="height: 40px;">
                        <i class="fa-solid fa-paper-plane"></i> Post Announcement
                    </button>
                </form>

                <h4 style="margin-top: 30px; font-size: 0.9rem; color: #666;">Current Announcements</h4>
                <div class="announcement-grid">
                    <?php 
                    $ann_list = $conn->query("SELECT * FROM announcements ORDER BY id DESC");
                    if($ann_list->num_rows > 0):
                        while($a = $ann_list->fetch_assoc()): ?>
                            <div class="ann-item">
                                <img src="uploads/<?= $a['image_path'] ?>">
                                <div class="ann-details">
                                    <p style="margin: 0 0 5px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-weight: bold;">
                                        <?= htmlspecialchars($a['title']) ?>
                                    </p>
                                    <a href="?delete_ann=<?= $a['id'] ?>" class="delete-link" onclick="return confirm('Delete this post?')">
                                        <i class="fa-solid fa-trash"></i> Delete Post
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; 
                    else: 
                        echo "<p style='color:#999; font-style:italic;'>No announcements posted yet.</p>";
                    endif; ?>
                </div>
            </div>

        </div> 
    </div> 
</div> 

<script>
    // Sidebar Toggle Logic
    document.getElementById('toggleBtn').onclick = function() {
        document.getElementById('sidebar').classList.toggle('active');
    };
</script>

</body>
</html>