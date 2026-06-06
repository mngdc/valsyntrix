<?php

ob_start(); 

include 'db_connect.php';
include 'C:/xampp/htdocs/valsyntrix-appdev/assets/pdf/fpdf.php';

$all_allowed_columns = [
    'user_type' => 'Client Type',
    'user_date' => 'Date/Time',
    'user_age' => 'Age',
    'user_sex' => 'Sex',
    'user_residency' => 'Region of Residence',
    'user_serviceAvail' => 'Service Availed',
    'user_email' => 'Email',
];

$explicit_services = [
    "Business Permit", "Building Permit", "Community Tax Certificate (Cedula)",
    "Civil Registry Services", "Health Services", "Social Services"
];


function sanitize_columns($columns_string, $allowed_columns_map) {
    if (empty($columns_string)) {
        return array_keys($allowed_columns_map); 
    }
    
    $requested_columns = explode(',', $columns_string);
    $safe_columns = [];
    
    foreach ($requested_columns as $col) {
        $col = trim($col);
        
        if (array_key_exists($col, $allowed_columns_map)) {
            $safe_columns[] = $col;
        } elseif ($col === 'time_period') {
             
        }
    }
    
    if (in_array('time_period', $requested_columns) && !in_array('user_date', $safe_columns)) {
        $safe_columns[] = 'user_date'; 
    }
    
    return array_unique(empty($safe_columns) ? array_keys($allowed_columns_map) : $safe_columns);
}


$allowed_formats = ['excel', 'csv', 'pdf', 'suggestions_report']; 
$format = isset($_GET['format']) ? strtolower($_GET['format']) : 'excel'; 
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$clientFilter = isset($_GET['clientFilter']) ? $conn->real_escape_string($_GET['clientFilter']) : '';
$sexFilter = isset($_GET['sexFilter']) ? $conn->real_escape_string($_GET['sexFilter']) : '';
$regionFilter = isset($_GET['regionFilter']) ? $conn->real_escape_string($_GET['regionFilter']) : '';
$serviceFilter = isset($_GET['serviceFilter']) ? $conn->real_escape_string($_GET['serviceFilter']) : '';
$dateFilter = isset($_GET['dateFilter']) ? $conn->real_escape_string($_GET['dateFilter']) : '';
$selected_columns_string = isset($_GET['columns']) ? $_GET['columns'] : '';
$safe_columns = sanitize_columns($selected_columns_string, $all_allowed_columns);

$sql_select = empty($safe_columns) ? '*' : implode(', ', $safe_columns);


$sql_where_parts = [];
if (!empty($dateFilter)) {
    $sql_where_parts[] = "DATE(user_date) = '{$dateFilter}'";
}

if (!empty($clientFilter)) {
    $sql_where_parts[] = "user_type = '{$clientFilter}'";
}

if (!empty($sexFilter)) {
    $db_sex_value = (strtolower($sexFilter) === 'male') ? 1 : 0;
    $sql_where_parts[] = "user_sex = '{$db_sex_value}'";
}

if (!empty($regionFilter)) {
    $sql_where_parts[] = "user_residency = '{$regionFilter}'";
}

if (!empty($serviceFilter)) {
    if (strtolower($serviceFilter) === 'other') {
        $other_list = "'" . implode("', '", $explicit_services) . "'";
        $sql_where_parts[] = "user_serviceAvail NOT IN ({$other_list})";
    } else {
        $sql_where_parts[] = "user_serviceAvail = '{$serviceFilter}'";
    }
}

if (!empty($search)) {
    $search_condition = "(user_type LIKE '%{$search}%' OR user_residency LIKE '%{$search}%' OR user_serviceAvail LIKE '%{$search}%' OR user_suggestion LIKE '%{$search}%' OR user_email LIKE '%{$search}%')";
    $sql_where_parts[] = $search_condition;
}

if (!in_array($format, $allowed_formats)) {
    die("Invalid export format."); 
}

$sql_where = count($sql_where_parts) > 0 ? ' WHERE ' . implode(' AND ', $sql_where_parts) : '';


$sort_column = isset($_GET['sort']) ? $_GET['sort'] : 'user_date';
$sort_order = isset($_GET['order']) ? strtoupper($_GET['order']) : 'DESC';

$sql_order = " ORDER BY {$sort_column} {$sort_order}";


$sql = "SELECT {$sql_select} FROM tbl_user {$sql_where} {$sql_order}";

$result = $conn->query($sql);


if ($result && $result->num_rows > 0) {
    if ($format === 'excel' || $format === 'csv' || $format === 'suggestions_report') {
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="data_export_' . date('Ymd_His') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        $header_row = [];
        $include_time_period = $selected_columns_string !== '' && strpos($selected_columns_string, 'time_period') !== false;

        foreach ($safe_columns as $col) {
             
             if ($col === 'user_date' && $include_time_period) continue; 

             $header_row[] = $all_allowed_columns[$col];
        }
        
        if ($include_time_period) {
             $header_row[] = 'Time Period';
        }

        fputcsv($output, $header_row);

        
        while ($row = $result->fetch_assoc()) {
            $data_row = [];
            
            foreach ($safe_columns as $col) {
                $value = $row[$col];
                
                if ($col === 'user_date') {
                    $datetime_obj = new DateTime($value);
                    $date_display = $datetime_obj->format('Y-m-d');
                    
                    if ($include_time_period) {
                        continue; 
                    }
                    $value = $date_display;
                }
                
                if ($col === 'user_sex') {
                    
                    $value = ($value == 1) ? "Male" : "Female";
                }
                
                $data_row[] = $value;
            }

            
            if ($include_time_period && isset($row['user_date'])) {
                $datetime_obj = new DateTime($row['user_date']);
                
                if (in_array('user_date', $safe_columns)) {
                     
                     if (!in_array('user_date', explode(',', $selected_columns_string))) {
                         $data_row[] = $datetime_obj->format('Y-m-d'); 
                     }
                }
                $data_row[] = $datetime_obj->format('h:i A'); 
            }

            fputcsv($output, $data_row);
        }
        
        fclose($output);
        
    } elseif ($format === 'pdf' || $format === 'suggestions_report') {
        
        
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial','B',12); 
        
        $header_map = [];
        $header_row = [];
        $include_time_period = $selected_columns_string !== '' && strpos($selected_columns_string, 'time_period') !== false;

        foreach ($safe_columns as $col) {
            if ($col === 'user_date' && $include_time_period) continue;
            $header_row[] = $all_allowed_columns[$col];
        }
        if ($include_time_period) {
            $header_row[] = 'Time Period';
        }
        
        $col_width = floor(180 / count($header_row)); 
        
        foreach($header_row as $col) {
            $pdf->Cell($col_width, 7, $col, 1, 0, 'C');
        }
        $pdf->Ln(); 
        $pdf->SetFont('Arial','',10); 

        
        while ($row = $result->fetch_assoc()) {
            
            
            foreach ($safe_columns as $col) {
                $value = $row[$col];

                
                if ($col === 'user_date') {
                    $datetime_obj = new DateTime($value);
                    $value = $datetime_obj->format('Y-m-d');
                    if ($include_time_period) {
                        continue; 
                    }
                } elseif ($col === 'user_sex') {
                    $value = ($value == 1) ? "Male" : "Female";
                }
                
                
                $pdf->Cell($col_width, 6, $value, 1);
            }

            
            if ($include_time_period && isset($row['user_date'])) {
                $datetime_obj = new DateTime($row['user_date']);
                $time_display = $datetime_obj->format('h:i A');

                if (in_array('user_date', $safe_columns) && !in_array('user_date', explode(',', $selected_columns_string))) {
                     
                     $pdf->Cell($col_width, 6, $datetime_obj->format('Y-m-d'), 1);
                }
                $pdf->Cell($col_width, 6, $time_display, 1);
            }

            $pdf->Ln(); 
        }

        
        $pdf->Output('D', 'data_export_' . date('Ymd_His') . '.pdf');
        
        $buffer = ob_get_clean(); 
        if (empty($buffer)) {
            
            die("PDF generation failed silently. Check FPDF Output settings or Apache logs.");
        } else {
            
            die("PDF Generation Failed. Output before headers detected: " . htmlspecialchars($buffer));
        }
    } else {
        echo "Invalid export format."; 
    }
} else {
    echo "No data found matching the current filters.";
}

$conn->close();
ob_end_flush();
?>