<?php
$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);


 
if(isset($_POST['submit'])){
    $user_id = $_POST['user_id'];
    $code = $_POST['code'];
    $title = $_POST['subject_title'];
    $credits = $_POST['credits'];
    $section = $_POST['section'];
    $day = $_POST['day'];
    $time = $_POST['time_slot'];
    $room = $_POST['room'];
    $teacher = $_POST['teacher'];

    $sql = "INSERT INTO schedule (user_id, code, subject_title, credits, section, day, time_slot, room, teacher) 
            VALUES ('$user_id','$code','$title','$credits','$section','$day','$time','$room','$teacher')";

    if($conn->query($sql) === TRUE){
        header("Location: admin.php?user_id=$user_id");
        exit;
    } else {
        echo "Error: ".$conn->error;
    }
}
?>
