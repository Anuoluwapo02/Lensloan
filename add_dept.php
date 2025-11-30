<?php
include 'db_connect.php';

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    if ($action == 'save_department') {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        $department_name = $_POST['department_name'];
        $description = $_POST['description'];

        if ($id == '') {
            // Insert new department
            $qry = $conn->prepare("INSERT INTO departments (department_name, description) VALUES (?, ?)");
            $qry->bind_param("ss", $department_name, $description);
        } else {
            // Update existing department
            $qry = $conn->prepare("UPDATE departments SET department_name = ?, description = ? WHERE id = ?");
            $qry->bind_param("ssi", $department_name, $description, $id);
        }

        if ($qry->execute()) {
            echo $id == '' ? 1 : 2; // 1 = added, 2 = updated
        } else {
            echo 0;
        }
    }

    if ($action == 'delete_department') {
        $id = $_POST['id'];
        $qry = $conn->prepare("DELETE FROM departments WHERE id = ?");
        $qry->bind_param("i", $id);

        if ($qry->execute()) {
            echo 1;
        } else {
            echo 0;
        }
    }
}
?>
