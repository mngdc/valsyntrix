<?php
session_start();

if (isset($_SESSION['login_error'])) {
    echo $_SESSION['login_error'];
    // Clear the error message so it doesn't show up again on refresh
    unset($_SESSION['login_error']);
}

// Check for successful signup message
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    echo "Account created successfully! Please log in.";
}
?>