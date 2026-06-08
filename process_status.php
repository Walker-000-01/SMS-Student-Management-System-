<?php
// 1. ERROR REPORTING
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. DATABASE CONNECTION
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 

$conn = new mysqli($host, $user, $pass, $db);
if($conn->connect_error) die("Connection failed: " . $conn->connect_error);

session_start();
$current_page = 'enrollment';

// 3. CHECK ID
if(!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('Walang ID!'); window.location.href='.php';</script>";
    exit();
}
$student_id = mysqli_real_escape_string($conn, $_GET['id']);

// GET ADMIN DATA
$u_id_admin = $_SESSION['user_id'] ?? 0;
$admin_res = mysqli_query($conn, "SELECT * FROM users WHERE id = '$u_id_admin'");
$admin = mysqli_fetch_assoc($admin_res);

// 4. GET STUDENT DATA
$student_res = mysqli_query($conn, "SELECT * FROM students WHERE student_id = '$student_id'");
if(mysqli_num_rows($student_res) > 0) {
    $s = mysqli_fetch_assoc($student_res);
    $student_user_id = $s['user_id'] ?? 0; // Kunin ang user_id para sa user_status table
} else {
    die("Record not found.");
}

// --- FUNCTION PARA SA PAG-UPDATE NG USER_STATUS (BASE SA IYONG LOGIC) ---
function updateUserStatus($conn, $user_id, $step, $passed, $remarks) {
    $check = $conn->query("SELECT id FROM user_status WHERE user_id = '$user_id'");
    if ($check->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE user_status SET current_step=?, is_passed=?, remarks=? WHERE user_id=?");
        $stmt->bind_param("iisi", $step, $passed, $remarks, $user_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO user_status (user_id, current_step, is_passed, remarks) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $user_id, $step, $passed, $remarks);
    }
    return $stmt->execute();
}

// --- INDIVIDUAL DOCUMENT VERIFICATION ---
if (isset($_POST['verify_doc'])) {
    $file_to_verify = mysqli_real_escape_string($conn, $_POST['file_name']);
    $new_ver_status = mysqli_real_escape_string($conn, $_POST['verify_doc']);

    $doc_statuses = json_decode($s['document_verification_json'] ?? '{}', true);
    if (!is_array($doc_statuses)) $doc_statuses = [];
    $doc_statuses[$file_to_verify] = $new_ver_status;
    $updated_json = json_encode($doc_statuses);

    mysqli_query($conn, "UPDATE students SET document_verification_json = '$updated_json' WHERE student_id = '$student_id'");
    header("Location: process_student.php?id=$student_id");
    exit();
}

// --- 5. UPDATE STATUS (VALIDATE / DECLINE) ---
if (isset($_POST['update_status'])) {
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $remarks = mysqli_real_escape_string($conn, $_POST['decline_reason'] ?? '');
    
    // I-update muna ang students table
    $update_query = "UPDATE students SET status = '$new_status', remarks = '$remarks' WHERE student_id = '$student_id'";
    
    if (mysqli_query($conn, $update_query)) {
        // --- DITO MAG-TUTUGMA SA USER SIDE ---
        if ($new_status == 'Validated') {
            // Step 2: Documents Validated, Passed = 1
            updateUserStatus($conn, $student_user_id, 2, 1, "Your documents have been validated. You may now proceed to enrollment.");
        } elseif ($new_status == 'Declined') {
            // Step 1: Back to Step 1 or stay, Passed = 0
            updateUserStatus($conn, $student_user_id, 1, 0, "Application Declined: " . $remarks);
        }
        
        echo "<script>alert('Status updated to $new_status'); window.location.href='process_student.php?id=$student_id';</script>";
        exit();
    }
}

// --- 6. ENROLL LOGIC ---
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
        
        // --- DITO MAG-TUTUGMA SA USER SIDE (STEP 3: ENROLLED) ---
        updateUserStatus($conn, $student_user_id, 3, 1, "Congratulations! You are officially enrolled.");

        echo "<script>alert('Enrolled Successfully!'); window.location.href='enrollment_processing.php';</script>";
        exit();
    } else {
        echo "<script>alert('No subjects found for this level/semester.');</script>";
    }
}

$doc_statuses = json_decode($s['document_verification_json'] ?? '{}', true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Process Application: <?= htmlspecialchars($s['first_name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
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
        select, textarea { width: 100%; padding: 8px; margin: 5px 0; border-radius: 5px; border: 1px solid #444; background: #2c3e50; color: white; }
        .doc-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 15px; margin-top: 15px; }
        .doc-item { background: #fff; border: 1px solid #ddd; padding: 10px; border-radius: 8px; text-align: center; transition: 0.3s; }
        .doc-btn { font-size: 10px; font-weight: bold; text-decoration: none; color: #2c7be5; border: 1px solid #2c7be5; padding: 5px 10px; border-radius: 4px; display: inline-block; cursor: pointer; background: transparent; }
        .btn-approve { color: #28a745; border-color: #28a745; }
        .btn-reject { color: #e74c3c; border-color: #e74c3c; }
        .badge-doc { font-size: 9px; padding: 2px 5px; border-radius: 4px; display: block; margin-bottom: 5px; }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar" id="sidebar">
        <div class="logo"><img src="logo.jfif" alt="Logo"><h3 class="text">Nexus Admin</h3></div>
        <ul>
            <li><a href="online_enrollment.php"><span class="icon"><i class="fa-solid fa-clipboard-check"></i></span><span class="text">Enrollment Queue</span></a></li>
            <li><a href="UserDashboard.php"><span class="icon"><i class="fa-solid fa-house"></i></span><span class="text">Dashboard</span></a></li>
            <li><a href="logout.php" style="color: #e74c3c;"><span class="icon"><i class="fa-solid fa-right-from-bracket"></i></span><span class="text">Logout</span></a></li>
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
                
                <div style="border: 2px solid #eee; padding: 20px; border-radius: 8px; margin-top: 20px;">
                    <h2 style="text-align:center;">STUDENT ADMISSION FORM</h2>
                    <h4 style="background: #f4f4f4; padding: 8px; border-left: 4px solid #2c7be5;">PERSONAL INFORMATION</h4>
                    <p><strong>Name:</strong> <?= $s['last_name'] ?>, <?= $s['first_name'] ?></p>
                    <p><strong>Course:</strong> <?= $s['course'] ?></p>

                    <h4 style="background: #f4f4f4; padding: 8px; border-left: 4px solid #2c7be5;">III. ATTACHED REQUIREMENTS</h4>
                    <div class="doc-grid">
                        <?php 
                        if(!empty($s['documents'])) {
                            $all_files = explode(',', $s['documents']);
                            foreach($all_files as $file) {
                                $file = trim($file);
                                $this_status = $doc_statuses[$file] ?? 'Pending';
                                $border_color = ($this_status == 'Approved') ? '#28a745' : (($this_status == 'Rejected') ? '#e74c3c' : '#ddd');
                                ?>
                                <div class="doc-item" style="border: 2px solid <?= $border_color ?>;">
                                    <span class="badge-doc"><?= $this_status ?></span>
                                    <p style="font-size:10px;"><?= $file ?></p>
                                    <a href="uploads/<?= $file ?>" target="_blank" class="doc-btn">VIEW</a>
                                    <form method="POST" style="margin-top:5px;">
                                        <input type="hidden" name="file_name" value="<?= $file ?>">
                                        <button type="submit" name="verify_doc" value="Approved" class="doc-btn btn-approve"><i class="fa fa-check"></i></button>
                                        <button type="submit" name="verify_doc" value="Rejected" class="doc-btn btn-reject"><i class="fa fa-times"></i></button>
                                    </form>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="sidebar-action">
                <div class="action-box">
                    <h4>Step 2: Validation</h4>
                    <form method="POST">
                        <input type="hidden" name="status" value="Validated">
                        <button type="submit" name="update_status" class="btn btn-v" <?= ($s['status'] != 'Pending') ? 'disabled style="opacity:0.5;"' : '' ?>>VALIDATE APPLICATION</button>
                    </form>
                    <form method="POST" style="margin-top:10px;">
                        <input type="hidden" name="status" value="Declined">
                        <textarea name="decline_reason" placeholder="Reason for rejection..."></textarea>
                        <button type="submit" name="update_status" class="btn" style="background:#e74c3c; color:white;">DECLINE</button>
                    </form>
                </div>

                <div class="action-box" style="background: #0d4d28;">
                    <h4>Step 3: Enrollment</h4>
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