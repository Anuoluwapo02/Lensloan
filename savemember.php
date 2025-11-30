<?php
include 'db_connect.php';

// Test: Output to check if the file is being reached
file_put_contents('php_debug.txt', "Reached savemember.php\n", FILE_APPEND);

// Check if action is set and is 'save_member'
if (isset($_POST['action']) && $_POST['action'] == 'save_member') {
    file_put_contents('php_debug.txt', "Action is save_member\n", FILE_APPEND); // Debug log

    // Retrieve form data
    $fullname = $_POST['fullname'];
    $phone_number = $_POST['phone_number'];
    $department = $_POST['department'];
    $nin = $_POST['nin'];
    $dob = $_POST['dob'];
    $next_of_kin_name = $_POST['next_of_kin_name'];
    $next_of_kin_contact = $_POST['next_of_kin_contact'];
    $salary_account_number = $_POST['salary_account_number'];
    $date_joined = $_POST['date_joined'];

    // Check if the salary_account_number is unique
    $check_account_query = "SELECT * FROM members WHERE salary_account_number = '$salary_account_number'";
    $result = $conn->query($check_account_query);

    if ($result->num_rows > 0) {
        file_put_contents('php_debug.txt', "Account number already exists\n", FILE_APPEND); // Debug log
        echo 0; // Account number already exists
        $conn->close();
        exit;
    }

    // Insert new member record (without prepared statement)
    $insert_query = "INSERT INTO members (fullname, phone_number, department, nin, dob, next_of_kin_name, next_of_kin_contact, salary_account_number, date_joined, created_at, updated_at)
                     VALUES ('$fullname', '$phone_number', '$department', '$nin', '$dob', '$next_of_kin_name', '$next_of_kin_contact', '$salary_account_number', '$date_joined', NOW(), NOW())";

    if ($conn->query($insert_query) === TRUE) {
        file_put_contents('php_debug.txt', "Member saved successfully\n", FILE_APPEND); // Debug log
        echo 1; // Member saved successfully
    } else {
        file_put_contents('php_debug.txt', "Error occurred while saving: " . $conn->error . "\n", FILE_APPEND); // Debug log
        echo 0; // Error occurred
    }

    // Close the connection
    $conn->close();
} else {
    file_put_contents('php_debug.txt', "Action not set or incorrect\n", FILE_APPEND); // Debug log
    echo 0; // Action not set or incorrect
}
?>
