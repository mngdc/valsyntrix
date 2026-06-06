<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT admin_id, admin_password FROM tbl_admin WHERE admin_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {

        $stmt->bind_result($admin_id, $hashed_password);
        $stmt->fetch();

        $stmt->close();

        if (password_verify($password, $hashed_password)) {

            $_SESSION['admin_id'] = $admin_id;
            $_SESSION['email'] = $email;

            $update_status_sql = "UPDATE tbl_admin SET admin_status = 1, admin_lastActive = NOW() WHERE admin_id = ?";

            if ($stmt_status = $conn->prepare($update_status_sql)) {

                $stmt_status->bind_param("i", $admin_id);

                if (!$stmt_status->execute()) {

                    die("Failed to update status: " . $stmt_status->error);
                }
                $stmt_status->close();
            } else {
 
                die("Failed to prepare status update: " . $conn->error);
            }

            header("Location: dashboard.html");
            exit();

        } else {

            $_SESSION['login_error'] = "Invalid email or password.";
        }
    } else {
        $_SESSION['login_error'] = "Invalid email or password.";
    }

    $conn->close();

    header("Location: admin_login.html");
    exit();
}
?>