<?php
session_start();

// 1. DATABASE CONNECTION (STRICT ORIGINAL)
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 

$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. DYNAMIC USER DATA & ENROLLMENT CHECK
$user_name = "Guest User";
$user_pic = "https://via.placeholder.com/40";
$show_form = true; 
$enroll_status = "";

if (isset($_SESSION['user_id'])) {
    $u_id = $_SESSION['user_id'];
    
    $user_query = $conn->query("SELECT * FROM users WHERE id = '$u_id'");
    if ($u = $user_query->fetch_assoc()) {
        $user_name = htmlspecialchars($u['first_name'] . " " . $u['last_name']);
        if (!empty($u['profile_pic'])) {
            $user_pic = $u['profile_pic'];
        }
    }

    $check_enroll = $conn->query("SELECT status FROM students WHERE user_id = '$u_id' LIMIT 1");
    if ($check_enroll && $check_enroll->num_rows > 0) {
        $enroll_data = $check_enroll->fetch_assoc();
        $enroll_status = $enroll_data['status'];

        // Visual Block: Hide form if Pending or Approved
        if ($enroll_status == 'Pending' || $enroll_status == 'Approved') {
            $show_form = false;
        }
    }
}

// 3. FORM SUBMISSION LOGIC (STRICT ORIGINAL STRUCTURE)
if (isset($_POST['submit_application'])) {
    
    $session_user_id = $_SESSION['user_id']; 

    // SERVER-SIDE SECURITY CHECK: Double check status before processing SQL
    $security_query = $conn->query("SELECT status FROM students WHERE user_id = '$session_user_id' LIMIT 1");
    $current_status_data = $security_query->fetch_assoc();

    if ($current_status_data && $current_status_data['status'] == 'Approved') {
        echo "<script>alert('Your enrollment is already Approved. Submission is no longer allowed.'); window.location.href='UserEnrollment.php';</script>";
        exit();
    }
    
    // ORIGINAL VARIABLE ASSIGNMENTS
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_initial = mysqli_real_escape_string($conn, $_POST['middle_initial']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $suffix = mysqli_real_escape_string($conn, $_POST['suffix']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $birthday = mysqli_real_escape_string($conn, $_POST['birthday']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']); 
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $prev_school = mysqli_real_escape_string($conn, $_POST['prev_school']);
    $prev_grade = mysqli_real_escape_string($conn, $_POST['prev_grade']);

    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // ORIGINAL INDIVIDUAL FILE PROCESSING LOGIC
    $file1_name = time() . "_report_card_" . basename($_FILES['report_card']['name']);
    $target_file1 = $target_dir . $file1_name;
    move_uploaded_file($_FILES['report_card']['tmp_name'], $target_file1);
    
    $file2_name = time() . "_good_moral_" . basename($_FILES['good_moral']['name']);
    $target_file2 = $target_dir . $file2_name;
    move_uploaded_file($_FILES['good_moral']['tmp_name'], $target_file2);
    
    $file3_name = time() . "_birth_cert_" . basename($_FILES['birth_cert']['name']);
    $target_file3 = $target_dir . $file3_name;
    move_uploaded_file($_FILES['birth_cert']['tmp_name'], $target_file3);
    
    $file4_name = time() . "_id_pic_" . basename($_FILES['id_pic']['name']);
    $target_file4 = $target_dir . $file4_name;
    move_uploaded_file($_FILES['id_pic']['tmp_name'], $target_file4);
    
    $file5_name = time() . "_payment_receipt_" . basename($_FILES['payment_receipt']['name']);
    $target_file5 = $target_dir . $file5_name;
    move_uploaded_file($_FILES['payment_receipt']['tmp_name'], $target_file5);

    $documents_string = $file1_name . "," . $file2_name . "," . $file3_name . "," . $file4_name . "," . $file5_name;

    $check_exist_query = $conn->query("SELECT * FROM students WHERE user_id = '$session_user_id'");
    
    if ($check_exist_query->num_rows > 0) {
        $sql = "UPDATE students SET 
                first_name='$first_name', 
                middle_initial='$middle_initial', 
                last_name='$last_name', 
                suffix='$suffix', 
                email='$email', 
                course='$course', 
                age='$age', 
                birthday='$birthday', 
                phone_number='$phone', 
                address='$address', 
                previous_school='$prev_school', 
                previous_grade_level='$prev_grade', 
                documents='$documents_string', 
                status='Pending' 
                WHERE user_id='$session_user_id'";
    } else {
        $sql = "INSERT INTO students (user_id, first_name, middle_initial, last_name, suffix, email, course, age, birthday, phone_number, address, previous_school, previous_grade_level, documents, status) 
                VALUES ('$session_user_id', '$first_name', '$middle_initial', '$last_name', '$suffix', '$email', '$course', '$age', '$birthday', '$phone', '$address', '$prev_school', '$prev_grade', '$documents_string', 'Pending')";
    }

   if (mysqli_query($conn, $sql)) {
        
        // 1. ITO ANG DINAGDAG: I-sync ang Course sa 'users' table para lumabas sa Reports
        $sync_sql = "UPDATE users SET course = '$course' WHERE id = '$session_user_id'";
        mysqli_query($conn, $sync_sql);

        // 2. UPDATE STATUS TRACKING (AUTO-UNLOCK STEP 1)
        $conn->query("INSERT INTO user_status (user_id, current_step, is_passed, remarks) 
                      VALUES ('$session_user_id', 1, 1, 'Application submitted.') 
                      ON DUPLICATE KEY UPDATE current_step=1, is_passed=1");

        echo "<script>alert('Application Submitted Successfully!'); window.location.href='UserStatus.php';</script>";
        exit();
    } else {
        echo "Error Processing Application: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Academy | Online Enrollment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
    <style>
        :root { 
            --nexus-blue: #2c7be5; 
            --nexus-dark: #1e2a38; 
            --nexus-success: #00d97e; 
            --nexus-white: #ffffff;
            --nexus-gray: #f9fbfd;
        }
        
        .enroll-wrapper { 
            max-width: 900px; 
            margin: 20px auto; 
            background: var(--nexus-white); 
            border-radius: 12px; 
            box-shadow: 0 5px 20px rgba(0,0,0,0.05); 
            overflow: hidden; 
        }
        
        .enroll-header-banner { 
            background: var(--nexus-dark); 
            color: white; 
            padding: 50px; 
            text-align: center; 
        }
        
        .form-content { 
            padding: 50px; 
        }
        
        .section-head { 
            color: var(--nexus-blue); 
            border-bottom: 2px solid #eee; 
            margin: 40px 0 30px; 
            padding-bottom: 15px; 
            font-size: 16px; 
            text-transform: uppercase; 
            font-weight: bold; 
            letter-spacing: 2px; 
        }
        
        .grid { 
            display: grid; 
            grid-template-columns: 1fr 1fr 1fr; 
            gap: 30px; 
        }
        
        .span-2 { grid-column: span 2; }
        .span-3 { grid-column: span 3; }
        
        .form-group { 
            display: flex; 
            flex-direction: column; 
            gap: 12px; 
        }
        
        .form-group label { 
            font-size: 14px; 
            color: #4a5568; 
            font-weight: 600; 
        }
        
        input, select, textarea { 
            width: 100%; 
            padding: 16px; 
            border: 1px solid #e2e8f0; 
            border-radius: 10px; 
            font-size: 15px; 
            background-color: #fff;
            transition: all 0.3s ease;
        }
        
        input:focus, select:focus, textarea:focus { 
            border-color: var(--nexus-blue); 
            outline: none; 
            box-shadow: 0 0 0 4px rgba(44, 123, 229, 0.1); 
        }
        
        .terms-box { 
            background: #f7fafc; 
            padding: 30px; 
            border-radius: 12px; 
            margin-top: 40px; 
            border: 1px solid #edf2f7; 
            display: flex; 
            align-items: center; 
            gap: 15px; 
        }
        
        .terms-box input[type="checkbox"] { 
            width: 22px; 
            height: 22px; 
            cursor: pointer; 
        }
        
        .btn-submit { 
            background: var(--nexus-blue); 
            color: white; 
            padding: 22px; 
            border: none; 
            border-radius: 12px; 
            width: 100%; 
            font-size: 18px; 
            font-weight: bold; 
            cursor: pointer; 
            margin-top: 40px; 
            transition: 0.3s; 
        }
        
        .btn-submit:hover { 
            background: #1a62cc; 
            transform: translateY(-3px); 
            box-shadow: 0 10px 20px rgba(44, 123, 229, 0.2); 
        }
        
        .btn-submit:disabled { 
            background: #cbd5e0; 
            cursor: not-allowed; 
            transform: none; 
        }

        .status-card { 
            padding: 120px 60px; 
            text-align: center; 
        }
        
        .status-card i { 
            font-size: 100px; 
            margin-bottom: 35px; 
        }
        
        .status-pending { color: var(--nexus-blue); }
        .status-approved { color: var(--nexus-success); }
        
        .btn-action { 
            display: inline-block; 
            padding: 18px 40px; 
            border-radius: 10px; 
            text-decoration: none; 
            font-weight: bold; 
            transition: 0.3s; 
            font-size: 16px; 
        }
        
        .btn-blue { background: var(--nexus-dark); color: white; }
        .btn-green { background: var(--nexus-success); color: white; }
        
        .logout-item a { color: #e74c3c !important; font-weight: bold; }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <img src="logo.png" alt="Logo">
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
                <img src="<?= $user_pic ?>" alt="User Pic">
                <span><?= $user_name ?></span>
            </div>
        </div>

        <div class="content">
            <div class="enroll-wrapper">
                
                <?php if (!$show_form): ?>
                    <div class="status-card">
                        <?php if ($enroll_status == 'Approved'): ?>
                            <i class="fa-solid fa-circle-check status-approved"></i>
                            <h2 style="font-size: 36px;">Enrollment Complete!</h2>
                            <p style="font-size: 18px; margin-bottom: 40px;">Congratulations! You are now officially enrolled for this academic year. Your registration is final.</p>
                            <div style="display: flex; gap: 20px; justify-content: center;">
                                <a href="UserSchedule.php" class="btn-action btn-green"><i class="fa-solid fa-calendar-days"></i> View Class Schedule</a>
                                <a href="UserStatus.php" class="btn-action btn-blue">Check Status</a>
                            </div>
                        <?php else: ?>
                            <i class="fa-solid fa-clock-rotate-left status-pending"></i>
                            <h2 style="font-size: 36px;">Application Under Review</h2>
                            <p style="font-size: 18px;">Your documents have been submitted and are currently undergoing verification by the Registrar's Office.</p>
                            <a href="UserStatus.php" class="btn-action btn-blue">Track Status Progress</a>
                        <?php endif; ?>
                    </div>

                <?php else: ?>
                    <div class="enroll-header-banner">
                        <h1>Online Enrollment Form</h1>
                        <p>Ensure all information is accurate to avoid delays in processing your enrollment.</p>
                    </div>

                    <form class="form-content" method="POST" enctype="multipart/form-data">
                        <div class="section-head">Personal Profile Details</div>
                        <div class="grid">
                            <div class="form-group"><label>First Name</label><input type="text" name="first_name" placeholder="First Name" required></div>
                            <div class="form-group"><label>Middle Initial</label><input type="text" name="middle_initial" placeholder="M.I." maxlength="1"></div>
                            <div class="form-group"><label>Last Name</label><input type="text" name="last_name" placeholder="Last Name" required></div>
                            <div class="form-group"><label>Suffix (Jr/Sr)</label><input type="text" name="suffix" placeholder="Suffix"></div>
                            <div class="form-group span-2"><label>Email Address</label><input type="email" name="email" placeholder="email@example.com" required></div>
                            <div class="form-group"><label>Birth Date</label><input type="date" name="birthday" required></div>
                            <div class="form-group"><label>Age</label><input type="number" name="age" required></div>
                            <div class="form-group"><label>Phone Number</label><input type="text" name="phone" required></div>
                            <div class="form-group span-3">
                                <label>Academic Course</label>
                                <select name="course" required>
                                    <option value="">-- Choose Course --</option>
                                    <option value="BSIT">BS Information Technology</option>
                                    <option value="BSCS">BS Computer Science</option>
                                </select>
                            </div>
                            <div class="form-group span-3"><label>Residential Address</label><textarea name="address" placeholder="Complete Address" rows="4"></textarea></div>
                        </div>

                        <div class="section-head">Previous Academic Information</div>
                        <div class="grid">
                            <div class="form-group span-2"><label>Last School Attended</label><input type="text" name="prev_school" required></div>
                            <div class="form-group">
                                <label>Incoming Year Level</label>
                                <select name="prev_grade" required>
                                    <option value="1st Year">1st Year</option>
                                    <option value="2nd Year">2nd Year</option>
                                </select>
                            </div>
                        </div>

                        <div class="section-head">Requirement Uploads</div>
                        <div class="grid">
                            <div class="form-group"><label>Report Card</label><input type="file" name="report_card" required></div>
                            <div class="form-group"><label>Good Moral Certificate</label><input type="file" name="good_moral" required></div>
                            <div class="form-group"><label>PSA Birth Certificate</label><input type="file" name="birth_cert" required></div>
                            <div class="form-group"><label>2x2 Colored Picture</label><input type="file" name="id_pic" required></div>
                            <div class="form-group span-2"><label>Downpayment Receipt</label><input type="file" name="payment_receipt" required></div>
                        </div>

                        <div class="terms-box">
                            <input type="checkbox" id="agree" onchange="document.getElementById('subBtn').disabled = !this.checked">
                            <span>I certify that all documents and information provided are authentic and correct.</span>
                        </div>

                        <button type="submit" name="submit_application" id="subBtn" class="btn-submit" disabled>SUBMIT APPLICATION</button>
                    </form>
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