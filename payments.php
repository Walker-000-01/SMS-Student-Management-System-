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

// --- START OF PAYMENT & LEDGER LOGIC ---

// UPDATE PAYMENT STATUS (Verify/Reject)
if (isset($_POST['update_payment_status'])) {
    $p_id = $_POST['payment_id'];
    $status = $_POST['status_action'];
    $conn->query("UPDATE payments SET status = '$status' WHERE id = $p_id");
    header("Location: " . $_SERVER['PHP_SELF'] . "?filter_user=" . ($_GET['filter_user'] ?? ''));
    exit();
}

// DELETE PHOTO & RECORD 
if (isset($_POST['delete_photo'])) {
    $p_id = $_POST['payment_id'];
    $res = $conn->query("SELECT screenshot FROM payments WHERE id = $p_id");
    $file_data = $res->fetch_assoc();
    if ($file_data) {
        $path = "uploads/" . $file_data['screenshot'];
        if (file_exists($path)) { unlink($path); }
    }
    $conn->query("DELETE FROM payments WHERE id = $p_id");
    header("Location: " . $_SERVER['PHP_SELF'] . "?filter_user=" . ($_GET['filter_user'] ?? ''));
    exit();
}

// ADD BALANCE (Quick Add)
if (isset($_POST['add_balance'])) {
    $u_id = $_POST['user_id'];
    $type = $_POST['fee_type'];
    $amt = ($type == "Tuition") ? ($_POST['units'] * 500) : $_POST['amount'];
    $conn->query("INSERT INTO student_ledger (user_id, fee_type, amount, paid_amount, status, billing_date) VALUES ('$u_id', '$type', '$amt', 0, 'Unpaid', NOW())");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// PROCESS PAYMENT (Manual Deduction)
if (isset($_POST['process_payment'])) {
    $l_id = $_POST['ledger_id'];
    $pay = $_POST['pay_amount'];
    $conn->query("UPDATE student_ledger SET paid_amount = paid_amount + $pay WHERE id = $l_id");
    $conn->query("UPDATE student_ledger SET status = 'Paid' WHERE id = $l_id AND paid_amount >= amount");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// DELETE LEDGER RECORD 
if (isset($_POST['delete_ledger'])) {
    $l_id = $_POST['ledger_id'];
    $conn->query("DELETE FROM student_ledger WHERE id = $l_id");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$selected_user = $_GET['filter_user'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management | Nexus Academy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <style>
        .card { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px; }
        h3 { margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; display: flex; align-items: center; gap: 10px; color: #1e2a38; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #555; font-size: 13px; }
        .receipt-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; margin-top: 15px; }
        .receipt-card { position: relative; border: 1px solid #ddd; padding: 10px; border-radius: 8px; background: #fafafa; text-align: center; }
        .receipt-card img { width: 100%; height: 140px; object-fit: cover; border-radius: 5px; cursor: zoom-in; }
        input, select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn { border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; color: #fff; transition: 0.2s; font-weight: 600; }
        .btn-blue { background: #3498db; }
        .btn-green { background: #2ecc71; }
        .btn-red { background: #e74c3c; }
        .btn-delete-photo { position: absolute; top: 5px; right: 5px; background: rgba(231, 76, 60, 0.9); border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; }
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
                <h3><i class="fa-solid fa-plus-circle" style="color:#3498db;"></i> Quick Add Balance</h3>
                <form method="POST" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <select name="user_id" required>
                        <option value="">Select Student</option>
                        <?php 
                        $users = $conn->query("SELECT id, first_name, last_name FROM users"); 
                        while($u_list = $users->fetch_assoc()) {
                            echo "<option value='".$u_list['id']."'>".$u_list['first_name']." ".$u_list['last_name']."</option>";
                        }
                        ?>
                    </select>
                    <select name="fee_type" onchange="const isTuit = (this.value=='Tuition'); document.getElementById('u_box').style.display = isTuit ? 'block' : 'none'; document.getElementById('a_box').style.display = isTuit ? 'none' : 'block';">
                        <option value="Tuition">Tuition (₱500/unit)</option>
                        <option value="Miscellaneous Fee">Miscellaneous Fee</option>
                        <option value="Book Fee">Book Fee</option>
                    </select>
                    <div id="u_box"><input type="number" name="units" placeholder="Units"></div>
                    <div id="a_box" style="display:none;"><input type="number" name="amount" placeholder="Amount (₱)"></div>
                    <button type="submit" name="add_balance" class="btn btn-blue">Add Record</button>
                </form>
            </div>

            <div class="card">
                <h3><i class="fa-solid fa-receipt" style="color:#f1c40f;"></i> Payment Submissions</h3>
                <form method="GET" style="margin-bottom: 20px;">
                    <select name="filter_user" onchange="this.form.submit()">
                        <option value="">-- All Students --</option>
                        <?php 
                        $users = $conn->query("SELECT id, first_name, last_name FROM users"); 
                        while($u_list = $users->fetch_assoc()): ?>
                            <option value="<?= $u_list['id'] ?>" <?= ($selected_user == $u_list['id']) ? 'selected' : '' ?>><?= $u_list['first_name']." ".$u_list['last_name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </form>

                <div class="receipt-grid">
                    <?php 
                    $q = ($selected_user != "") ? "WHERE user_id = '$selected_user'" : "";
                    $receipts = $conn->query("SELECT * FROM payments $q ORDER BY date_uploaded DESC");
                    if($receipts->num_rows > 0): while($r = $receipts->fetch_assoc()): ?>
                        <div class="receipt-card">
                            <form method="POST" onsubmit="return confirm('Remove this photo?');">
                                <input type="hidden" name="payment_id" value="<?= $r['id'] ?>">
                                <button type="submit" name="delete_photo" class="btn btn-delete-photo"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            <a href="uploads/<?= $r['screenshot'] ?>" target="_blank"><img src="uploads/<?= $r['screenshot'] ?>"></a>
                            <div style="margin-top:8px;">
                                <span style="font-size:0.8rem; font-weight:bold; color:<?= ($r['status']=='Verified') ? '#2ecc71' : (($r['status']=='Rejected') ? '#e74c3c' : '#f1c40f') ?>;"><?= strtoupper($r['status']) ?></span>
                                <?php if($r['status'] == 'Pending'): ?>
                                <form method="POST" style="display:flex; gap:3px; margin-top:5px;">
                                    <input type="hidden" name="payment_id" value="<?= $r['id'] ?>">
                                    <button type="submit" name="update_payment_status" onclick="this.form.status_action.value='Verified'" class="btn btn-green" style="flex:1; font-size:0.7rem;">Verify</button>
                                    <button type="submit" name="update_payment_status" onclick="this.form.status_action.value='Rejected'" class="btn btn-red" style="flex:1; font-size:0.7rem;">Reject</button>
                                    <input type="hidden" name="status_action" value="">
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; else: echo "<p style='color:#888;'>No uploads found.</p>"; endif; ?>
                </div>
            </div>

            <div class="card">
                <h3><i class="fa-solid fa-table-list" style="color:#2ecc71;"></i> Student Ledger</h3>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Fee Type</th>
                                <th>Total</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th style="width: 200px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $ledger = $conn->query("SELECT student_ledger.*, users.first_name, users.last_name FROM student_ledger JOIN users ON student_ledger.user_id = users.id ORDER BY id DESC");
                            while($row = $ledger->fetch_assoc()): 
                                $bal = $row['amount'] - $row['paid_amount'];
                            ?>
                            <tr>
                                <td><?= $row['first_name'] . " " . $row['last_name'] ?></td>
                                <td><?= $row['fee_type'] ?></td>
                                <td>₱<?= number_format($row['amount'], 2) ?></td>
                                <td>₱<?= number_format($row['paid_amount'], 2) ?></td>
                                <td style="color:<?= ($bal <= 0) ? '#2ecc71' : '#e74c3c' ?>; font-weight:bold;">₱<?= number_format($bal, 2) ?></td>
                                <td style="display:flex; gap:5px;">
                                    <form method="POST" style="display:flex; gap:3px;">
                                        <input type="hidden" name="ledger_id" value="<?= $row['id'] ?>">
                                        <input type="number" name="pay_amount" placeholder="Pay" required style="width:60px;">
                                        <button type="submit" name="process_payment" class="btn btn-green" title="Deduct Amount"><i class="fa-solid fa-minus"></i></button>
                                    </form>
                                    <form method="POST" onsubmit="return confirm('Delete this record?');">
                                        <input type="hidden" name="ledger_id" value="<?= $row['id'] ?>">
                                        <button type="submit" name="delete_ledger" class="btn btn-red" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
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