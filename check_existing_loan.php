<?php
include 'db_connect.php';

if (isset($_POST['account_number'])) {
    $account_number = $_POST['account_number'];

    // Check if the member has an active unpaid loan
    $check_loan = $conn->query("SELECT * FROM loans WHERE account_number = '$account_number' AND status = 'active'");

    if ($check_loan->num_rows > 0) {
        echo "exists"; // Return "exists" if there's an unpaid loan
    } else {
        echo "none"; // No unpaid loans
    }
}
?>
