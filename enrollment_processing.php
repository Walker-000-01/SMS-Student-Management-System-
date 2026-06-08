<?php
// Inalis ang session_start()

// 1. DATABASE CONNECTION (Standalone)
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 

$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");
if($conn->connect_error) die("Connection failed: " . $conn->connect_error);

/**
 * SESSION GUARD REMOVED
 * Inalis na ang logic na nag-checheck kung admin o kung naka-login.
 **/

// Nag-set ng default ID para sa Admin account (halimbawa: ID 1) 
// para gumana pa rin ang pag-display ng profile picture at pangalan sa Topbar.
$user_id = 1; 

// Kunin ang info ng ADMIN para sa Topbar
$user_query = $conn->query("SELECT * FROM admins WHERE id = '$user_id'");
$u = $user_query->fetch_assoc();

// 2. UPDATE STATUS LOGIC (Kung gagamit ng mabilisang button)
if (isset($_POST['quick_update'])) {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);

    $query = "UPDATE students SET status = '$new_status' WHERE student_id = '$student_id'";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Application $new_status successfully!'); window.location.href='online_enrollment.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Processing | Nexus Academy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
   <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
   <style>
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; text-transform: uppercase; }
        .status-badge.pending { background: #fff4e5; color: #ff9800; }
        
        /* Modal Styles */
        .modal-overlay { display:none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); align-items: center; justify-content: center; }
        .modal-content { background: white; width: 90%; max-width: 800px; border-radius: 15px; padding: 30px; position: relative; max-height: 90vh; overflow-y: auto; color: #333; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-top: 20px; text-align: left; }
        
        /* Buttons */
        .btn-process { background: #2c7be5; color: white !important; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold; }
        .btn-view { cursor:pointer; background:#f0f2f5; border:none; padding:8px 12px; border-radius:6px; transition: 0.3s; font-size: 12px; }
        .btn-view:hover { background: #e2e4e7; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #f0f2f5; color: #666; font-size: 13px; }
        td { padding: 15px; border-bottom: 1px solid #f0f2f5; vertical-align: middle; }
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
                <?php $pic = !empty($u['profile_pic']) ? "../".$u['profile_pic'] : 'https://via.placeholder.com/40'; ?>
                
                <span><?= htmlspecialchars(($u['first_name'] ?? 'Admin') . " " . ($u['last_name'] ?? '')) ?></span>
            </div>
        </div>

        <div class="content" style="padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <div>
                    <h1 style="color: #1e2a38; font-size: 24px;"><i class="fa-solid fa-users-gear"></i> Enrollment Queue</h1>
                    <p style="color: #666;">Review and process student applications</p>
                </div>
                <div style="background: white; padding: 10px 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center;">
                    <span style="color: #888; font-size: 12px;">PENDING</span>
                    <h2 style="margin: 0; color: #2c7be5;">
                        <?php 
                        $count = $conn->query("SELECT COUNT(*) as total FROM students WHERE status = 'Pending'")->fetch_assoc();
                        echo $count['total'];
                        ?>
                    </h2>
                </div>
            </div>

            <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
                <table>
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Course</th>
                            <th>Date Applied</th>
                            <th>Status</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM students WHERE status = 'Pending' ORDER BY student_id DESC");
                        if($res->num_rows > 0) {
                            while($row = $res->fetch_assoc()) {
                        ?>
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: #333;"><?= $row['first_name']." ".$row['last_name'] ?></div>
                                <div style="font-size: 11px; color: #999;"><?= $row['email'] ?></div>
                            </td>
                            <td style="font-size: 14px;"><?= $row['course'] ?></td>
                            <td style="font-size: 13px; color: #666;"><?= $row['date_registered'] ?></td>
                            <td><span class="status-badge pending">Pending</span></td>
                            <td style="text-align: right;">
                                <button type="button" class="btn-view" 
                                    onclick='openStudentModal(<?= json_encode($row); ?>)'>
                                    <i class="fa-solid fa-eye"></i> View
                                </button>
                                <a href="process_student.php?id=<?= $row['student_id'] ?>" class="btn-process">Process</a>
                            </td>
                        </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; padding: 50px; color: #999;'>🎉 All caught up! No pending applications.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="studentModal" class="modal-overlay">
    <div class="modal-content">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px;">
            <h2 id="modalName" style="color: #2c7be5; margin: 0;"></h2>
            <span onclick="closeModal()" style="font-size: 30px; cursor: pointer; color: #999;">&times;</span>
        </div>

        <div class="grid-3">
            <div>
                <h4 style="border-left: 3px solid #2c7be5; padding-left: 10px; margin-bottom: 10px; font-size: 14px; color: #1e2a38;">Contact Information</h4>
                <p style="font-size: 13px; margin: 5px 0;"><strong>Email:</strong> <br><span id="mEmail" style="color:#666;"></span></p>
                <p style="font-size: 13px; margin: 5px 0;"><strong>Phone:</strong> <br><span id="mPhone" style="color:#666;"></span></p>
                <p style="font-size: 13px; margin: 5px 0;"><strong>Address:</strong> <br><span id="mAddress" style="color:#666;"></span></p>
            </div>
            <div>
                <h4 style="border-left: 3px solid #2c7be5; padding-left: 10px; margin-bottom: 10px; font-size: 14px; color: #1e2a38;">Academic Details</h4>
                <p style="font-size: 13px; margin: 5px 0;"><strong>Course:</strong> <br><span id="mCourse" style="color:#666;"></span></p>
                <p style="font-size: 13px; margin: 5px 0;"><strong>Prev. School:</strong> <br><span id="mPrevSch" style="color:#666;"></span></p>
                <p style="font-size: 13px; margin: 5px 0;"><strong>Level:</strong> <br><span id="mPrevLvl" style="color:#666;"></span></p>
            </div>
            <div>
                <h4 style="border-left: 3px solid #2c7be5; padding-left: 10px; margin-bottom: 10px; font-size: 14px; color: #1e2a38;">Submission</h4>
                <div id="mDocs" style="margin-top: 10px;"></div>
                <p style="margin-top:15px; font-size:11px; color:#aaa;">Applied on: <span id="mDate"></span></p>
            </div>
        </div>

        <div style="margin-top: 30px; text-align: right; border-top: 1px solid #eee; pt: 15px;">
            <button onclick="closeModal()" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #ddd; background: white; cursor: pointer; font-weight: bold;">Close Preview</button>
            <a id="modalProcessBtn" href="#" style="background: #2c7be5; color: white; padding: 11px 20px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: bold; margin-left: 10px;">Start Processing</a>
        </div>
    </div>
</div>

<script>
// Sidebar Toggle
document.getElementById('toggleBtn').onclick = function() {
    document.getElementById('sidebar').classList.toggle('active');
};

// Modal Logic
function openStudentModal(data) {
    document.getElementById('studentModal').style.display = 'flex';
    document.getElementById('modalName').innerText = data.first_name + ' ' + data.last_name;
    document.getElementById('mEmail').innerText = data.email;
    document.getElementById('mPhone').innerText = data.phone_number; 
    document.getElementById('mAddress').innerText = data.address;
    document.getElementById('mCourse').innerText = data.course;
    document.getElementById('mPrevSch').innerText = data.previous_school || "N/A";
    document.getElementById('mPrevLvl').innerText = data.previous_grade_level || "N/A";
    document.getElementById('mDate').innerText = data.date_registered;
    document.getElementById('modalProcessBtn').href = "process_student.php?id=" + data.student_id;

    if(data.documents) {
        document.getElementById('mDocs').innerHTML = `
            <a href="../uploads/${data.documents}" target="_blank" style="display:inline-block; padding:12px; background:#eef2f7; color:#2c7be5; text-decoration:none; border-radius:8px; border: 1px solid #2c7be5; font-weight: bold; font-size: 12px; width: 100%; text-align: center;">
                <i class="fa-solid fa-file-pdf"></i> View Submitted File
            </a>`;
    } else {
        document.getElementById('mDocs').innerHTML = "<span style='color:red; font-size:12px;'>No document attached.</span>";
    }
}

function closeModal() {
    document.getElementById('studentModal').style.display = 'none';
}

window.onclick = function(event) {
    if (event.target == document.getElementById('studentModal')) {
        closeModal();
    }
}
</script>

</body>
</html>