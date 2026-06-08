<?php
session_start();
// 1. DATABASE CONNECTION
$db_host = "sql303.infinityfree.com";
$db_name = "if0_41426121_school_db";
$db_user = "if0_41426121";
$db_pass = "Mx2PwjkNMcpq3J"; 
$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Admin Info (Assuming ID 1 for now, adjust if using sessions)
$admin_query = $conn->query("SELECT * FROM admins WHERE id = 1");
$u = $admin_query ? $admin_query->fetch_assoc() : null;

$selected_course = isset($_GET['course']) ? mysqli_real_escape_string($conn, $_GET['course']) : 'BSIT'; 

// --- 2. PHP LOGIC HANDLERS ---

// A. BULK ENROLL LOGIC (Isang bagsakang add sa User)
if(isset($_POST['bulk_enroll'])){
    $target_user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $year_level = mysqli_real_escape_string($conn, $_POST['year_level']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);

    $bulk_query = "SELECT s.*, sk.teacher_name, sk.day, sk.time_slot, sk.room 
                   FROM subjects s 
                   LEFT JOIN schedules sk ON s.subject_id = sk.subject_id 
                   WHERE s.course = '$selected_course' AND s.previous_grade_level = '$year_level' AND s.semester = '$semester'";
    
    $res = $conn->query($bulk_query);
    $count = 0;
    if($res->num_rows > 0){
        while($row = $res->fetch_assoc()){
            $code = $row['subject_code'];
            $check = $conn->query("SELECT id FROM schedule WHERE user_id = '$target_user_id' AND code = '$code'");
            if($check->num_rows == 0){
                $t = $row['teacher_name'] ?? 'TBA';
                $d = $row['day'] ?? 'TBA';
                $tm = $row['time_slot'] ?? 'TBA';
                $rm = $row['room'] ?? 'TBA';
                $conn->query("INSERT INTO schedule (user_id, code, subject_title, credits, section, day, time_slot, room, teacher) 
                             VALUES ('$target_user_id', '$code', '{$row['subject_title']}', '{$row['units']}', 'A', '$d', '$tm', '$rm', '$t')");
                $count++;
            }
        }
        echo "<script>alert('Successfully enrolled $count subjects!'); window.location.href='SubjectManagement.php?course=$selected_course';</script>";
    }
}

// B. BULK DROP LOGIC (Isang bagsakang delete kay User)
if(isset($_POST['bulk_delete'])){
    $target_user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $year_level = mysqli_real_escape_string($conn, $_POST['year_level']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);

    $find_subs = $conn->query("SELECT subject_code FROM subjects WHERE course = '$selected_course' AND previous_grade_level = '$year_level' AND semester = '$semester'");
    $codes = [];
    while($f = $find_subs->fetch_assoc()) { $codes[] = "'".$f['subject_code']."'"; }

    if(!empty($codes)){
        $code_list = implode(",", $codes);
        $conn->query("DELETE FROM schedule WHERE user_id = '$target_user_id' AND code IN ($code_list)");
        echo "<script>alert('Subjects dropped successfully!'); window.location.href='SubjectManagement.php?course=$selected_course';</script>";
    }
}

// C. SAVE/UPDATE SUBJECT LOGIC
if(isset($_POST['save_subject'])){
    $code = mysqli_real_escape_string($conn, $_POST['subject_code']);
    $title = mysqli_real_escape_string($conn, $_POST['subject_title']);
    $units = mysqli_real_escape_string($conn, $_POST['units']);
    $level = mysqli_real_escape_string($conn, $_POST['previous_grade_level']);
    $sem = mysqli_real_escape_string($conn, $_POST['semester']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);

    if(!empty($_POST['subject_id'])){
        $id = $_POST['subject_id'];
        $sql = "UPDATE subjects SET subject_code='$code', subject_title='$title', units='$units', previous_grade_level='$level', semester='$sem', course='$course' WHERE subject_id='$id'";
    } else {
        $sql = "INSERT INTO subjects (subject_code, subject_title, units, previous_grade_level, semester, course) VALUES ('$code', '$title', '$units', '$level', '$sem', '$course')";
    }
    $conn->query($sql);
    header("Location: SubjectManagement.php?course=$course"); exit();
}

// D. SAVE SCHEDULE LOGIC (Teacher/Time/Room)
if(isset($_POST['save_schedule'])){
    $sub_id = mysqli_real_escape_string($conn, $_POST['subject_id']);
    $teacher = mysqli_real_escape_string($conn, $_POST['teacher']);
    $day = mysqli_real_escape_string($conn, $_POST['day']);
    $time = mysqli_real_escape_string($conn, $_POST['time']);
    $room = mysqli_real_escape_string($conn, $_POST['room']);

    $check_sched = $conn->query("SELECT schedule_id FROM schedules WHERE subject_id = '$sub_id'");
    if($check_sched->num_rows > 0){
        $sql = "UPDATE schedules SET teacher_name='$teacher', day='$day', time_slot='$time', room='$room' WHERE subject_id='$sub_id'";
    } else {
        $sql = "INSERT INTO schedules (subject_id, teacher_name, day, time_slot, room) VALUES ('$sub_id', '$teacher', '$day', '$time', '$room')";
    }
    $conn->query($sql);
    header("Location: SubjectManagement.php?course=$selected_course"); exit();
}

// E. DELETE SUBJECT FROM MASTERLIST
if(isset($_GET['delete'])){
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $conn->query("DELETE FROM subjects WHERE subject_id = '$id'");
    header("Location: SubjectManagement.php?course=$selected_course"); exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Masterlist | Nexus Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="flex.css?v=<?php echo time(); ?>">
    <style>
        :root { --primary: #2c7be5; --dark: #0f172a; --gold: #fbbf24; --danger: #ef4444; }
        .enroll-card { background: #f8fafc; border: 1px dashed var(--primary); border-radius: 12px; padding: 20px; margin-bottom: 25px; display: flex; gap: 15px; align-items: flex-end; }
        .enroll-card select { padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; flex: 1; }
        .btn-submit { background: var(--primary); color: white; padding: 11px 20px; border-radius: 8px; border: none; cursor: pointer; font-weight: 700; transition: 0.3s; }
        .btn-submit:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-outline { background: #fff; border: 1px solid #cbd5e1; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 700; }
        .year-section { margin-bottom: 30px; border-radius: 12px; border: 1px solid #e2e8f0; background: #fff; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .year-header { background: var(--dark); color: var(--gold); padding: 15px 20px; font-weight: 800; display: flex; align-items: center; gap: 10px; font-size: 1.1rem; }
        .sem-header { color: var(--primary); font-weight: 700; margin: 25px 0 10px 0; border-left: 4px solid var(--primary); padding-left: 10px; }
        .time-badge { background: #fef3c7; color: #92400e; padding: 3px 10px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th { background: #f8fafc; color: #64748b; text-align: left; padding: 12px; border-bottom: 2px solid #edf2f7; }
        .data-table td { padding: 15px 12px; border-bottom: 1px solid #edf2f7; }
        .modal { display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.6); backdrop-filter: blur(3px); }
        .modal-content { background:#fff; width:450px; margin:5% auto; padding:30px; border-radius:16px; position: relative; }
        label { display: block; margin-bottom: 5px; font-weight: 700; color: #475569; font-size: 0.9rem; }
        input, select { width: 100%; padding: 12px; margin-bottom: 15px; border-radius: 8px; border: 1px solid #ddd; font-family: inherit; }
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
             <li><a href="announcement.php"><span class="icon"><i class="fa-solid fa-chart-line"></i></span><span class="text">Announcement</span></a></li>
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
             
                <span><?= htmlspecialchars(($u['first_name'] ?? 'Admin')) ?></span>
            </div>
        </div>

        <div class="content" style="padding: 30px;">
            <div class="content-header" style="display:flex; justify-content: space-between; align-items:center; margin-bottom:20px;">
                <h2 style="color:var(--dark);">Subject & Enrollment Masterlist</h2>
                <div style="display:flex; gap:10px;">
                    <button class="btn-outline" onclick="document.getElementById('schedModal').style.display='block'"><i class="fa-solid fa-clock"></i> Assign Sched</button>
                    <button class="btn-submit" onclick="openSubjectModal()"><i class="fa-solid fa-plus"></i> New Subject</button>
                </div>
            </div>

            <form method="POST" class="enroll-card">
                <div style="flex:2;">
                    <label>STUDENT NAME</label>
                    <select name="user_id" required>
                        <option value="">-- Choose Student --</option>
                        <?php 
                        $students = $conn->query("SELECT id, first_name, last_name FROM users ORDER BY last_name ASC");
                        while($st = $students->fetch_assoc()) echo "<option value='{$st['id']}'>{$st['last_name']}, {$st['first_name']}</option>";
                        ?>
                    </select>
                </div>
                <div>
                    <label>YEAR LEVEL</label>
                    <select name="year_level" required>
                        <option>1st Year</option><option>2nd Year</option><option>3rd Year</option><option>4th Year</option>
                    </select>
                </div>
                <div>
                    <label>SEMESTER</label>
                    <select name="semester" required>
                        <option>1st Semester</option><option>2nd Semester</option>
                    </select>
                </div>
                <div style="display:flex; gap:8px;">
                    <button type="submit" name="bulk_enroll" class="btn-submit" style="background:#10b981;" title="Add all subjects to student">Bulk Enroll</button>
                    <button type="submit" name="bulk_delete" class="btn-submit" style="background:var(--danger);" onclick="return confirm('Remove these subjects from student?')" title="Drop all subjects from student">Bulk Drop</button>
                </div>
            </form>

            <div class="course-tabs" style="display:flex; gap:10px; margin-bottom:25px;">
                <?php foreach(['BSIT', 'BSCS', 'BSCE'] as $c): ?>
                    <a href="?course=<?= $c ?>" style="text-decoration:none; padding:12px 30px; border-radius:10px; font-weight:700; transition:0.3s; <?= $selected_course==$c ? 'background:var(--primary); color:#fff; box-shadow: 0 4px 10px rgba(44, 123, 229, 0.3);' : 'background:#e2e8f0; color:#64748b;' ?>"><?= $c ?></a>
                <?php endforeach; ?>
            </div>

            <?php 
            $years = ['1st Year', '2nd Year', '3rd Year', '4th Year'];
            $semesters = ['1st Semester', '2nd Semester'];

            foreach($years as $year): 
                $check_year = $conn->query("SELECT subject_id FROM subjects WHERE course = '$selected_course' AND previous_grade_level = '$year' LIMIT 1");
                if($check_year && $check_year->num_rows > 0):
            ?>
                <div class="year-section">
                    <div class="year-header"><i class="fa-solid fa-graduation-cap"></i> <?= $year ?> Curriculum</div>
                    <div style="padding: 0 20px 20px 20px;">
                        <?php foreach($semesters as $sem): 
                            $sql = "SELECT s.*, sk.teacher_name, sk.day, sk.time_slot, sk.room 
                                    FROM subjects s 
                                    LEFT JOIN schedules sk ON s.subject_id = sk.subject_id 
                                    WHERE s.course = '$selected_course' AND s.previous_grade_level = '$year' AND s.semester = '$sem' 
                                    ORDER BY s.subject_code ASC";
                            $res = $conn->query($sql);
                        ?>
                            <div class="sem-header"><?= $sem ?></div>
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Subject Detail</th>
                                        <th>Instructor</th>
                                        <th>Schedule & Room</th>
                                        <th style="text-align:center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($res && $res->num_rows > 0): while($row = $res->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <div style="font-weight:800; color:var(--primary);"><?= $row['subject_code'] ?></div>
                                                <div style="font-size:0.85rem; color:#64748b;"><?= $row['subject_title'] ?> (<?= $row['units'] ?> Units)</div>
                                            </td>
                                            <td><?= $row['teacher_name'] ?? '<span style="color:#cbd5e1; font-style:italic;">TBA</span>' ?></td>
                                            <td>
                                                <?php if($row['time_slot']): ?>
                                                    <div class="time-badge"><?= $row['day'] ?> | <?= $row['time_slot'] ?></div>
                                                    <div style="font-size:0.75rem; color:#94a3b8; margin-top:4px;"><i class="fa-solid fa-location-dot"></i> <?= $row['room'] ?></div>
                                                <?php else: ?>
                                                    <span style="color:#cbd5e1;">Not set</span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align:center;">
                                                <a href="javascript:void(0)" onclick='openEditModal(<?= json_encode($row) ?>)' style="color:var(--primary); font-size:1.1rem; margin-right:15px;"><i class="fa-solid fa-pen-to-square"></i></a>
                                                <a href="?course=<?= $selected_course ?>&delete=<?= $row['subject_id'] ?>" style="color:var(--danger); font-size:1.1rem;" onclick="return confirm('Delete subject from curriculum?')"><i class="fa-solid fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endwhile; else: ?>
                                        <tr><td colspan="4" style="text-align:center; color:#cbd5e1; padding:20px;">No subjects for this semester.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; endforeach; ?>
        </div>
    </div>
</div>

<div id="schedModal" class="modal">
    <div class="modal-content">
        <h3><i class="fa-solid fa-clock" style="color:var(--primary);"></i> Assign Schedule</h3>
        <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
        <form method="POST">
            <label>Select Subject</label>
            <select name="subject_id" required>
                <?php 
                $subs = $conn->query("SELECT * FROM subjects WHERE course = '$selected_course' ORDER BY subject_code ASC");
                while($s = $subs->fetch_assoc()) echo "<option value='{$s['subject_id']}'>{$s['subject_code']} - {$s['subject_title']}</option>";
                ?>
            </select>
            <label>Instructor Name</label>
            <input type="text" name="teacher" placeholder="e.g. Juan Dela Cruz" required>
            <div style="display:flex; gap:10px;">
                <div style="flex:1;"><label>Day (e.g. M-W)</label><input type="text" name="day" required></div>
                <div style="flex:2;"><label>Time (e.g. 1PM-4PM)</label><input type="text" name="time" required></div>
            </div>
            <label>Room / Venue</label>
            <input type="text" name="room" placeholder="Lab 101" required>
            <button type="submit" name="save_schedule" class="btn-submit" style="width:100%; margin-top:10px;">Save Schedule</button>
            <button type="button" class="btn-outline" style="width:100%; margin-top:10px;" onclick="document.getElementById('schedModal').style.display='none'">Cancel</button>
        </form>
    </div>
</div>

<div id="subjectModal" class="modal">
    <div class="modal-content">
        <h3 id="modalTitle">New Subject</h3>
        <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
        <form method="POST">
            <input type="hidden" name="subject_id" id="edit_id">
            <input type="hidden" name="course" id="edit_course" value="<?= $selected_course ?>">
            <label>Subject Code</label>
            <input type="text" name="subject_code" id="edit_code" required>
            <label>Subject Title</label>
            <input type="text" name="subject_title" id="edit_title" required>
            <label>Units / Credits</label>
            <input type="number" name="units" id="edit_units" required>
            <label>Year Level</label>
            <select name="previous_grade_level" id="edit_level">
                <option>1st Year</option><option>2nd Year</option><option>3rd Year</option><option>4th Year</option>
            </select>
            <label>Semester</label>
            <select name="semester" id="edit_sem">
                <option>1st Semester</option><option>2nd Semester</option>
            </select>
            <button type="submit" name="save_subject" class="btn-submit" style="width:100%; margin-top:10px;">Save Changes</button>
            <button type="button" class="btn-outline" style="width:100%; margin-top:10px;" onclick="document.getElementById('subjectModal').style.display='none'">Cancel</button>
        </form>
    </div>
</div>

<script>
    // Sidebar Toggle
    document.getElementById('toggleBtn').onclick = function() { 
        document.getElementById('sidebar').classList.toggle('active'); 
    };

    // Modal Controllers
    function openSubjectModal() {
        document.getElementById('modalTitle').innerText = "Add New Subject";
        document.getElementById('edit_id').value = "";
        document.getElementById('edit_code').value = "";
        document.getElementById('edit_title').value = "";
        document.getElementById('edit_units').value = "";
        document.getElementById('subjectModal').style.display = 'block';
    }

    function openEditModal(data) {
        document.getElementById('modalTitle').innerText = "Edit Subject Detail";
        document.getElementById('edit_id').value = data.subject_id;
        document.getElementById('edit_code').value = data.subject_code;
        document.getElementById('edit_title').value = data.subject_title;
        document.getElementById('edit_units').value = data.units;
        document.getElementById('edit_level').value = data.previous_grade_level;
        document.getElementById('edit_sem').value = data.semester;
        document.getElementById('subjectModal').style.display = 'block';
    }

    // Close modal pag clinick sa labas
    window.onclick = function(event) {
        if (event.target.className === 'modal') {
            event.target.style.display = 'none';
        }
    }
</script>
</body>
</html>