<?php
require_once 'db_connect.php';

header('Content-Type: application/json');

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => "Database Connection failed: " . $conn->connect_error]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$category = $data['category'] ?? ''; 
$question_text = $data['question'] ?? '';
$options = $data['options'] ?? '';
$status = $data['status'] ?? 'Active';
$status_int = ($status === 'Active') ? 1 : 0;

if (empty($question_text) || !in_array($category, ['CC', 'SQD'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid question text or category provided.']);
    $conn->close();
    exit;
}

$prefix = $category; 
$prefix_length = strlen($prefix);

$max_num_sql = "
    SELECT MAX(CAST(SUBSTRING(survey_type, ? + 1) AS UNSIGNED)) AS max_num 
    FROM tbl_survey 
    WHERE question_category = ?
";
$stmt_max = $conn->prepare($max_num_sql);

$stmt_max->bind_param("is", $prefix_length, $category);
$stmt_max->execute();
$result = $stmt_max->get_result();

$next_number = 1; 
if ($result && $row = $result->fetch_assoc()) {
    $max_num = $row['max_num'] ?? 0;
    $next_number = $max_num + 1; 
}
$stmt_max->close();
$final_survey_id = $prefix . $next_number;
$final_question = $question_text; 
$stmt_insert = $conn->prepare("INSERT INTO tbl_survey (survey_id, survey_type, survey_question, survey_options, question_category, survey_status) VALUES (NULL, ?, ?, ?, ?, ?)");

$stmt_insert->bind_param("ssssi", 
    $final_survey_id,  
    $final_question, 
    $options,          
    $category,        
    $status_int     
);

if ($stmt_insert->execute()) {
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'question' => $final_question,
        'id' => $final_survey_id 
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database insertion failed: ' . $stmt_insert->error]);
}

$stmt_insert->close();
$conn->close();
?>