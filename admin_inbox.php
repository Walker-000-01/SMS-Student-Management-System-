<?php
$conn = new mysqli("localhost", "root", "", "school_db");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// ANNOUNCEMENT 
if (isset($_POST['post_announcement'])) {
    $title = $_POST['ann_title'];
    $file = $_FILES['ann_img'];
    
    $file_name = time() . "_" . basename($file['name']);
    $target_path = "uploads/" . $file_name;

    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        $conn->query("INSERT INTO announcements (title, image_path) VALUES ('$title', '$file_name')");
        echo "<script>alert('Announcement Posted!'); window.location.href='admin_inbox.php';</script>";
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
    header("Location: admin_inbox.php");
}

// UPDATE PAYMENT STATUS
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

// ADD BALANCE 
if (isset($_POST['add_balance'])) {
    $u_id = $_POST['user_id'];
    $type = $_POST['fee_type'];
    $amt = ($type == "Tuition") ? ($_POST['units'] * 500) : $_POST['amount'];
    $conn->query("INSERT INTO student_ledger (user_id, fee_type, amount, paid_amount, status, billing_date) VALUES ('$u_id', '$type', '$amt', 0, 'Unpaid', NOW())");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// PROCESS PAYMENT 
if (isset($_POST['process_payment'])) {
    $l_id = $_POST['ledger_id'];
    $pay = $_POST['pay_amount'];
    $conn->query("UPDATE student_ledger SET paid_amount = paid_amount + $pay WHERE id = $l_id");
    $conn->query("UPDATE student_ledger SET status = 'Paid' WHERE id = $l_id AND paid_amount >= amount");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// DELETE BALANCE RECORD 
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
    <title>Admin - Full Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; padding: 20px; color: #333; }
        .container { max-width: 1100px; margin: auto; }
        .card { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 25px; }
        h3 { margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; display: flex; align-items: center; gap: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; color: #555; }
        .receipt-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; margin-top: 15px; }
        .receipt-card { position: relative; border: 1px solid #ddd; padding: 10px; border-radius: 8px; background: #fafafa; text-align: center; }
        .receipt-card img { width: 100%; height: 140px; object-fit: cover; border-radius: 5px; cursor: zoom-in; }
        input, select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn { border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; color: #fff; transition: 0.2s; }
        .btn-blue { background: #3498db; }
        .btn-green { background: #2ecc71; }
        .btn-red { background: #e74c3c; }
        .btn-delete-photo { position: absolute; top: 5px; right: 5px; background: rgba(231, 76, 60, 0.9); border-radius: 50%; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="container">

<div class="card" style="margin-top: 20px;">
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
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; margin-top: 10px;">
        <?php 
        $ann_list = $conn->query("SELECT * FROM announcements ORDER BY id DESC");
        while($a = $ann_list->fetch_assoc()): ?>
            <div style="position: relative; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">
                <img src="uploads/<?= $a['image_path'] ?>" style="width: 100%; height: 100px; object-fit: cover;">
                <div style="padding: 5px; font-size: 0.75rem; background: #fff;">
                    <p style="margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= $a['title'] ?></p>
                    <a href="?delete_ann=<?= $a['id'] ?>" onclick="return confirm('Delete this post?')" style="color: red; text-decoration: none; font-weight: bold;">[Delete]</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

    <div class="card">
        <h3><i class="fa-solid fa-plus-circle" style="color:#3498db;"></i> Quick Add Balance</h3>
        <form method="POST" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <select name="user_id" required>
                <option value="">Select Student</option>
                <?php 
                $users = $conn->query("SELECT id, first_name, last_name FROM users"); 
                while($u = $users->fetch_assoc()) {
                    echo "<option value='".$u['id']."'>".$u['first_name']." ".$u['last_name']."</option>";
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
                while($u = $users->fetch_assoc()): ?>
                    <option value="<?= $u['id'] ?>" <?= ($selected_user == $u['id']) ? 'selected' : '' ?>><?= $u['first_name']." ".$u['last_name'] ?></option>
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
                            <button type="submit" name="process_payment" class="btn btn-green" title="Deduct"><i class="fa-solid fa-minus"></i></button>
                        </form>
                        <form method="POST" onsubmit="return confirm('Delete this balance record?');">
                            <input type="hidden" name="ledger_id" value="<?= $row['id'] ?>">
                            <button type="submit" name="delete_ledger" class="btn btn-red" title="Delete Record"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>