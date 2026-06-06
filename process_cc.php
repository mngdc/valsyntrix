<?php
require_once 'db_connect.php';
session_start();

$default_redirect = 'cc.php?page=1';
$error_redirect = 'cc.php?page=1';
$answer_table = 'tbl_survey_answer';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $default_redirect");
    exit();
}

$user_control_id = isset($_SESSION['control_no']) ? $_SESSION['control_no'] : null;
$next_page_url = isset($_POST['next_page_url']) ? htmlspecialchars($_POST['next_page_url']) : $default_redirect;
$current_page = isset($_POST['current_page']) ? (int) $_POST['current_page'] : 0;
$is_final_submit = isset($_POST['final_submit']) ? true : false;
$questions_per_page = 3;
$start_limit = ($current_page - 1) * $questions_per_page;
$sql_fetch_ids = "SELECT survey_id, survey_type 
                  FROM tbl_survey 
                  WHERE question_category = 'CC' AND survey_status = 1 
                  ORDER BY survey_id ASC
                  LIMIT $questions_per_page OFFSET $start_limit";
$result_ids = $conn->query($sql_fetch_ids);
$question_map = [];// Maps 'cc1' -> survey_id
if ($result_ids) {
    while ($row = $result_ids->fetch_assoc()) {
        $question_map[strtolower($row['survey_type'])] = (int) $row['survey_id'];
    }
}
$answers_to_insert = [];

foreach ($question_map as $type => $survey_id) {
    // $type will be 'cc7', 'cc8', etc. on the last page.
    if (isset($_POST[$type])) {
        $answer_value = (int) $_POST[$type];
        if ($user_control_id && $survey_id) {
            $answers_to_insert[] = [
                'survey_id' => $survey_id,
                'answer_value' => $answer_value,
                'control_id' => $user_control_id
            ];
        } else {
            error_log("Missing User ID or Survey ID for $type on page $current_page.");
        }
    }
}
if (!empty($answers_to_insert)) {
    $conn->begin_transaction();
    $insert_success = true;

    $stmt = $conn->prepare("INSERT INTO $answer_table 
    (survey_id, control_no, answer_value, created_at) 
    VALUES (?, ?, ?, NOW()) 
    ON DUPLICATE KEY UPDATE 
        answer_value = VALUES(answer_value),
        created_at = NOW()");

    if ($stmt) {
        foreach ($answers_to_insert as $answer_data) {
            $stmt->bind_param(
                "isi",
                $answer_data['survey_id'],
                $answer_data['control_id'],
                $answer_data['answer_value']
            );

            if (!$stmt->execute()) {
                $insert_success = false;
                error_log("DB Insert Error: " . $stmt->error);
                break;
            }
        }
        $stmt->close();
    } else {
        error_log("DB Prepare Error: " . $conn->error);
        $insert_success = false;
    }

    if ($insert_success) {
        $conn->commit();
        $final_redirect_url = $next_page_url;
    } else {
        $conn->rollback();
        $final_redirect_url = $error_redirect;
    }
} else {
    $final_redirect_url = $error_redirect;
}

$conn->close();
header("Location: " . $final_redirect_url);
exit();
?>