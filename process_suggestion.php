<?php
session_start();
if (!@include 'db_connect.php') {
    die("FATAL ERROR: Could not find or include 'db_connect.php'. Check file path and permissions.");
}

if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!isset($_SESSION['control_no'])) {
        die("Error: No control number found. Cannot update suggestion.");
    }

    $control_no = $_SESSION['control_no'];
    $suggestions = isset($_POST['user_suggestion']) ? trim($_POST['user_suggestion']) : '';
    $email = isset($_POST['user_email']) ? trim($_POST['user_email']) : '';

    if (empty($suggestions) && empty($email)) {

    }

    $stmt = $conn->prepare("
        UPDATE tbl_user 
        SET user_suggestion = ?, user_email = ?
        WHERE user_controlID = ?
    ");

    if ($stmt === false) {
        die("SQL Prepare failed. Check your query, table, and column names: " . htmlspecialchars($conn->error));
    }

    $stmt->bind_param("sss", $suggestions, $email, $control_no);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        $redirect_control_no = $control_no;
        unset($_SESSION['control_no']); 
        header("Location: thankyou.php?clear=1&id=" . urlencode($redirect_control_no));
        exit();
    } else {
        die("Error updating data: " . $stmt->error);
    }
} else {
    header("Location: suggestions.php");
    exit();
}
?>