<?php
include('db_connect.php');

if (isset($_GET['borrower_id'])) {

    $borrower_id = $_GET['borrower_id'];
    $qry = $conn->query("SELECT balance FROM borrowers WHERE id = $borrower_id");
    $result = $qry->fetch_assoc();
    echo json_encode($result);
}
?>
