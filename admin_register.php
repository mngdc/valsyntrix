<?php
include 'db_connect.php';

if (isset($_POST['create_account'])) {
    $name = $_POST['admin_fullName'];
    $email = $_POST['admin_email'];
    $hashed_password = password_hash($_POST['admin_password'], PASSWORD_DEFAULT);
    $age = $_POST['admin_age'];
    $role = $_POST['admin_role'];
    $joined = date('Y-m-d');
    $lastActive = date('Y-m-d');
    $status = 1; 

    $query = "INSERT INTO tbl_admin 
        (admin_fullName, admin_email, admin_password, admin_age, admin_role, admin_status, admin_joinedDate, admin_lastActive)
        VALUES 
        (?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($query)) {

        $stmt->bind_param("sssissss", $name, $email, $hashed_password, $age, $role, $status, $joined, $lastActive);

        if ($stmt->execute()) {
            header("Location: admin_login.html?status=success");
            exit();
        } else {
            echo "Error: Could not execute query: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }

    $conn->close();
} else {
    header("Location: signup.php");
    exit();
}
?>