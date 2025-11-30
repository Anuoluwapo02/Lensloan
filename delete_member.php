<?php
include 'db_connect.php';

// Check if the id is passed
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Sanitize the ID to prevent SQL injection
    $id = intval($id);  // Ensuring $id is an integer

    // Delete member query
    $query = "DELETE FROM members WHERE id = $id";

    if ($conn->query($query) === TRUE) {
        // Member successfully deleted
        echo 1;
    } else {
        // Error occurred while deleting
        echo 0;
    }

    // Close the connection
    $conn->close();
}
?>
