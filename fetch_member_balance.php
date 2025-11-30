<?php
include 'db_connect.php';

if (isset($_POST['account_number'])) {
    $account_number = $_POST['account_number'];
    $qry = $conn->query("SELECT balance FROM member_balances WHERE salary_account_number = '$account_number'");

    if ($qry->num_rows > 0) {
        $row = $qry->fetch_assoc();
        echo "<strong>Balance: ₦" . number_format($row['balance'], 2) . "</strong>";
    } else {
        echo "Balance not found.";
    }
}
?>
