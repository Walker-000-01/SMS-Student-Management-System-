<?php
session_start();

// 1. Database Connection (Gamit ang MySQLi)
$db_host = "sql303.infinityfree.com";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 
$db_name = "if0_41426121_school_db";

// Connection logic
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = "";

// 2. Logic for Saving Changes
if (isset($_POST['save_profile'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $civil_status = $_POST['civil_status'];
    $birthday = $_POST['birthday'];
    $new_pass = $_POST['new_password'];
    
    $profile_pic = $_POST['old_profile_pic']; 
    $cover_photo = $_POST['old_cover_photo']; 

    $target_dir = "uploads/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }

    if (!empty($_FILES['profile_pic']['name'])) {
        $profile_pic = $target_dir . time() . "_prof_" . $_FILES['profile_pic']['name'];
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $profile_pic);
    }

    if (!empty($_FILES['cover_photo']['name'])) {
        $cover_photo = $target_dir . time() . "_cover_" . $_FILES['cover_photo']['name'];
        move_uploaded_file($_FILES['cover_photo']['tmp_name'], $cover_photo);
    }

    // Update DB gamit ang bind_param (Mas safe sa SQL Injection)
    $sql = "UPDATE users SET first_name=?, last_name=?, username=?, email=?, contact_number=?, civil_status=?, birthday=?, profile_pic=?, cover_photo=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssi", $first_name, $last_name, $username, $email, $contact, $civil_status, $birthday, $profile_pic, $cover_photo, $user_id);
    $stmt->execute();

    if (!empty($new_pass)) {
        $stmt_pass = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt_pass->bind_param("si", $new_pass, $user_id);
        $stmt_pass->execute();
    }
    $success_msg = "Profile Updated Successfully!";
}

// 3. Fetch User Data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$u = $result->fetch_assoc();

if (!$u) {
    die("User not found.");
}

$full_name = $u['first_name'] . " " . $u['last_name'];
$display_prof = !empty($u['profile_pic']) ? $u['profile_pic'] : 'logo.jfif';
$display_cover = !empty($u['cover_photo']) ? $u['cover_photo'] : ''; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="profile.css">
    <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
    <style>
        .editable-input:read-only { background: rgba(0,0,0,0.05); color: #666; cursor: not-allowed; }
        .btn-save { display: none; background: #2ed573; color: white; padding: 8px 15px; border-radius: 5px; border: none; cursor: pointer; }
        .alert { background: #dff9fb; color: #130f40; padding: 10px; border-radius: 5px; margin-bottom: 15px; border-left: 5px solid #2ed573; }
        
        /* Photo Edit Styles */
        .photo-edit-btn { display: none; position: absolute; background: rgba(0,0,0,0.6); color: white; padding: 5px 10px; border-radius: 50px; font-size: 12px; cursor: pointer; transition: 0.3s; }
        .cover-edit-btn { top: 20px; right: 20px; }
        .prof-edit-btn { bottom: 0; left: 80px; }
        .photo-edit-btn:hover { background: #000; }
        
        .gradient-banner { 
            background: linear-gradient(135deg, #1e2a38 0%, #34495e 100%);
            background-image: url('<?php echo $display_cover; ?>');
            background-size: cover;
            background-position: center;
            position: relative;
        }

         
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
                <img src="<?php echo $display_prof; ?>">
                <span><?php echo htmlspecialchars($full_name); ?></span>
            </a>
        </div>

        <div class="content">
            <div class="profile-card-container">
                <form id="profileForm" method="POST" enctype="multipart/form-data">
                    <div class="gradient-banner">
                        <label for="cover_upload" class="photo-edit-btn cover-edit-btn"><i class="fa-solid fa-camera"></i> Change Cover</label>
                        <input type="file" id="cover_upload" name="cover_photo" style="display:none;" accept="image/*">
                    </div>
                    
                    <div class="profile-inner">
                        <?php if($success_msg) echo "<div class='alert'>$success_msg</div>"; ?>

                        <div class="profile-header-row">
                            <div class="user-meta" style="position:relative;">
                                <img src="<?php echo $display_prof; ?>" class="profile-img">
                                <label for="prof_upload" class="photo-edit-btn prof-edit-btn"><i class="fa-solid fa-camera"></i></label>
                                <input type="file" id="prof_upload" name="profile_pic" style="display:none;" accept="image/*">
                                
                                <div class="user-titles">
                                    <h3><?php echo htmlspecialchars($full_name); ?></h3>
                                    <span><?php echo htmlspecialchars($u['email']); ?></span>
                                </div>
                            </div>
                            <div>
                                <button type="button" class="btn-edit" id="editBtn" onclick="enableEditMode()">Edit Profile</button>
                                <button type="submit" name="save_profile" class="btn-save" id="saveBtn">Save Changes</button>
                            </div>
                        </div>

                        <input type="hidden" name="old_profile_pic" value="<?php echo $u['profile_pic']; ?>">
                        <input type="hidden" name="old_cover_photo" value="<?php echo $u['cover_photo']; ?>">

                        <div class="grid-form">
                            <div class="input-field">
                                <label>First Name</label>
                                <input type="text" name="first_name" class="editable-input" value="<?php echo $u['first_name']; ?>" readonly>
                            </div>
                            <div class="input-field">
                                <label>Last Name</label>
                                <input type="text" name="last_name" class="editable-input" value="<?php echo $u['last_name']; ?>" readonly>
                            </div>
                            <div class="input-field">
                                <label>Username</label>
                                <input type="text" name="username" class="editable-input" value="<?php echo $u['username']; ?>" readonly>
                            </div>
                            <div class="input-field">
                                <label>Email Address</label>
                                <input type="email" name="email" class="editable-input" value="<?php echo $u['email']; ?>" readonly>
                            </div>
                            <div class="input-field">
                                <label>Contact Number</label>
                                <input type="text" name="contact" class="editable-input" value="<?php echo $u['contact_number']; ?>" readonly>
                            </div>
                            <div class="input-field" id="passContainer" style="display:none;">
                                <label>New Password</label>
                                <input type="password" name="new_password" placeholder="Leave blank to keep current">
                            </div>
                            <div class="input-field">
                                <label>Civil Status</label>
                                <select name="civil_status" class="editable-input" disabled>
                                    <option value="Single" <?php echo ($u['civil_status'] == 'Single') ? 'selected':''; ?>>Single</option>
                                    <option value="Married" <?php echo ($u['civil_status'] == 'Married') ? 'selected':''; ?>>Married</option>
                                </select>
                            </div>
                            <div class="input-field">
                                <label>Birthday</label>
                                <input type="date" name="birthday" class="editable-input" value="<?php echo $u['birthday']; ?>" readonly>
                            </div>
                        </div>
                    </div>
                </form> </div>
        </div>
    </div>
</div>

<script>
    function enableEditMode() {
        const inputs = document.querySelectorAll('.editable-input');
        const editBtn = document.getElementById('editBtn');
        const saveBtn = document.getElementById('saveBtn');
        const passCont = document.getElementById('passContainer');
        const photoBtns = document.querySelectorAll('.photo-edit-btn');

        inputs.forEach(input => {
            input.readOnly = false;
            input.disabled = false;
            input.style.background = "#fff";
            input.style.border = "1px solid #ddd";
        });

        photoBtns.forEach(btn => btn.style.display = "block");

        editBtn.style.display = "none";
        saveBtn.style.display = "inline-block";
        passCont.style.display = "block";
    }

    document.getElementById('toggleBtn').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('active');
    });
</script>
</body>
</html>