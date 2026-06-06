<?php
include 'db_connect.php'; 

header('Content-Type: application/json');

if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'DB Connection failed: ' . $conn->connect_error]);
    exit;
}

if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid User ID provided.']);
    exit;
}

$user_id = $conn->real_escape_string($_GET['user_id']);
$control_no_column = 'user_controlID'; 
$sql_user = "SELECT user_id, user_type, user_date, user_age, user_sex, user_residency, user_serviceAvail, user_suggestion, user_email, {$control_no_column}
             FROM tbl_user 
             WHERE user_id = '{$user_id}'";

$result_user = $conn->query($sql_user);

if ($result_user && $result_user->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'No basic record found for the provided User ID.']);
    exit;
}

$user_data = $result_user->fetch_assoc();
$control_no = $user_data[$control_no_column] ?? null; 

if (empty($control_no)) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'User record found, but the unique control ID ('.$control_no_column.') is missing or NULL. Cannot fetch survey answers. The user likely never submitted the survey questions.',
        'basic_info' => $user_data 
    ]);
    exit;
}

$sql_answers = "SELECT 
                    S.survey_question, 
                    A.answer_value,
                    S.question_category,
                    S.survey_options
                FROM 
                    tbl_survey_answer A
                JOIN 
                    tbl_survey S ON A.survey_id = S.survey_id
                WHERE 
                    A.control_no = '{$control_no}'
                ORDER BY S.question_category, S.survey_id ASC";

$result_answers = $conn->query($sql_answers);

$detailed_answers = [];

if ($result_answers) {
    while ($row = $result_answers->fetch_assoc()) {
        $detailed_answers[] = $row;
    }
}

echo json_encode([
    'status' => 'success', 
    'basic_info' => $user_data,
    'detailed_answers' => $detailed_answers
]);

$conn->close();
?>