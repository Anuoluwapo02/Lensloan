<?php
include 'db_connect.php';

// Ensure required fields are provided
if (isset($_POST['deduction_amount'], $_POST['agreement_date'], $_POST['status'], $_GET['id'])) {
    $member_id = intval($_GET['id']); // Validate and sanitize the member ID
    $deduction_amount = floatval($_POST['deduction_amount']); // Sanitize numeric input
    $agreement_date = $conn->real_escape_string($_POST['agreement_date']); // Escape the date
    $status = $conn->real_escape_string($_POST['status']); // Escape status input

    // Prepare SQL statement
    $sql = "INSERT INTO member_agreements (member_id, deduction_amount, agreement_date, status)
            VALUES ('$member_id', '$deduction_amount', '$agreement_date', '$status')";

    // Execute the query and handle the result
    if ($conn->query($sql)) {
        echo 1; // Success
    } else {
        echo "Error: " . $conn->error; // Provide error for debugging
    }
} else {
    echo "Missing required fields."; // Handle missing fields
}
?>
