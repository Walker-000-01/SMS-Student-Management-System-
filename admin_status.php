<?php

$conn = new mysqli("localhost", "root", "", "school_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_query = $conn->query("SELECT id, name FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Status Control</title>
    <style>
        .admin-box { max-width: 500px; margin: 50px auto; padding: 20px; border: 1px solid #ddd; font-family: Arial, sans-serif; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        select, textarea, button { width: 100%; padding: 10px; margin-top: 10px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #ccc; }
        button { background-color: #28a745; color: white; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>

<div class="admin-box">
    <h2>Update User Progress</h2>
    <form action="process_status.php" method="POST">
        
        <label>Piliin ang User (Database Users):</label>
        <select name="user_id" required>
            <option value="">-- Select User --</option>
            <?php 
            if ($user_query && $user_query->num_rows > 0) {
                while($user = $user_query->fetch_assoc()) {
                    echo "<option value='".$user['id']."'>".$user['name']." (ID: ".$user['id'].")</option>";
                }
            } else {
                echo "<option value=''>Walang nahanap na user sa database.</option>";
            }
            ?>
        </select>

        <label>Anong Step na siya?</label>
        <select name="step">
            <option value="1">Step 1: Submitted</option>
            <option value="2">Step 2: Reviewing</option>
            <option value="3">Step 3: Processing</option>
            <option value="4">Step 4: Approveeeed</option>
        </select>

        <label>Decision (Status):</label><br>
        <input type="radio" name="is_passed" value="1" checked> <b>Proceed (True)</b> - Green/Normal<br>
        <input type="radio" name="is_passed" value="0"> <b>Issue/Hold (False)</b> - Red/Warning

        <br><br>

        <label>Message para sa User:</label>
        <textarea name="remarks" placeholder="Halimbawa: Kulang ang requirements mo..." required></textarea>

        <button type="submit">I-update ang Status</button>
    </form>
</div>

</body>
</html>