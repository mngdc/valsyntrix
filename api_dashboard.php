<?php
include 'db_connect.php';
header('Content-Type: application/json');

$kpiData = [
    'totalUsers' => 0, 
    'completeness' => 0, 
    'openAlerts' => 0 
]; 

$chartData = [
    'labels' => [], 
    'submissions' => [] 
];

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

if (isset($_SESSION['admin_id'])) {
    $stmt = $conn->prepare("UPDATE tbl_admin SET admin_lastActive = NOW() WHERE admin_id = ?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $stmt->close();
}


$sql_chart = "
    SELECT DATE_FORMAT(user_date, '%Y-%m') AS month_year, COUNT(*) AS total
    FROM tbl_user
    WHERE user_date IS NOT NULL
    GROUP BY month_year
    ORDER BY month_year ASC
";
$res = $conn->query($sql_chart);

while ($row = $res->fetch_assoc()) {
    $date = new DateTime($row['month_year'] . "-01");
    $chartData['labels'][] = $date->format("M Y");
    $chartData['submissions'][] = (int)$row['total'];
}

$res = $conn->query("SELECT COUNT(*) AS total FROM tbl_user");
$kpiData['totalUsers'] = (int)$res->fetch_assoc()['total'];

$sql = "
    SELECT
        COUNT(*) AS total_rows,
        (SUM(user_controlID IS NOT NULL) +
        SUM(user_type IS NOT NULL) +
        SUM(user_sex IS NOT NULL) +
        SUM(user_residency IS NOT NULL) +
        SUM(user_serviceAvail IS NOT NULL) +
        SUM(user_date IS NOT NULL) +
        SUM(user_age IS NOT NULL) +
        SUM(user_suggestion IS NOT NULL) +
        SUM(user_email IS NOT NULL)) AS filled
    FROM tbl_user
";
$res = $conn->query($sql);
$row = $res->fetch_assoc();
$total_fields = $row['total_rows'] * 9;
$kpiData['completeness'] = $total_fields > 0 ? intval(($row['filled'] / $total_fields) * 100) : 100;

$res = $conn->query("
    SELECT COUNT(*) AS total FROM tbl_user
    WHERE user_suggestion IS NOT NULL AND user_suggestion != ''
");
$kpiData['openAlerts'] = (int)$res->fetch_assoc()['total'];

$analyticsData = [
    'CC' => [],
    'SQD' => []
];

$sql = "SELECT survey_id, survey_question, survey_options, question_category FROM tbl_survey WHERE survey_status = 1 ORDER BY survey_id ASC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $questions = [];
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }

    foreach ($questions as $q) {
        $qId = $q['survey_id'];
        $category = $q['question_category'];
        $questionText = $q['survey_question'];
        $optionsText = $q['survey_options'];

        $sql_counts = "
            SELECT 
                answer_value, 
                COUNT(*) AS count 
            FROM 
                tbl_survey_answer 
            WHERE 
                survey_id = ?
            GROUP BY 
                answer_value
            ORDER BY
                answer_value ASC
        ";

        $stmt_counts = $conn->prepare($sql_counts);
        $stmt_counts->bind_param("i", $qId);
        $stmt_counts->execute();
        $result_counts = $stmt_counts->get_result();
        
        $raw_counts = [];
        while ($r = $result_counts->fetch_assoc()) {
            $raw_counts[$r['answer_value']] = (int)$r['count'];
        }
        $stmt_counts->close();


        $counts = [];
        
        if ($category === 'CC') {
            $optionLabels = array_filter(array_map('trim', explode(',', $optionsText)));
            $numChoices = count($optionLabels);
        } else if ($category === 'SQD') {
            $numChoices = 5; 
        } else {
            continue; 
        }

        for($i = 1; $i <= $numChoices; $i++) {
            $counts[] = $raw_counts[$i] ?? 0;
        }

        if ($category === 'CC') {
            $analyticsData['CC'][$qId] = [
                'question' => $questionText,
                'counts' => $counts,
                'options' => $optionsText
            ];
        } else if ($category === 'SQD') {
            $analyticsData['SQD'][$qId] = [
                'question' => $questionText,
                'counts' => $counts
            ];
        }
    }
}

$responseData = [
    'kpi' => $kpiData,
    'chart' => $chartData,
    'analytics' => $analyticsData
];

echo json_encode($responseData, JSON_PRETTY_PRINT);

$conn->close();
?>