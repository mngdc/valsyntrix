<?php
session_start();
include 'db_connect.php';
if (isset($_SESSION['admin_id'])) {

    $admin_id = intval($_SESSION['admin_id']);
    $update_sql = "UPDATE tbl_admin SET admin_status = 0 WHERE admin_id = ?";

    if ($stmt = $conn->prepare($update_sql)) {
        $stmt->bind_param("i", $admin_id); 
        $stmt->execute();
        $stmt->close();
    }
}

$conn->close();
session_unset();
session_destroy();
header("Location: admin_login.html");
exit();
?>