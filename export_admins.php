<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php"); 
    exit();
}

include 'db_connect.php'; 

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$filename = "admin_data_" . date('Ymd') . ".csv";
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

$header_row = array('Admin ID', 'Full Name', 'Email', 'Age', 'Status', 'Joined Date', 'Last Active');
fputcsv($output, $header_row);

$sql = "SELECT admin_id, admin_fullName, admin_email, admin_age, admin_status, admin_joinedDate, admin_lastActive FROM tbl_admin ORDER BY admin_fullName ASC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $inactivity_threshold_seconds = 300;
    $current_time = time();

    while ($row = $result->fetch_assoc()) {
        $db_status = $row['admin_status'];
        $last_active_timestamp = strtotime($row['admin_lastActive']);

        $status_text = 'Inactive';
        if ($db_status == 1) {
            $status_text = 'Active';
            if (($current_time - $last_active_timestamp) > $inactivity_threshold_seconds) {
                $status_text = 'Inactive (Timeout)';
            }
        }

        $csv_row = array(
            $row['admin_id'],
            $row['admin_fullName'],
            $row['admin_email'],
            $row['admin_age'],
            $status_text, 
            $row['admin_joinedDate'],
            $row['admin_lastActive']
        );

        fputcsv($output, $csv_row);
    }
}

$conn->close();
fclose($output);
exit();
?>