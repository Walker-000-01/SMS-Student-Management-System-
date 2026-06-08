<?php
session_start();
session_unset(); // Tanggalin lahat ng session variables
session_destroy(); // Sirain ang session
header("Location: login.php"); // Ibalik sa login page
exit();
?>