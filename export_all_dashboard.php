<?php

require_once 'db_connect.php'; 
require('assets/pdf/fpdf.php'); 

$format = $_GET['format'] ?? 'excel'; 

function get_sqd_labels($value) {
    $labels = [
        1 => 'Strongly Disagree', 
        2 => 'Disagree', 
        3 => 'Neutral', 
        4 => 'Agree', 
        5 => 'Strongly Agree'
    ];
    return $labels[$value] ?? "N/A ($value)";
}

function get_cc_labels($value, $options_string) {
    $options = array_map('trim', explode(',', $options_string));
    return $options[$value - 1] ?? "N/A ($value)";
}

if ($format === 'pdf') {
    
    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->AddPage();
    
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'ValSyntrix Dashboard Report', 0, 1, 'C');
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 5, 'Date Generated: ' . date('Y-m-d H:i:s'), 0, 1, 'C');
    $pdf->Ln(10); 

    
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 8, 'Key Performance Indicators (KPIs)', 0, 1);
    
    $pdf->SetFont('Arial', '', 10);
    $pdf->SetFillColor(230, 230, 230); 
    
    $sql_total_users = "SELECT COUNT(user_id) AS total_users FROM tbl_user";
    $result = $conn->query($sql_total_users);
    $total_users = ($result && $row = $result->fetch_assoc()) ? $row['total_users'] : 0;
    
    $pdf->Cell(80, 7, 'Total Survey Submissions:', 1, 0, 'L', true);
    $pdf->Cell(40, 7, $total_users, 1, 1, 'C'); 
    $pdf->Ln(5);

    
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 8, 'Monthly Submissions Trend', 0, 1);
    
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(50, 7, 'Month-Year', 1, 0, 'L', true);
    $pdf->Cell(50, 7, 'Submissions Count', 1, 1, 'C', true);

    $sql_monthly = "
        SELECT DATE_FORMAT(user_date, '%Y-%m') AS month_year, 
               COUNT(user_id) AS count
        FROM tbl_user
        GROUP BY month_year
        ORDER BY month_year DESC
    ";
    $result_monthly = $conn->query($sql_monthly);
    
    $pdf->SetFont('Arial', '', 10);
    while ($row = $result_monthly->fetch_assoc()) {
        $pdf->Cell(50, 6, $row['month_year'], 1);
        $pdf->Cell(50, 6, $row['count'], 1, 1, 'C');
    }
    $pdf->Ln(5);


    
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 8, 'Survey Analytics Summary', 0, 1);
    
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->Cell(10, 6, 'ID', 1);
    $pdf->Cell(20, 6, 'Cat.', 1);
    $pdf->Cell(60, 6, 'Question Text', 1);
    $pdf->Cell(50, 6, 'Answer Option', 1);
    $pdf->Cell(15, 6, 'Count', 1);
    $pdf->Cell(15, 6, 'Pct (%)', 1, 1);
    
    $sql_questions = "
        SELECT survey_id, question_category, survey_question, survey_options
        FROM tbl_survey 
        WHERE survey_status = 1 
        ORDER BY question_category, survey_id ASC
    ";
    $result_questions = $conn->query($sql_questions);

    $pdf->SetFont('Arial', '', 7);
    
    if ($result_questions) {
        while ($question = $result_questions->fetch_assoc()) {
            $q_id = $question['survey_id'];
            $q_category = $question['question_category'];
            $q_text = $question['survey_question'];
            $q_options = $question['survey_options'];
            
            $sql_answers = "
                SELECT answer_value, COUNT(answer_value) AS count 
                FROM tbl_survey_answer 
                WHERE survey_id = ?
                GROUP BY answer_value 
                ORDER BY answer_value ASC
            ";
            $stmt_answers = $conn->prepare($sql_answers);
            $stmt_answers->bind_param("i", $q_id);
            $stmt_answers->execute();
            $result_answers = $stmt_answers->get_result();
            
            $answer_counts = [];
            $total_answers_for_q = 0;
            while ($row = $result_answers->fetch_assoc()) {
                $answer_counts[$row['answer_value']] = (int)$row['count'];
                $total_answers_for_q += (int)$row['count'];
            }
            $stmt_answers->close();

            $max_value = ($q_category === 'SQD') ? 5 : count(array_map('trim', explode(',', $q_options)));
            $max_value = max(1, $max_value);

            for ($value = 1; $value <= $max_value; $value++) {
                
                if ($q_category === 'SQD') {
                    $label = get_sqd_labels($value);
                } else {
                    $label = get_cc_labels($value, $q_options);
                }

                $count = $answer_counts[$value] ?? 0;
                $percentage = ($total_answers_for_q > 0) ? round(($count / $total_answers_for_q) * 100, 2) : 0; 
                
                $pdf->Cell(10, 5, $q_id, 1);
                $pdf->Cell(20, 5, $q_category, 1);
                
                $x = $pdf->GetX();
                $y = $pdf->GetY();
                $pdf->MultiCell(60, 5, $q_text, 1);
                $pdf->SetXY($x + 60, $y); 
                
                $pdf->Cell(50, 5, $label, 1);
                $pdf->Cell(15, 5, $count, 1, 0, 'C');
                $pdf->Cell(15, 5, $percentage . '%', 1, 1, 'C'); 

                $q_id = '';
                $q_category = '';
                $q_text = ''; 
            }
            $pdf->Ln(2); 
        }
    }

    $pdf->Output('D', 'valsyntrix_dashboard_report_' . date('Ymd_His') . '.pdf'); 
    exit;
} elseif ($format === 'arta') {
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="valsyntrix_ARTA_report_' . date('Ymd_His') . '.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    $output = fopen('php://output', 'w');
    
    fputcsv($output, ['ARTA CLIENT REPORT - ' . date('Y-m-d')]);
    
    $sql_total_users = "SELECT COUNT(user_id) AS total_users FROM tbl_user";
    $result = $conn->query($sql_total_users);
    $total_users = ($result && $row = $result->fetch_assoc()) ? $row['total_users'] : 0;
    fputcsv($output, ['Total Survey Respondents (Clients)', $total_users]);

    fputcsv($output, ['']);
    fputcsv($output, ['Negative Feedback Summary (SQD 1 or 2)']);
    fputcsv($output, ['Question ID', 'Question Text', 'Disagree Count']);

    $sql_negative = "
        SELECT 
            tq.survey_id, 
            tq.survey_question, 
            SUM(CASE WHEN ta.answer_value IN (1, 2) THEN 1 ELSE 0 END) AS disagree_count
        FROM tbl_survey_answer ta
        JOIN tbl_survey tq ON ta.survey_id = tq.survey_id
        WHERE tq.question_category = 'SQD'
        GROUP BY tq.survey_id, tq.survey_question
        HAVING disagree_count > 0
        ORDER BY disagree_count DESC
    ";
    $result_negative = $conn->query($sql_negative);
    
    while ($row = $result_negative->fetch_assoc()) {
        fputcsv($output, [
            $row['survey_id'], 
            $row['survey_question'], 
            $row['disagree_count']
        ]);
    }
    
    fclose($output);
    exit;

} else {
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="valsyntrix_full_dashboard_report_' . date('Ymd_His') . '.csv"');
    header('Pragma: no-cache');
    header('Expires: 0');

    $output = fopen('php://output', 'w');
    
    fputcsv($output, ['']);
    fputcsv($output, ['KEY PERFORMANCE INDICATORS']);
    fputcsv($output, ['Metric', 'Value']);
    
    $sql_total_users = "SELECT COUNT(user_id) AS total_users FROM tbl_user";
    $result = $conn->query($sql_total_users);
    $total_users = ($result && $row = $result->fetch_assoc()) ? $row['total_users'] : 0;
    fputcsv($output, ['Total Survey Submissions', $total_users]);

    fputcsv($output, ['']);
    fputcsv($output, ['MONTHLY SUBMISSIONS TREND']);
    fputcsv($output, ['Month-Year', 'Submissions Count']);

    $sql_monthly = "
        SELECT DATE_FORMAT(user_date, '%Y-%m') AS month_year, 
               COUNT(user_id) AS count
        FROM tbl_user
        GROUP BY month_year
        ORDER BY month_year DESC
    ";
    $result_monthly = $conn->query($sql_monthly);
    
    if ($result_monthly) {
        while ($row = $result_monthly->fetch_assoc()) {
            fputcsv($output, [$row['month_year'], $row['count']]);
        }
    }

    fputcsv($output, ['']);
    fputcsv($output, ['SURVEY ANALYTICS SUMMARY']);
    fputcsv($output, ['Question ID', 'Category', 'Question Text', 'Answer Option', 'Count', 'Percentage']);

    $sql_questions = "
        SELECT survey_id, question_category, survey_question, survey_options
        FROM tbl_survey 
        WHERE survey_status = 1 
        ORDER BY question_category, survey_id ASC
    ";
    $result_questions = $conn->query($sql_questions);
    
    if ($result_questions) {
        while ($question = $result_questions->fetch_assoc()) {
            $q_id = $question['survey_id'];
            $q_category = $question['question_category'];
            $q_text = $question['survey_question'];
            $q_options = $question['survey_options'];
            
            $sql_answers = "
                SELECT answer_value, COUNT(answer_value) AS count 
                FROM tbl_survey_answer 
                WHERE survey_id = ?
                GROUP BY answer_value 
                ORDER BY answer_value ASC
            ";
            $stmt_answers = $conn->prepare($sql_answers);
            $stmt_answers->bind_param("i", $q_id);
            $stmt_answers->execute();
            $result_answers = $stmt_answers->get_result();
            
            $answer_counts = [];
            $total_answers_for_q = 0;
            while ($row = $result_answers->fetch_assoc()) {
                $answer_counts[$row['answer_value']] = (int)$row['count'];
                $total_answers_for_q += (int)$row['count'];
            }
            $stmt_answers->close();

            $max_value = ($q_category === 'SQD') ? 5 : count(array_map('trim', explode(',', $q_options)));
            $max_value = max(1, $max_value);

            for ($value = 1; $value <= $max_value; $value++) {
                
                if ($q_category === 'SQD') {
                    $label = get_sqd_labels($value);
                } else {
                    $label = get_cc_labels($value, $q_options);
                }

                $count = $answer_counts[$value] ?? 0;
                $percentage = ($total_answers_for_q > 0) ? round(($count / $total_answers_for_q) * 100, 2) : 0; 
                
                fputcsv($output, [
                    $q_id, 
                    $q_category, 
                    $q_text, 
                    $label, 
                    $count, 
                    $percentage . '%'
                ]);

                $q_id = '';
                $q_category = '';
                $q_text = ''; 
            }
        }
    }
    
    fclose($output);
    exit;
}
?>