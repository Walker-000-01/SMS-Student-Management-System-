<?php
// 1. DIRECT DATABASE CONNECTION
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

// 2. ADMIN SESSION INFO (Para sa Topbar Profile)
$user_id = 1; 
$user_query = $conn->query("SELECT * FROM admins WHERE id = '$user_id'");
$u = $user_query ? $user_query->fetch_assoc() : null;

// --- 3. ENROLLMENT STATISTICS (Complete Courses) ---
$it_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE course = 'BSIT' AND role = 'student'"))['total'] ?? 0;
$cs_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE course = 'BSCS' AND role = 'student'"))['total'] ?? 0;
$ce_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE course = 'BSCE' AND role = 'student'"))['total'] ?? 0;
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'student'"))['total'] ?? 0;

// --- 4. MASTERLIST FILTER LOGIC ---
$filter = isset($_GET['filter_course']) ? mysqli_real_escape_string($conn, $_GET['filter_course']) : 'ALL';
$where_clause = ($filter !== 'ALL') ? "AND u.course = '$filter'" : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Records | Nexus Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
    <style>
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #edf2f9; text-align: center; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .stat-card h2 { font-size: 2rem; margin: 10px 0; color: #2c7be5; }
        .stat-card p { font-size: 0.75rem; color: #64748b; font-weight: 700; text-transform: uppercase; }
        
        .report-block { background: #fff; padding: 25px; border-radius: 15px; border: 1px solid #e2e8f0; margin-bottom: 25px; }
        .block-title { font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; border-bottom: 2px solid #f1f5f9; padding-bottom: 12px; }
        
        .filter-group { display: flex; gap: 8px; margin-bottom: 20px; }
        .filter-btn { padding: 8px 18px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 12px; color: white; transition: 0.3s; }
        
        .edu-table { width: 100%; border-collapse: collapse; }
        .edu-table th { background: #f8fafc; text-align: left; padding: 12px; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 2px solid #edf2f9; }
        .edu-table td { padding: 14px 12px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; color: #334155; }
        
        .badge { padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; color: white; font-weight: 700; }
        .form-input { padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; outline: none; transition: 0.3s; }
        .edu-btn { background: #2c7be5; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.3s; }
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
                <?php $pic = (!empty($u['profile_pic'])) ? "../".$u['profile_pic'] : 'https://via.placeholder.com/40'; ?>
                
                <span><?= htmlspecialchars(($u['first_name'] ?? 'Admin') . " " . ($u['last_name'] ?? '')) ?></span>
            </div>
        </div>

        <div class="content" style="padding: 30px;">
            <div style="margin-bottom: 25px;">
                <h1 style="margin:0;"><i class="fa-solid fa-file-invoice"></i> Reports & Records</h1>
                <p style="color:#64748b;">Unified statistics from users and students database.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card"><p>Total Enrolled</p><h2><?= $total_students ?></h2></div>
                <div class="stat-card"><p>BSIT</p><h2 style="color: #2c7be5;"><?= $it_count ?></h2></div>
                <div class="stat-card"><p>BSCS</p><h2 style="color: #10b981;"><?= $cs_count ?></h2></div>
                <div class="stat-card"><p>BSCE</p><h2 style="color: #f59e0b;"><?= $ce_count ?></h2></div>
            </div>

            <div class="report-block">
                <div class="block-title"><i class="fa-solid fa-users-viewfinder"></i> Enrollment Masterlist</div>
                
                <div class="filter-group">
                    <a href="?filter_course=ALL" class="filter-btn" style="background: <?= $filter == 'ALL' ? '#2c7be5' : '#94a3b8' ?>;">ALL</a>
                    <a href="?filter_course=BSIT" class="filter-btn" style="background: <?= $filter == 'BSIT' ? '#2c7be5' : '#94a3b8' ?>;">BSIT</a>
                    <a href="?filter_course=BSCS" class="filter-btn" style="background: <?= $filter == 'BSCS' ? '#2c7be5' : '#94a3b8' ?>;">BSCS</a>
                    <a href="?filter_course=BSCE" class="filter-btn" style="background: <?= $filter == 'BSCE' ? '#2c7be5' : '#94a3b8' ?>;">BSCE</a>
                </div>

                <table class="edu-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Full Name</th>
                            <th>Course</th>
                            <th>Year Level</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Gumamit ng LEFT JOIN para makuha ang data kahit hindi pa complete ang profile sa students table
                        $query = "SELECT u.id, u.first_name, u.last_name, u.course, s.previous_grade_level, s.status 
                                  FROM users u 
                                  LEFT JOIN students s ON u.id = s.user_id 
                                  WHERE u.role = 'student' $where_clause 
                                  ORDER BY u.last_name ASC";
                        
                        $all = mysqli_query($conn, $query);
                        if($all && mysqli_num_rows($all) > 0):
                            while($row = mysqli_fetch_assoc($all)): 
                                $status_text = $row['status'] ?: 'Enrolled';
                                $bg = ($status_text == 'Enrolled') ? '#10b981' : '#f59e0b';
                        ?>
                            <tr>
                                <td><strong><?= $row['id'] ?></strong></td>
                                <td><?= $row['first_name'] . " " . $row['last_name'] ?></td>
                                <td><b style="color:#2c7be5;"><?= $row['course'] ?></b></td>
                                <td><?= $row['previous_grade_level'] ?: '1st Year' ?></td>
                                <td><span class="badge" style="background:<?= $bg ?>"><?= $status_text ?></span></td>
                            </tr>
                        <?php endwhile; else: ?>
                            <tr><td colspan="5" style="text-align:center; padding:30px; color:#94a3b8;">No records found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="report-block">
                <div class="block-title"><i class="fa-solid fa-clipboard-user"></i> Generate Class Lists</div>
                <form method="GET" style="display:flex; gap:10px; margin-bottom:20px;">
                    <select name="view_subject" class="form-input" style="flex:1;" required>
                        <option value="">-- Select Subject --</option>
                        <?php
                        $subs = mysqli_query($conn, "SELECT subject_id, subject_code, subject_title FROM subjects ORDER BY subject_code ASC");
                        while($s = mysqli_fetch_assoc($subs)) {
                            $sel = (isset($_GET['view_subject']) && $_GET['view_subject'] == $s['subject_id']) ? 'selected' : '';
                            echo "<option value='".$s['subject_id']."' $sel>".$s['subject_code']." - ".$s['subject_title']."</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" class="edu-btn">View Roster</button>
                </form>

                <?php if(isset($_GET['view_subject'])): ?>
                    <table class="edu-table">
                        <thead><tr><th>ID</th><th>Name</th><th>Course</th><th>Year</th></tr></thead>
                        <tbody>
                            <?php
                            $sub_id = mysqli_real_escape_string($conn, $_GET['view_subject']);
                            $roster = mysqli_query($conn, "SELECT s.* FROM students s JOIN enrollment e ON s.student_id = e.student_id WHERE e.subject_id = '$sub_id'");
                            if($roster && mysqli_num_rows($roster) > 0):
                                while($r = mysqli_fetch_assoc($roster)): ?>
                                <tr><td><?= $r['student_id'] ?></td><td><?= $r['first_name'].' '.$r['last_name'] ?></td><td><?= $r['course'] ?></td><td><?= $r['previous_grade_level'] ?></td></tr>
                            <?php endwhile; else: ?>
                                <tr><td colspan="4" style="text-align:center; padding:20px; color:#94a3b8;">No students enrolled in this subject.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('toggleBtn').onclick = function() {
        document.getElementById('sidebar').classList.toggle('active');
    };
</script>

</body>
</html>