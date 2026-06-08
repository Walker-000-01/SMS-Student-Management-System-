<?php
$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $res = $conn->query("SELECT * FROM schedule WHERE id = $id");
    $row = $res->fetch_assoc();
}


if(isset($_POST['update'])){
    $code = $_POST['code'];
    $title = $_POST['subject_title'];
    $credits = $_POST['credits'];
    $section = $_POST['section'];
    $day = $_POST['day'];
    $time = $_POST['time_slot'];
    $room = $_POST['room'];
    $teacher = $_POST['teacher'];

    $sql = "UPDATE schedule SET 
        code='$code', subject_title='$title', credits='$credits',
        section='$section', day='$day', time_slot='$time',
        room='$room', teacher='$teacher'
        WHERE id=$id";

    if($conn->query($sql) === TRUE){
        header("Location: admin.php");
        exit;
    } else {
        echo "Error updating: ".$conn->error;
    }
}
?>

<h2>Edit Schedule</h2>
<form method="POST">
    <label>Code:</label><br>
    <input type="text" name="code" value="<?php echo $row['code']; ?>" required><br>

    <label>Subject Title:</label><br>
    <input type="text" name="subject_title" value="<?php echo $row['subject_title']; ?>" required><br>

    <label>Credits:</label><br>
    <input type="number" name="credits" value="<?php echo $row['credits']; ?>" required><br>

    <label>Section:</label><br>
    <input type="text" name="section" value="<?php echo $row['section']; ?>" required><br>

    <label>Day:</label><br>
    <input type="text" name="day" value="<?php echo $row['day']; ?>" required><br>

    <label>Time Slot:</label><br>
    <input type="text" name="time_slot" value="<?php echo $row['time_slot']; ?>" required><br>

    <label>Room:</label><br>
    <input type="text" name="room" value="<?php echo $row['room']; ?>" required><br>

    <label>Teacher:</label><br>
    <input type="text" name="teacher" value="<?php echo $row['teacher']; ?>" required><br><br>

    <input type="submit" name="update" value="Update Schedule">
</form>
