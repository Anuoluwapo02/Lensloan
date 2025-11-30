<?php
include 'db_connect.php';

if (isset($_POST['loan_id'])) {
    $loan_id = $_POST['loan_id'];

    // Fetch loan details
    $loan_result = $conn->query("SELECT * FROM loans WHERE loan_id = '$loan_id'");
    $loan = $loan_result->fetch_assoc();
    $total_amount = $loan['amount'];

    // Fetch total repayments made
    $repayment_result = $conn->query("SELECT SUM(repayment_amount) AS total_repaid FROM loan_repayments WHERE loan_id = '$loan_id'");
    $repayment = $repayment_result->fetch_assoc();
    $total_repaid = $repayment['total_repaid'] ?? 0;

    // Calculate remaining balance
    $remaining_balance = $total_amount - $total_repaid;

    // Display Loan Details
    echo "
        <div class='card mb-3'>
            <div class='card-header bg-primary text-white'>
                <strong>Loan Details</strong>
            </div>
            <div class='card-body'>
                <p><strong>Total Loan Amount:</strong> " . number_format($total_amount, 2) . "</p>
                <p><strong>Total Repayment Made:</strong> " . number_format($total_repaid, 2) . "</p>
                <p><strong>Remaining Balance:</strong> " . number_format($remaining_balance, 2) . "</p>
            </div>
        </div>
    ";

    // Fetch and Display Repayment History
    $repayment_history_result = $conn->query("SELECT * FROM loan_repayments WHERE loan_id = '$loan_id' ORDER BY repayment_date ASC");

    if ($repayment_history_result->num_rows > 0) {
        echo "
            <div class='card'>
                <div class='card-header bg-secondary text-white'>
                    <strong>Repayment History</strong>
                </div>
                <div class='card-body'>
                    <table class='table table-bordered'>
                        <thead>
                            <tr>
                                <th>Repayment ID</th>
                                <th>Repayment Amount</th>
                                <th>Balance Remaining</th>
                                <th>Repayment Date</th>
                            </tr>
                        </thead>
                        <tbody>";

        while ($repayment_row = $repayment_history_result->fetch_assoc()) {
            echo "<tr>
                    <td>" . $repayment_row['repayment_id'] . "</td>
                    <td>" . number_format($repayment_row['repayment_amount'], 2) . "</td>
                    <td>" . number_format($repayment_row['balance_remaining'], 2) . "</td>
                    <td>" . $repayment_row['repayment_date'] . "</td>
                  </tr>";
        }

        echo "      </tbody>
                    </table>
                </div>
            </div>";
    } else {
        echo "
            <div class='card mt-3'>
                <div class='card-header bg-warning text-dark'>
                    <strong>Repayment History</strong>
                </div>
                <div class='card-body'>
                    <p>No repayments have been made yet for this loan.</p>
                </div>
            </div>
        ";
    }
}
?>
