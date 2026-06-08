$type = $_POST['fee_type'];
$units = $_POST['units'] ?? 0;
$amount = $_POST['custom_amount'];

if($type == 'Tuition') {
    $amount = $units * 500; // Yung 500 per unit na gusto mo
} elseif($type == 'Book Fee') {
    $amount = 1500; // Preset price
}

$conn->query("INSERT INTO student_ledger (user_id, fee_type, units, amount, status, billing_date) 
              VALUES ('$user_id', '$type', '$units', '$amount', 'Unpaid', NOW())");