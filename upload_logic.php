<?php
$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");
session_start();
$user_id = 1; 

if(isset($_POST['submit_upload'])){
    $file = $_FILES['payment_screenshot'];
    $fileName = time() . "_" . $file['name']; 
    $fileTmpName = $file['tmp_name'];
    $fileDestination = 'uploads/' . $fileName;

    if(move_uploaded_file($fileTmpName, $fileDestination)){
        $conn->query("INSERT INTO payments (user_id, screenshot, status) VALUES ('$user_id', '$fileName', 'Pending')");
        header("Location: UserPayments.php?upload=success");
    }
}
?>