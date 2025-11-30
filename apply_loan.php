<?php
include 'db_connect.php';

if (isset($_POST['account_number'], $_POST['amount'], $_POST['repayment_period'], $_POST['loan_purpose'])) {
    $account_number = $_POST['account_number'];
    $amount = $_POST['amount'];
    $repayment_period = $_POST['repayment_period'];
    $loan_purpose = $_POST['loan_purpose'];
    $interest = isset($_POST['interest']) ? $_POST['interest'] : 0;

    // Check if the member has an active unpaid loan
    $check_loan = $conn->query("SELECT * FROM loans WHERE account_number = '$account_number' AND status = 'active'");
    
    if ($check_loan->num_rows > 0) {
        echo "Error: You already have an active loan that needs to be repaid.";
        exit;
    }

    // Calculate total repayment amount
    $total_amount = $amount * (1 + ($interest / 100)); 
    $monthly_repayment = $total_amount / $repayment_period;

    // Insert new loan
    $qry = $conn->query("INSERT INTO loans (account_number, amount, repayment_period, loan_purpose, interest, total_amount, monthly_repayment, status)
                         VALUES ('$account_number', '$amount', '$repayment_period', '$loan_purpose', '$interest', '$total_amount', '$monthly_repayment', 'active')");

    if ($qry) {
        echo "Loan application submitted successfully!";
    } else {
        echo "Failed to submit loan application.";
    }
}
?>
