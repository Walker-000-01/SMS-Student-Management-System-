<?php
// 1. DATABASE CONNECTION
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 
$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");

if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

// 2. FETCH ADMIN INFO
$user_id = 1; 
$user_query = $conn->query("SELECT * FROM admins WHERE id = '$user_id'");
$u = $user_query ? $user_query->fetch_assoc() : null;

// --- 3. ENROLLMENT & REGISTRATION LOGIC ---
if (isset($_POST['register'])) {
    // Account & Personal Info
    $first_name     = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_name    = mysqli_real_escape_string($conn, $_POST['middle_initial']); 
    $last_name      = mysqli_real_escape_string($conn, $_POST['last_name']);
    $suffix         = mysqli_real_escape_string($conn, $_POST['suffix']);
    $username       = mysqli_real_escape_string($conn, $_POST['username']);
    $password       = mysqli_real_escape_string($conn, $_POST['password']); 
    $email          = mysqli_real_escape_string($conn, $_POST['email']);
    $course         = mysqli_real_escape_string($conn, $_POST['course']);
    $age            = mysqli_real_escape_string($conn, $_POST['age']);
    $contact_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
    $civil_status   = mysqli_real_escape_string($conn, $_POST['civil_status']);
    $birthday       = mysqli_real_escape_string($conn, $_POST['birthday']);
    $address        = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Academic & Parents Info
    $prev_school    = mysqli_real_escape_string($conn, $_POST['previous_school']);
    $prev_grade     = mysqli_real_escape_string($conn, $_POST['previous_grade_level']);
    $m_name         = mysqli_real_escape_string($conn, $_POST['mother_fname'] . " " . $_POST['mother_lname']);
    $m_phone        = mysqli_real_escape_string($conn, $_POST['mother_phone']);
    $f_name         = mysqli_real_escape_string($conn, $_POST['father_fname'] . " " . $_POST['father_lname']);
    $f_phone        = mysqli_real_escape_string($conn, $_POST['father_phone']);
    $g_name         = mysqli_real_escape_string($conn, $_POST['guardian_fname'] . " " . $_POST['guardian_lname']);
    $g_phone        = mysqli_real_escape_string($conn, $_POST['guardian_phone']);

    $full_name = trim($first_name . " " . $last_name);
    $role = "student"; 

    // File Upload
    $file_name = '';
    if (!empty($_FILES['documents']['name'])) {
        $file_name = time() . "_" . $_FILES['documents']['name'];
        if (!is_dir("../uploads/")) { mkdir("../uploads/", 0777, true); }
        move_uploaded_file($_FILES['documents']['tmp_name'], "../uploads/" . $file_name);
    }

    // SQL INSERT (Lahat ng info papasok sa 'users' table)
    $sql = "INSERT INTO users (
                name, first_name, middle_name, last_name, suffix, username, password, role, 
                email, course, age, contact_number, civil_status, birthday, address,
                previous_school, previous_grade_level, mother_name, mother_phone, 
                father_name, father_phone, guardian_name, guardian_phone, documents, status
            ) VALUES (
                '$full_name', '$first_name', '$middle_name', '$last_name', '$suffix', '$username', '$password', '$role',
                '$email', '$course', '$age', '$contact_number', '$civil_status', '$birthday', '$address',
                '$prev_school', '$prev_grade', '$m_name', '$m_phone', 
                '$f_name', '$f_phone', '$g_name', '$g_phone', '$file_name', 'Pending'
            )";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Student Enrolled and Registered Successfully!'); window.location.href='StudentRegistration.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Enrollment | Nexus Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
    <style>
        .edu-form { max-width: 1000px; margin: 0 auto; padding-bottom: 50px; }
        .edu-card { background: #fff; padding: 25px; border-radius: 15px; border: 1px solid #e2e8f0; margin-bottom: 25px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .edu-card h3 { color: #1e293b; margin-bottom: 20px; font-size: 1.1rem; display: flex; align-items: center; gap: 10px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .grid input, .grid select, .grid textarea { padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; outline: none; transition: 0.3s; font-family: inherit; width: 100%; box-sizing: border-box; }
        .grid input:focus { border-color: #2c7be5; box-shadow: 0 0 0 3px rgba(44, 123, 229, 0.1); }
        textarea { grid-column: span 2; height: 80px; resize: none; }
        label { display: block; font-weight: 700; color: #64748b; font-size: 0.85rem; text-transform: uppercase; margin: 15px 0 5px 0; }
        .edu-btn { background: #2c7be5; color: white; border: none; padding: 15px 30px; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s; width: 100%; display: flex; align-items: center; justify-content: center; gap: 10px; font-size: 1rem; }
        .edu-btn:hover { background: #1a56db; transform: translateY(-2px); }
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
                <span>Admin</span>
            </div>
        </div>

        <div class="content" style="padding: 30px;">
            <div style="margin-bottom: 25px;">
                <h1 style="margin:0;"><i class="fa-solid fa-graduation-cap"></i> Enrollment & Registration</h1>
                <p style="color:#64748b;">Complete the form to register the student and create their portal account.</p>
            </div>

            <form class="edu-form" method="POST" enctype="multipart/form-data">
                
                <div class="edu-card">
                    <h3><i class="fa-solid fa-lock"></i> Account Credentials</h3>
                    <div class="grid">
                        <input name="username" placeholder="Username" required>
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                </div>

                <div class="edu-card">
                    <h3><i class="fa-solid fa-user"></i> Student Information</h3>
                    <div class="grid">
                        <input name="first_name" placeholder="First Name" required>
                        <input name="middle_initial" placeholder="Middle Name">
                        <input name="last_name" placeholder="Last Name" required>
                        <input name="suffix" placeholder="Suffix (Jr, II)">
                        <input type="email" name="email" placeholder="Email" required>
                        <input name="course" placeholder="Course (e.g. BSIT)" required>
                        <input type="number" name="age" placeholder="Age">
                        <input type="date" name="birthday">
                        <input name="phone_number" placeholder="Contact Number">
                        <select name="civil_status">
                            <option value="Single">Single</option>
                            <option value="Married">Married</option>
                        </select>
                        <textarea name="address" placeholder="Complete Home Address" style="grid-column: span 2;"></textarea>
                    </div>
                </div>

                <div class="edu-card">
                    <h3><i class="fa-solid fa-school"></i> Educational Background</h3>
                    <div class="grid">
                        <input name="previous_school" placeholder="Previous School Attended" style="grid-column: span 2;">
                        <input name="previous_grade_level" placeholder="Last Grade Level Completed">
                    </div>
                </div>

                <div class="edu-card">
                    <h3><i class="fa-solid fa-people-roof"></i> Parent / Guardian Details</h3>
                    <label>Mother's Info</label>
                    <div class="grid">
                        <input name="mother_fname" placeholder="First Name">
                        <input name="mother_lname" placeholder="Last Name">
                        <input name="mother_phone" placeholder="Phone Number">
                    </div>
                    <label>Father's Info</label>
                    <div class="grid">
                        <input name="father_fname" placeholder="First Name">
                        <input name="father_lname" placeholder="Last Name">
                        <input name="father_phone" placeholder="Phone Number">
                    </div>
                    <label>Legal Guardian</label>
                    <div class="grid">
                        <input name="guardian_fname" placeholder="First Name">
                        <input name="guardian_lname" placeholder="Last Name">
                        <input name="guardian_phone" placeholder="Phone Number">
                    </div>
                </div>

                <div class="edu-card" style="text-align: center;">
                    <h3><i class="fa-solid fa-file-upload"></i> Requirements</h3>
                    <input type="file" name="documents" style="margin-bottom: 20px;">
                    <button class="edu-btn" type="submit" name="register">
                        <i class="fa-solid fa-paper-plane"></i> Submit Enrollment
                    </button>
                </div>
            </form>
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