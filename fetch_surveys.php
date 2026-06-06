<?php
header('Content-Type: application/json');

require_once 'db_connect.php';

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit();
}
$sql = "SELECT 
            survey_id, 
            survey_question,   
            survey_status,     
            survey_options,     
            question_category  
        FROM 
            tbl_survey 
        ORDER BY 
            survey_id ASC";

$result = $conn->query($sql);

$surveys = [];

if ($result === FALSE) {
    http_response_code(500);
    echo json_encode(["error" => "SQL Error: " . $conn->error]);
    $conn->close();
    exit();
}

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        $status_text = ($row['survey_status'] == 1) ? 'Active' : 'Inactive';

        $surveys[] = [
            'id' => $row['survey_id'],
            'question' => $row['survey_question'],
            'status' => $status_text,
            'options' => $row['survey_options'],
            'category' => $row['question_category']
        ];
    }
}

$conn->close();

echo json_encode($surveys);

?>