<?php
// Data Viewer with sortable Date control in the toolbar
include 'db_connect.php';

$allowed_columns = ['user_date', 'user_type', 'user_age', 'user_residency'];
$allowed_orders = ['ASC', 'DESC'];

$sort_column = isset($_GET['sort']) && in_array($_GET['sort'], $allowed_columns) ? $_GET['sort'] : 'user_date';
$sort_order = isset($_GET['order']) && in_array(strtoupper($_GET['order']), $allowed_orders) ? strtoupper($_GET['order']) : 'DESC';

function get_sort_link($column, $label, $current_sort, $current_order, $icon_path = null)
{
    $new_order = 'ASC';
    $arrow = '';
    if ($column === $current_sort) {
        $new_order = ($current_order === 'ASC') ? 'DESC' : 'ASC';
        $arrow = $current_order === 'ASC' ? ' ▲' : ' ▼';
    }
    $qs = $_GET;
    $qs['sort'] = $column;
    $qs['order'] = $new_order;
    $query = http_build_query($qs);
    $href = htmlspecialchars(basename($_SERVER['PHP_SELF']) . '?' . $query);
    $icon_html = '';
    if ($icon_path) {
        $icon_html = "<img src='{$icon_path}' alt='{$label} Icon' class='sort-icon' style='width:16px;vertical-align:middle;margin-right:6px;'>";
    }
    return "<a href=\"{$href}\" class=\"sort-link\" style=\"font-weight:500; text-decoration:none;\">{$icon_html}" . htmlspecialchars($label) . "{$arrow}</a>";
}

$sql = "SELECT user_id, user_type, user_date, user_age, user_sex, user_residency, user_serviceAvail, user_suggestion, user_email
        FROM tbl_user
        ORDER BY {$sort_column} {$sort_order}";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ValSyntrix Data Viewer</title>
    <link rel="stylesheet" href="data_viewer.css">
    <style>
        .sort-link {
            color: inherit;
        }

        .sort-link img.sort-icon {
            width: 16px;
            height: 16px;
        }

        .toolbar .sort-control {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="logo-section">
                <img src="assets/valenzuela_logo.png" alt="Valenzuela Logo" class="city-logo">
            </div>
            <nav class="nav-menu">
                <a href="admin_management.php" class="nav-item">
                    <img src="assets/admin_icon.png" alt="Admin" class="nav-icon">
                    <span class="nav-text">Admin <br>Management</span>
                </a>
                <a href="dashboard.html" class="nav-item">
                    <img src="assets/dashboard_icon.png" alt="Dashboard" class="nav-icon">
                    <span class="nav-text">Dashboard</span>
                </a>
                <a href="data_viewer.php" class="nav-item active">
                    <img src="assets/viewer_icon.png" alt="Data Viewer" class="nav-icon">
                    <span class="nav-text">Data Viewer</span>
                </a>
                <a href="survey_management.php" class="nav-item">
                    <img src="assets/survey_icon.png" alt="Survey Management" class="nav-icon">
                    <span class="nav-text">Survey Management</span>
                </a>
                <a href="#" id="logoutTrigger" class="nav-item">
                    <img src="assets/logout_icon.png" alt="Logout" class="nav-icon">
                    <span class="nav-text">Logout</span>
                </a>
            </nav>
            <div class="sidebar-bg-overlay"></div>
        </aside>

        <main class="main-content">
            <header class="page-header">
                <h2 class="datah2">Data Viewer</h2>
                <div class="welcome-box">Welcome, Admin!</div>
            </header>

            <div class="toolbar">
                <div class="filters">
                    <div class="search-input">
                        <img src="assets/search_icon.png" alt="Search Icon" class="searchIcon">
                        <input type="text" id="searchInput" placeholder="Search" oninput="filterTable()">
                    </div>
                    <select id="clientFilter" class="client-filter" onchange="filterTable()">
                        <option value="" disabled selected>Client Type</option>
                        <option value="">All</option>
                        <option value="Citizen">Citizen</option>
                        <option value="Business">Business</option>
                        <option value="Government">Government</option>
                    </select>

                    <div class="sort-control active">
                        <?php echo get_sort_link('user_date', 'Date', $sort_column, $sort_order, 'assets/calendar_icon.png'); ?>
                    </div>
                    <select id="sexFilter" class="sex-filter" onchange="filterTable()">
                        <option value="" disabled selected>Sex</option>
                        <option value="">All</option>
                        <option value="female">Female</option>
                        <option value="male">Male</option>
                    </select>
                    <select id="regionFilter" class="region-filter" onchange="filterTable()">
                        <option value="" disabled selected>Region</option>
                        <option value="">All</option>
                        <option value="Arkong Bato">Arkong Bato</option>
                        <option value="Bagbaguin">Bagbaguin</option>
                        <option value="Balangkas">Balangkas</option>
                        <option value="Bignay">Bignay</option>
                        <option value="Bisig">Bisig</option>
                        <option value="Canumay East">Canumay East</option>
                        <option value="Canumay West">Canumay West</option>
                        <option value="Coloong">Coloong</option>
                        <option value="Dalandanan">Dalandanan</option>
                        <option value="Gen. T. de Leon">Gen. T. de Leon</option>
                        <option value="Isla">Isla</option>
                        <option value="Karuhatan">Karuhatan</option>
                        <option value="Lawang Bato">Lawang Bato</option>
                        <option value="Lingunan">Lingunan</option>
                        <option value="Malandan">Malandan</option>
                        <option value="Malinta">Malinta</option>
                        <option value="Palasan">Palasan</option>
                        <option value="Parada">Parada</option>
                        <option value="Pariancillo Villa">Pariancillo Villa</option>
                        <option value="Paso de Blas">Paso de Blas</option>
                        <option value="Pasolo">Pasolo</option>
                        <option value="Pulo">Pulo</option>
                        <option value="Punturin">Punturin</option>
                        <option value="Rincon">Rincon</option>
                        <option value="Tagalag">Tagalag</option>
                        <option value="Ugong">Ugong</option>
                        <option value="Veinte Reales">Veinte Reales</option>
                        <option value="Wawang">Wawang Pulo</option>
                    </select>
                    <select id="serviceFilter" class="service-filter" onchange="filterTable()">
                        <option value="" disabled selected>Service Availed</option>
                        <option value="">All</option>
                        <option value="Business Permit">Business Permit</option>
                        <option value="Building Permit">Building Permit</option>
                        <option value="Community Tax Certificate (Cedula)">Community Tax Certificate (Cedula)</option>
                        <option value="Civil Registry Services">Civil Registry Services</option>
                        <option value="Health Services">Health Services</option>
                        <option value="Social Services">Social Services</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <button class="export-btn red-export" onclick="showExportColumnModal()">EXPORT</button>
            </div>

            <div class="data-table" id="dataTable">
                <div class="table-header viewer-header">
                    <div class="header-cell">Client Type</div>
                    <div class="header-cell">Date</div>
                    <div class="header-cell">Age</div>
                    <div class="header-cell">Sex</div>
                    <div class="header-cell">Region of Residence</div>
                    <div class="header-cell">Service Availed</div>
                    <div class="header-cell">Time Period</div>
                </div>

                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $user_id = htmlspecialchars($row["user_id"]);
                        $sex_display = ($row["user_sex"] == 1) ? "Male" : "Female";
                        $datetime_obj = new DateTime($row["user_date"]);
                        $date_display = $datetime_obj->format('Y-m-d');
                        $time_period = $datetime_obj->format('h:i A');
                        echo '<div class="data-row" data-user-id="' . $user_id . '" onclick="viewSurveyAnswers(' . $user_id . ')">';
                        echo '<div class="data-cell">' . htmlspecialchars($row["user_type"]) . '</div>';
                        echo '<div class="data-cell">' . htmlspecialchars($date_display) . '</div>';
                        echo '<div class="data-cell">' . htmlspecialchars($row["user_age"]) . '</div>';
                        echo '<div class="data-cell">' . htmlspecialchars($sex_display) . '</div>';
                        echo '<div class="data-cell">' . htmlspecialchars($row["user_residency"]) . '</div>';
                        echo '<div class="data-cell">' . htmlspecialchars($row["user_serviceAvail"]) . '</div>';
                        echo '<div class="data-cell">' . htmlspecialchars($time_period) . '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="data-row no-data"><div class="data-cell" style="width: 100%; text-align: center; padding: 10px;">No user data found.</div></div>';
                }
                $conn->close();
                ?>
            </div>
        </main>
        <div id="exportColumnModal" class="export-modal-overlay">
            <div class="export-modal-content">
                <h3>Export Settings</h3>
                <p style="margin-top: 15px; margin-bottom: 5px; font-weight: bold;">Filter by Specific Date (Optional):
                </p>
                <input type="date" id="exportSpecificDate"
                    style="padding: 5px; width: 100%; border: 1px solid #ccc; border-radius: 4px;">
                <p>Select columns to include in the export:</p>
                <div class="column-selection" id="columnCheckboxes">
                    <label><input type="checkbox" value="user_type" checked> Client Type</label>
                    <label><input type="checkbox" value="user_date_time_only" checked> Time Period</label>
                    <label><input type="checkbox" value="user_age" checked> Age</label>
                    <label><input type="checkbox" value="user_sex" checked> Sex</label>
                    <label><input type="checkbox" value="user_residency" checked> Region of Residence</label>
                    <label><input type="checkbox" value="user_serviceAvail" checked> Service Availed</label>
                    <label><input type="checkbox" value="user_date_time" checked> Time Period</label>
                    <label><input type="checkbox" value="user_suggestion"> Suggestion</label>
                    <label><input type="checkbox" value="user_email"> Email</label>
                </div>

                <p style="margin-top: 15px;">Select format:</p>
                <select id="exportFormatSelect" style="padding: 5px; width: 100%;">
                    <option value="excel">CSV/Excel Data</option>
                    <option value="pdf">PDF Report</option>
                </select>

                <div class="modal-actions">
                    <button type="button" id="cancelExport">CANCEL</button>
                    <button type="button" id="confirmExport">EXPORT DATA</button>
                </div>
            </div>
        </div>
        <div id="surveyAnswersModal" class="export-modal-overlay">
            <div class="export-modal-content" style="width: 500px;">
                <h3 id="modalHeader">Survey Answers for Entry #<span id="surveyUserId"></span></h3>
                <div id="surveyAnswersContent" style="max-height: 400px; overflow-y: auto;">
                    <p style="text-align: center;">Loading...</p>
                </div>
                <div class="modal-actions">
                    <button type="button" id="closeSurveyModal">CLOSE</button>
                </div>
            </div>
        </div>
    </div>
    <div id="logoutModal" class="modal-logout-overlay">
        <div class="modal-logout-content">
            <h3>Confirm Logout</h3>
            <p>Are you sure you want to log out?</p>
            <div class="modal-logout-actions">
                <button type="button" id="cancelLogout">CANCEL</button>
                <button type="button" id="confirmLogout">LOGOUT</button>
            </div>
        </div>
    </div>

    <script>
        const EXPLICIT_SERVICES = [
            "business permit",
            "building permit",
            "community tax certificate (cedula)",
            "civil registry services",
            "health services",
            "social services"
        ];
        function filterTable() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const clientFilter = document.getElementById('clientFilter').value.toLowerCase();
            const sexFilter = document.getElementById('sexFilter').value.toLowerCase();
            const regionFilter = document.getElementById('regionFilter').value.toLowerCase();
            const serviceFilter = document.getElementById('serviceFilter').value.toLowerCase();

            const dataTable = document.getElementById('dataTable');
            if (!dataTable) return;

            const rows = dataTable.querySelectorAll('.data-row');

            rows.forEach(row => {
                if (row.classList.contains('viewer-header') || row.classList.contains('no-data')) return;

                // Get cell values (0-indexed)
                const clientTypeCell = row.querySelector('.data-cell:nth-child(1)');
                const sexCell = row.querySelector('.data-cell:nth-child(4)');
                const regionCell = row.querySelector('.data-cell:nth-child(5)');
                const serviceCell = row.querySelector('.data-cell:nth-child(6)');

                const rowText = row.textContent.toLowerCase();

                let matchesSearch = true;
                let matchesClient = true;
                let matchesSex = true;
                let matchesRegion = true;
                let matchesService = true;

                if (searchInput) {
                    matchesSearch = rowText.includes(searchInput);
                }

                if (clientFilter) {
                    if (clientTypeCell) {
                        matchesClient = clientTypeCell.textContent.toLowerCase() === clientFilter;
                    }
                }

                if (sexFilter) {
                    if (sexCell) {
                        matchesSex = sexCell.textContent.toLowerCase() === sexFilter;
                    }
                }

                if (regionFilter) {
                    if (regionCell) {
                        matchesRegion = regionCell.textContent.toLowerCase() === regionFilter;
                    }
                }

                if (serviceFilter && serviceCell) {
                    const actualService = serviceCell.textContent.toLowerCase();

                    if (serviceFilter === 'other') {
                        matchesService = !EXPLICIT_SERVICES.includes(actualService);
                    } else {
                        matchesService = actualService === serviceFilter;
                    }
                }

                const shouldShow = matchesSearch && matchesClient && matchesSex && matchesRegion && matchesService;

                if (shouldShow) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        }
        const surveyAnswersModal = document.getElementById('surveyAnswersModal');
        const closeSurveyModal = document.getElementById('closeSurveyModal');

        closeSurveyModal.addEventListener('click', () => {
            surveyAnswersModal.style.display = 'none';
        });

        function viewSurveyAnswers(userId) {
            document.getElementById('surveyUserId').textContent = userId;
            document.getElementById('surveyAnswersContent').innerHTML = '<p style="text-align: center;">Loading survey answers...</p>';
            surveyAnswersModal.style.display = 'flex';

            fetch('fetch_user_answers.php?user_id=' + userId)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok: ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    let htmlContent = '';

                    if (data.status === 'success' && data.basic_info) {
                        const info = data.basic_info;

                        htmlContent += '<h4>User Profile</h4>';
                        htmlContent += '<strong>Client Type:</strong> ' + info.user_type + '<br>';
                        htmlContent += '<strong>Date of Survey:</strong> ' + new Date(info.user_date).toLocaleDateString() + '<br>';
                        htmlContent += '<strong>Age:</strong> ' + info.user_age + '<br>';
                        htmlContent += '<strong>Sex:</strong> ' + (info.user_sex == 1 ? 'Male' : 'Female') + '<br>';
                        htmlContent += '<strong>Region:</strong> ' + info.user_residency + '<br>';
                        htmlContent += '<strong>Service Availed:</strong> ' + info.user_serviceAvail + '<br>';
                        htmlContent += '<hr>';

                        if (data.detailed_answers && data.detailed_answers.length > 0) {
                            let currentCategory = '';

                            data.detailed_answers.forEach(answer => {
                                if (answer.question_category !== currentCategory) {
                                    currentCategory = answer.question_category;
                                    htmlContent += `<h4 style="margin-top: 15px;">Question Category: ${currentCategory}</h4>`;
                                }

                                htmlContent += `
                            <p style="margin: 5px 0 10px 0; padding-left: 10px;">
                                <strong>Question:</strong> ${answer.survey_question}<br>
                                <strong>Answer:</strong> <span style="font-weight: bold; color: #C0392B;">${answer.answer_value}</span>
                            </p>
                        `;
                            });
                        } else {
                            htmlContent += '<h4>Survey Details</h4><p>No detailed answers found for this entry.</p>';
                        }

                        htmlContent += '<hr>';
                        htmlContent += '<h4>Suggestions & Contact</h4>';
                        htmlContent += '<strong>Suggestion:</strong> ' + (info.user_suggestion || 'N/A') + '<br>';
                        htmlContent += '<strong>Email:</strong> ' + (info.user_email || 'N/A') + '<br>';

                    } else {
                        htmlContent = '<p style="color: red;">' + (data.message || 'Error fetching user data. Check console for details.') + '</p>';
                    }
                    document.getElementById('surveyAnswersContent').innerHTML = htmlContent;
                })
                .catch(error => {
                    console.error('AJAX Error:', error);
                    document.getElementById('surveyAnswersContent').innerHTML = '<p style="color: red;">Could not connect to server or process data.</p>';
                });
        }
        const exportColumnModal = document.getElementById('exportColumnModal');
        const cancelExport = document.getElementById('cancelExport');
        const confirmExport = document.getElementById('confirmExport');

        function showExportColumnModal() {
            exportColumnModal.style.display = 'flex';
        }

        function hideExportColumnModal() {
            exportColumnModal.style.display = 'none';
        }

        cancelExport.addEventListener('click', hideExportColumnModal);

        confirmExport.addEventListener('click', () => {
            const format = document.getElementById('exportFormatSelect').value;
            performExport(format);
            hideExportColumnModal();
        });

        function getSelectedColumns() {
            const checkboxes = document.querySelectorAll('#columnCheckboxes input[type="checkbox"]:checked');
            const columns = Array.from(checkboxes).map(cb => cb.value);
            return columns.join(','); 
        }

        function performExport(format) {
            const searchInput = document.getElementById('searchInput').value;
            const clientFilter = document.getElementById('clientFilter').value;
            const sexFilter = document.getElementById('sexFilter').value;
            const regionFilter = document.getElementById('regionFilter').value;
            const serviceFilter = document.getElementById('serviceFilter').value;
            const selectedColumns = getSelectedColumns(); 
            const specificDate = document.getElementById('exportSpecificDate').value; 
            if (!selectedColumns) {
                alert("Please select at least one column to export.");
                return;
            }

            let exportUrl = 'export_dashboard.php?format=' + format;

            if (searchInput) exportUrl += '&search=' + encodeURIComponent(searchInput);
            if (clientFilter) exportUrl += '&clientFilter=' + encodeURIComponent(clientFilter);
            if (sexFilter) exportUrl += '&sexFilter=' + encodeURIComponent(sexFilter);
            if (regionFilter) exportUrl += '&regionFilter=' + encodeURIComponent(regionFilter);
            if (serviceFilter) exportUrl += '&serviceFilter=' + encodeURIComponent(serviceFilter);
            if (specificDate) {
                exportUrl += '&dateFilter=' + encodeURIComponent(specificDate);
            }
            exportUrl += '&columns=' + encodeURIComponent(selectedColumns); 

            if (<?php echo json_encode($sort_column); ?>) exportUrl += '&sort=' + encodeURIComponent(<?php echo json_encode($sort_column); ?>) + '&order=' + encodeURIComponent(<?php echo json_encode($sort_order); ?>);

            window.location.href = exportUrl;
        }

        const logoutTrigger = document.getElementById('logoutTrigger');
        const logoutModal = document.getElementById('logoutModal');
        const confirmLogout = document.getElementById('confirmLogout');
        const cancelLogout = document.getElementById('cancelLogout');

        logoutTrigger.addEventListener('click', (e) => {
            e.preventDefault(); 
            logoutModal.style.display = 'flex';
        });

        cancelLogout.addEventListener('click', () => {
            logoutModal.style.display = 'none';
        });

        confirmLogout.addEventListener('click', () => {
            window.location.href = 'logout.php';
        });

        window.addEventListener('click', (e) => {
            if (e.target === logoutModal) {
                logoutModal.style.display = 'none';
            }
            if (e.target === exportColumnModal) {
                hideExportColumnModal();
            }
            if (e.target === surveyAnswersModal) {
                surveyAnswersModal.style.display = 'none';
            }
        });
    </script>
</body>

</html>