<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => "Database Connection failed: " . $conn->connect_error]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$question_id = $data['id'] ?? null;
$category = $data['category'] ?? ''; 
$question_text = $data['question'] ?? ''; 
$status = $data['status'] ?? 'Active';

if (empty($question_id) || empty($question_text) || !in_array($category, ['CC', 'SQD'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing required update data.']);
    $conn->close();
    exit;
}

$status_int = ($status === 'Active') ? 1 : 0;
$stmt_fetch = $conn->prepare("SELECT survey_type, question_category FROM tbl_survey WHERE survey_id = ?");
$stmt_fetch->bind_param("i", $question_id);
$stmt_fetch->execute();
$result_fetch = $stmt_fetch->get_result();
$row_fetch = $result_fetch->fetch_assoc();
$stmt_fetch->close();
$old_question_prefix_id = $row_fetch['survey_type'] ?? ''; 
$final_question = $old_question_prefix_id . ' ' . $question_text;
$stmt_update = $conn->prepare("
    UPDATE tbl_survey 
    SET survey_question = ?, 
        question_category = ?, 
        survey_status = ? 
    WHERE survey_id = ?
");
$stmt_update->bind_param("ssii", $final_question, $category, $status_int, $question_id);

if ($stmt_update->execute()) {
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Question updated.']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database update failed: ' . $stmt_update->error]);
}

$stmt_update->close();
$conn->close();
?>