<?php
$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM schedule WHERE id = $id";
    if($conn->query($sql) === TRUE){
        header("Location: admin.php"); // balik sa admin page
        exit;
    } else {
        echo "Error deleting: ".$conn->error;
    }
}
?>
