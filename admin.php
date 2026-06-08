<?php

$conn = new mysqli("sql303.infinityfree.com","if0_41426121","Mx2PwjkNMcpq3J","if0_41426121_school_db");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

$user_result = $conn->query("SELECT * FROM users");


$selected_user_id = isset($_GET['user_id']) ? $_GET['user_id'] : 0;


$schedules = [];
if($selected_user_id){
    $sql = "SELECT * FROM schedule WHERE user_id = $selected_user_id";
    $res = $conn->query($sql);
    if($res->num_rows > 0){
        $schedules = $res->fetch_all(MYSQLI_ASSOC);
    }
}
?>

<h2>Admin Dashboard</h2>


<form method="GET">
    <label>Select User:</label>
    <select name="user_id" onchange="this.form.submit()">
        <option value="">--Choose User--</option>
        <?php
        while($u = $user_result->fetch_assoc()){
            $selected = ($u['id'] == $selected_user_id) ? "selected" : "";
            echo "<option value='".$u['id']."' $selected>".$u['name']."</option>";
        }
        ?>
    </select>
</form>

<?php if($selected_user_id): ?>
    <h3>Schedules for Selected User</h3>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Code</th>
                <th>Subject</th>
                <th>Credits</th>
                <th>Section</th>
                <th>Day</th>
                <th>Time</th>
                <th>Room</th>
                <th>Teacher</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if(count($schedules) > 0){
                foreach($schedules as $row){
                    echo "<tr>
                        <td>".$row['code']."</td>
                        <td>".$row['subject_title']."</td>
                        <td>".$row['credits']."</td>
                        <td>".$row['section']."</td>
                        <td>".$row['day']."</td>
                        <td>".$row['time_slot']."</td>
                        <td>".$row['room']."</td>
                        <td>".$row['teacher']."</td>
                        <td>
                            <a href='edit_schedule.php?id=".$row['id']."'>Edit</a> | 
                            <a href='delete_schedule.php?id=".$row['id']."' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='9'>No schedules found for this user.</td></tr>";
            }
            ?>
        </tbody>
    </table>

  
    <h3>Add Schedule for This User</h3>
    <form method="POST" action="add_schedule.php">
        <input type="hidden" name="user_id" value="<?php echo $selected_user_id; ?>">

        <label>Code:</label><br>
        <input type="text" name="code" required><br>

        <label>Subject Title:</label><br>
        <input type="text" name="subject_title" required><br>

        <label>Credits:</label><br>
        <input type="number" name="credits" required><br>

        <label>Section:</label><br>
        <input type="text" name="section" required><br>

        <label>Day:</label><br>
        <input type="text" name="day" required><br>

        <label>Time Slot:</label><br>
        <input type="text" name="time_slot" required><br>

        <label>Room:</label><br>
        <input type="text" name="room" required><br>

        <label>Teacher:</label><br>
        <input type="text" name="teacher" required><br><br>

        <input type="submit" name="submit" value="Add Schedule">
    </form>
<?php endif; ?>
