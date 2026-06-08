<?php
// 1. ERROR REPORTING
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. DATABASE CONNECTION
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 

$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");
if($conn->connect_error) die("Connection failed: " . $conn->connect_error);

session_start();
$current_page = 'enrollment';

// 3. CHECK ID
if(!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Walang ID!'); window.location.href='enrollment_processing.php';</script>";
    exit();
}
$student_id = mysqli_real_escape_string($conn, $_GET['id']);

// GET ADMIN DATA
$u_id = $_SESSION['user_id'] ?? 0;
$admin_res = mysqli_query($conn, "SELECT * FROM users WHERE id = '$u_id'");
$admin = mysqli_fetch_assoc($admin_res);

// 4. GET STUDENT DATA
$student_res = mysqli_query($conn, "SELECT * FROM students WHERE student_id = '$student_id'");
if(mysqli_num_rows($student_res) > 0) {
    $s = mysqli_fetch_assoc($student_res);
    $target_user_id = $s['user_id']; 
} else {
    die("Record not found.");
}

// --- 5. PROGRESS STATUS UPDATE (MANUAL) ---
if (isset($_POST['update_progress'])) {
    $step = mysqli_real_escape_string($conn, $_POST['step']);
    $is_passed = mysqli_real_escape_string($conn, $_POST['is_passed']);
    $remarks = mysqli_real_escape_string($conn, $_POST['remarks']);

    $check_status = $conn->query("SELECT id FROM user_status WHERE user_id = '$target_user_id'");
    
    if ($check_status->num_rows > 0) {
        $sql = "UPDATE user_status SET current_step = '$step', is_passed = '$is_passed', remarks = '$remarks' WHERE user_id = '$target_user_id'";
    } else {
        $sql = "INSERT INTO user_status (user_id, current_step, is_passed, remarks) VALUES ('$target_user_id', '$step', '$is_passed', '$remarks')";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('User Progress Updated!'); window.location.href='process_student.php?id=$student_id';</script>";
    }
}

// --- 6. UPDATE STUDENT TABLE STATUS (VALIDATE/DECLINE) + LOGIC ---
if (isset($_POST['update_status'])) {
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $remarks = mysqli_real_escape_string($conn, $_POST['decline_reason'] ?? '');
    
    $update_query = "UPDATE students SET status = '$new_status', remarks = '$remarks' WHERE student_id = '$student_id'";
    
    if (mysqli_query($conn, $update_query)) {
        if ($new_status == 'Validated') {
            // VALIDATE = STEP 3 TRUE
            $conn->query("UPDATE user_status SET current_step = '3', is_passed = '1', remarks = 'Application Validated. Processing Enrollment.' WHERE user_id = '$target_user_id'");
        } 
        elseif ($new_status == 'Declined') {
            // DECLINE = STEP 4 FALSE (RED)
            $conn->query("UPDATE user_status SET current_step = '4', is_passed = '0', remarks = '$remarks' WHERE user_id = '$target_user_id'");
        }

        echo "<script>alert('Success: $new_status'); window.location.href='process_student.php?id=$student_id';</script>";
        exit();
    }
}

// --- 7. ENROLL LOGIC + AUTO STEP 4 APPROVE ---
if(isset($_POST['enroll_now'])) {
    $year = mysqli_real_escape_string($conn, $_POST['enroll_year']);
    $sem = mysqli_real_escape_string($conn, $_POST['enroll_sem']);
    $course = $s['course']; 
    
    $sub_query = mysqli_query($conn, "SELECT subject_id FROM subjects WHERE previous_grade_level = '$year' AND semester = '$sem' AND course = '$course'");
    
    if(mysqli_num_rows($sub_query) > 0) {
        while($sub = mysqli_fetch_assoc($sub_query)) {
            $sub_id = $sub['subject_id'];
            mysqli_query($conn, "INSERT INTO enrollment (student_id, subject_id, semester) VALUES ('$student_id', '$sub_id', '$sem')");
        }
        mysqli_query($conn, "UPDATE students SET status = 'Enrolled' WHERE student_id = '$student_id'");
        
        // OFFICIALLY ENROLLED = STEP 4 TRUE (APPROVE)
        mysqli_query($conn, "UPDATE user_status SET current_step = '4', is_passed = '1', remarks = 'Congratulations! You are officially enrolled.' WHERE user_id = '$target_user_id'");

        echo "<script>alert('Enrolled Successfully!'); window.location.href='enrollment_processing.php';</script>";
        exit();
    } else {
        echo "<script>alert('Walang nahanap na subjects.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process Application: <?= $s['first_name'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
    <style>
        .container { display: flex; gap: 20px; padding: 20px; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); flex: 2; }
        .sidebar-action { flex: 1; display: flex; flex-direction: column; gap: 20px; }
        .status-badge { padding: 5px 15px; border-radius: 20px; font-weight: bold; font-size: 12px; }
        .Pending { background: #fff3cd; color: #856404; }
        .Validated { background: #d4edda; color: #155724; }
        .Enrolled { background: #cce5ff; color: #004085; }
        .Declined { background: #f8d7da; color: #721c24; }
        .action-box { background: #1e2a38; color: white; padding: 20px; border-radius: 10px; }
        .btn { width: 100%; padding: 10px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        .btn-v { background: #f39c12; color: white; }
        .btn-e { background: #28a745; color: white; }
        .btn-update { background: #2c7be5; color: white; }
        select, textarea { width: 100%; padding: 8px; margin: 5px 0; border-radius: 5px; border: 1px solid #444; background: #2c3e50; color: white; }
        .doc-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; margin-top: 15px; }
        .doc-item { background: #fff; border: 1px solid #ddd; padding: 10px; border-radius: 8px; text-align: center; }
        .doc-item i { font-size: 24px; color: #2c7be5; margin-bottom: 5px; }
        .doc-btn { font-size: 10px; font-weight: bold; text-decoration: none; color: #2c7be5; border: 1px solid #2c7be5; padding: 5px 10px; border-radius: 4px; display: inline-block; }
        ::-webkit-scrollbar { display: none; }
        html { scrollbar-width: none; }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar" id="sidebar">
        <div class="logo"><img src="logo.jfif" alt="Logo"><h3 class="text">Nexus Admin</h3></div>
        <ul>
            <li><a href="AdminDashboard.php"><span class="icon"><i class="fa-solid fa-house"></i></span><span class="text">Dashboard</span></a></li>
            <li><a href="StudentRegistration.php"><span class="icon"><i class="fa-solid fa-file-signature"></i></span><span class="text">Student Registration</span></a></li>
            <li><a href="SubjectManagement.php"><span class="icon"><i class="fa-solid fa-user"></i></span><span class="text">Subject Management</span></a></li>
            <li><a href="enrollment_processing.php"><span class="icon"><i class="fa-solid fa-calendar-days"></i></span><span class="text">Enrollment Processing</span></a></li>
            <li><a href="payments.php"><span class="icon"><i class="fa-solid fa-credit-card"></i></span><span class="text">Payment and Billings</span></a></li>
            <li><a href="Reports.php"><span class="icon"><i class="fa-solid fa-chart-line"></i></span><span class="text">Reports</span></a></li>
             <li><a href="announcement.php"><span class="icon"><i class="fa-solid fa-bullhorn"></i></span><span class="text">Announcement</span></a></li>
            <li class="logout-item">
                <a href="#" onclick="alert('Session disabled.')">
                    <span class="icon"><i class="fa-solid fa-right-from-bracket"></i></span>
                    <span class="text">Logout (Disabled)</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main">
        <div class="topbar">
            <button id="toggleBtn">☰</button>
            <div class="profile">
                <span><?= htmlspecialchars($admin['first_name'] ?? 'Admin') ?></span>
            </div>
        </div>

        <div class="container">
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <a href="enrollment_processing.php" style="text-decoration:none; color:#666;"><i class="fa fa-arrow-left"></i> Back to Queue</a>
                    <span class="status-badge <?= $s['status'] ?>"><?= strtoupper($s['status']) ?></span>
                </div>
                <hr style="margin: 15px 0; opacity: 0.2;">
                
                <div style="border: 2px solid #eee; padding: 20px; border-radius: 8px;">
                    <div style="text-align: center; margin-bottom: 20px;">
                        <h2 style="margin:0; color: #1e2a38;">STUDENT ADMISSION FORM</h2>
                        <p style="margin:0; font-size: 12px; color: #666;">Nexus Academy | Office of the Registrar</p>
                    </div>

                    <h4 style="background: #f4f4f4; padding: 8px; border-left: 4px solid #2c7be5; font-size: 13px;">I. PERSONAL INFORMATION</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px; padding: 10px;">
                        <div><label style="font-size: 10px; color: #888;">FULL NAME</label><br><strong><?= $s['last_name'] ?>, <?= $s['first_name'] ?></strong></div>
                        <div><label style="font-size: 10px; color: #888;">EMAIL</label><br><strong><?= $s['email'] ?></strong></div>
                        <div><label style="font-size: 10px; color: #888;">PHONE</label><br><strong><?= $s['phone_number'] ?? 'N/A' ?></strong></div>
                    </div>

                    <h4 style="background: #f4f4f4; padding: 8px; border-left: 4px solid #2c7be5; font-size: 13px;">II. ACADEMIC DETAILS</h4>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; padding: 10px;">
                        <div><label style="font-size: 10px; color: #888;">COURSE</label><br><strong><?= $s['course'] ?></strong></div>
                        <div><label style="font-size: 10px; color: #888;">YEAR LEVEL</label><br><strong><?= $s['previous_grade_level'] ?></strong></div>
                    </div>

                    <h4 style="background: #f4f4f4; padding: 8px; border-left: 4px solid #2c7be5; font-size: 13px;">III. ATTACHED REQUIREMENTS</h4>
                    <div class="doc-grid">
                        <?php 
                        if(!empty($s['documents'])) {
                            $all_files = explode(',', $s['documents']);
                            foreach($all_files as $file) {
                                $file = trim($file);
                                ?>
                                <div class="doc-item">
                                    <i class="fa fa-file-image"></i>
                                    <p style="font-size: 10px;"><?= $file ?></p>
                                    <a href="uploads/<?= $file ?>" target="_blank" class="doc-btn">PREVIEW</a>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="sidebar-action">
                <div class="action-box" style="border: 1px solid #2c7be5;">
                    <h4 style="color: #2c7be5;"><i class="fa fa-tasks"></i> Step Progress Control</h4>
                    <form method="POST">
                        <select name="step">
                            <option value="1">Step 1: Submitted</option>
                            <option value="2">Step 2: Reviewing</option>
                            <option value="3">Step 3: Processing</option>
                            <option value="4">Step 4: Final Status</option>
                        </select>
                        <input type="radio" name="is_passed" value="1" checked> <small>Proceed (Green)</small>
                        <input type="radio" name="is_passed" value="0"> <small>Hold (Red)</small>
                        <textarea name="remarks" placeholder="Explain the status..." required></textarea>
                        <button type="submit" name="update_progress" class="btn btn-update">UPDATE PROGRESS BAR</button>
                    </form>
                </div>

                <div class="action-box">
                    <h4>Application Audit</h4>
                    <form method="POST">
                        <input type="hidden" name="status" value="Validated">
                        <button type="submit" name="update_status" class="btn btn-v" <?= ($s['status'] != 'Pending') ? 'disabled style="opacity:0.5;"' : '' ?>>VALIDATE APPLICATION</button>
                    </form>
                    <form method="POST" style="margin-top:10px;">
                        <input type="hidden" name="status" value="Declined">
                        <textarea name="decline_reason" placeholder="Reason for rejection..." required></textarea>
                        <button type="submit" name="update_status" class="btn" style="background:#e74c3c; color:white;">DECLINE</button>
                    </form>
                </div>

                <div class="action-box" style="background: #0d4d28;">
                    <h4>Enrollment Setup</h4>
                    <form method="POST">
                        <select name="enroll_year">
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                        </select>
                        <select name="enroll_sem">
                            <option value="1st Semester">1st Semester</option>
                            <option value="2nd Semester">2nd Semester</option>
                        </select>
                        <button type="submit" name="enroll_now" class="btn btn-e" <?= ($s['status'] != 'Validated') ? 'disabled style="opacity:0.5;"' : '' ?>>OFFICIALLY ENROLL</button>
                    </form>
                </div>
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