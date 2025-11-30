<?php
include 'db_connect.php';

if (isset($_POST['loan_id'], $_POST['repayment_amount'])) {
    $loan_id = $_POST['loan_id'];
    $repayment_amount = $_POST['repayment_amount'];

    // Get the current loan balance
    $loan_result = $conn->query("SELECT total_amount FROM loans WHERE loan_id = '$loan_id'");
    $loan = $loan_result->fetch_assoc();
    $total_amount = $loan['total_amount'];

    // Calculate remaining balance
    $remaining_balance = $total_amount - $repayment_amount;

    // Insert repayment record into loan_repayments table
    $repayment_query = $conn->query("INSERT INTO loan_repayments (loan_id, repayment_amount, balance_remaining)
                                      VALUES ('$loan_id', '$repayment_amount', '$remaining_balance')");

    if ($repayment_query) {
        // Update loan table with the new balance
        $conn->query("UPDATE loans SET total_amount = '$remaining_balance' WHERE loan_id = '$loan_id'");
        echo "Repayment processed successfully!";
    } else {
        echo "Failed to process repayment.";
    }
}
?>
