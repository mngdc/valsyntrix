<?php
session_start();
require_once 'db_connect.php';
$next_page_url = 'suggestions.php'; 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: sqd_all.php");
    exit();
}

$is_final_submission = isset($_POST['final_submit']) && $_POST['final_submit'] == '1';
$control_no = isset($_SESSION['control_no']) ? $_SESSION['control_no'] : null;

if (empty($control_no) || $control_no == 'N/A') {
    error_log("Attempted SQD submission without control_no.");
    header("Location: suggestions.php"); // Or an error page
    exit();
}

if (!isset($_SESSION['sqd_answers'])) {
    $_SESSION['sqd_answers'] = [];
}

foreach ($_POST as $key => $value) {
    if (strpos($key, 'sqd_') === 0) {
        $survey_id = (int) str_replace('sqd_', '', $key);
        $answer_value = (int) $value;
        $_SESSION['sqd_answers'][$survey_id] = $answer_value;
    }
}

if ($is_final_submission) {
    $all_answers = $_SESSION['sqd_answers'];
    $current_timestamp = date('Y-m-d H:i:s'); 

    if ($conn->connect_error) {
        error_log("DB Connection failed for final SQD save: " . $conn->connect_error);
        header("Location: error.html?msg=db_connect_error");
        exit();
    }
    $conn->begin_transaction();

    try {
        $stmt = $conn->prepare("INSERT INTO tbl_survey_answer (survey_id, control_no, answer_value, created_at) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isis", $survey_id, $control_no, $answer_value, $created_at);

        $answers_inserted = 0;
        foreach ($all_answers as $id => $val) {
            $survey_id = $id;
            $answer_value = $val;
            $created_at = $current_timestamp; 

            if (!$stmt->execute()) {
                throw new Exception("Error saving SQD answer for ID $id: " . $stmt->error);
            }
            $answers_inserted++;
        }

        $conn->commit();
        $stmt->close();
        unset($_SESSION['sqd_answers']);
        header("Location: " . $next_page_url);
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        error_log("SQD All final processing error: " . $e->getMessage());
        unset($_SESSION['sqd_answers']);

        header("Location: error.html?msg=db_save_error");
        exit();
    }

} else {
    $next_survey_page = isset($_POST['next_page_url']) ? $_POST['next_page_url'] : 'sqd_all.php';

    header("Location: " . $next_survey_page);
    exit();
}
?>