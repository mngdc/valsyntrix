<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

include __DIR__ . '/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: user-information.php');
    exit;
}

$user_type = isset($_POST['user_type']) ? trim($_POST['user_type']) : null;
$user_age = isset($_POST['user_age']) ? intval($_POST['user_age']) : null;
$user_sex = isset($_POST['user_sex']) ? intval($_POST['user_sex']) : null; 
$user_residency = isset($_POST['user_residency']) ? trim($_POST['user_residency']) : null;
$user_serviceAvail = isset($_POST['user_serviceAvail']) ? trim($_POST['user_serviceAvail']) : null;

if (empty($user_type) || $user_age === null || $user_sex === null || empty($user_residency) || empty($user_serviceAvail)) {
    error_log(
        "PHP Validation Failed for First Page: " .
        "Type=" . (empty($user_type) ? "MISSING" : "OK") .
        ", Age=" . ($user_age === null ? "MISSING" : "OK") .
        ", Sex=" . ($user_sex === null ? "MISSING" : "OK") .
        ", Residency=" . (empty($user_residency) ? "MISSING" : "OK") .
        ", ServiceAvail=" . (empty($user_serviceAvail) ? "MISSING" : "OK")
    );

    header('Location: user-information.php');
    exit;
}

$sql = "INSERT INTO tbl_user (
    user_type, 
    user_date, 
    user_age, 
    user_sex, 
    user_residency, 
    user_serviceAvail
)
VALUES (?, NOW(), ?, ?, ?, ?)"; 

$stmt = $conn->prepare($sql);
if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    header('Location: user-information.php');
    exit;
}

$stmt->bind_param(
    'siiss',
    $user_type,
    $user_age,
    $user_sex,
    $user_residency,
    $user_serviceAvail
);

$ok = $stmt->execute();

if ($ok) {
    $user_id = $conn->insert_id;
    $control_number = 'VAL-' . date('Y') . '-' . str_pad($user_id, 6, '0', STR_PAD_LEFT);
    $update_sql = "UPDATE tbl_user SET user_controlID = ? WHERE user_id = ?";
    $update_stmt = $conn->prepare($update_sql);

    if (!$update_stmt) {
        error_log("Control ID Update Prepare failed: " . $conn->error);
    } else {
        $update_stmt->bind_param('si', $control_number, $user_id);
        $update_stmt->execute();
        $update_stmt->close();
    }
    $_SESSION['control_no'] = $control_number;
    $stmt->close();
    $conn->close();
    header('Location: cc.php');
    exit;

} else {
    error_log("Execute failed (Statement Error): " . $stmt->error);
    $stmt->close();
    $conn->close();
    header('Location: user-information.php');
    exit;
}
?>