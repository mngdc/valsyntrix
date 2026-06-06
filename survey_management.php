<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ValSyntrix Survey Management</title>
    <link rel="stylesheet" href="survey_management.css">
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
                <a href="data_viewer.php" class="nav-item">
                    <img src="assets/viewer_icon.png" alt="Data Viewer" class="nav-icon">
                    <span class="nav-text">Data Viewer</span>
                </a>
                <a href="survey_management.php" class="nav-item active">
                    <img src="assets/survey_icon.png" alt="Survey Management" class="nav-icon">
                    <span class="nav-text">Survey <br>Management</span>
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
                <h2 class="surveyh2">Survey <br>Management</h2>
                <div class="welcome-box">Welcome, Admin!</div>
            </header>

            <div class="toolbar">
                <div class="filters">
                    <div class="search-input">
                        <img src="assets/search_icon.png" alt="Search Icon" class="searchIcon">
                        <input type="text" id="searchInput" placeholder="Search questions">
                    </div>
                    <select id="statusFilter">
                        <option value="">All Statuses</option>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>

                    <button class="filter-btn" id="filter-cc-btn">CC Questions</button>
                    <button class="filter-btn" id="filter-sqd-btn">SQD Questions</button>

                    <!-- Question Sorter -->
                    <div class="sort-control">
                        <button class="sort-btn" id="sort-alpha-btn" title="Sort A-Z">
                            <img src="assets/question_icon.png" alt="Sort"
                                style="width:16px; height:16px; margin-right:6px;">
                            Question
                        </button>
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="action-btn create" id="create-btn">CREATE</button>
                    <button class="action-btn edit" id="edit-btn" disabled>EDIT</button>
                    <button class="action-btn view" id="view-btn" disabled>VIEW</button>
                </div>
            </div>

            <div class="data-table" id="dataTable">
                <div class="table-header survey-header">
                    <div class="header-cell narrow" style="text-align: center;">#</div>
                    <div class="header-cell question-column">Question</div>
                    <div class="header-cell status-column">Status</div>
                </div>


            </div>
        </main>
    </div>

    <div id="surveyModal" class="custom-modal-overlay" style="display: none;">
        <div class="custom-modal-content">
            <h2 id="modalTitle" class="gradient-text">Create New Survey Question</h2>
            <form id="surveyForm">
                <div class="form-group">
                    <label for="surveyQuestion">Question Text:</label>
                    <textarea id="surveyQuestion" required></textarea>
                </div>

                <div class="form-group">
                    <label for="questionType">Question Type:</label>
                    <select id="questionType" required>
                        <option value="CC">CC</option>
                        <option value="SQD">SQD</option>
                    </select>
                </div>

                <div id="optionsGroup" class="form-group" style="display:none;">
                    <label for="surveyOptions">Options (Comma-Separated):</label>
                    <textarea id="surveyOptions" rows="3"></textarea>
                </div>

                <div class="form-group status-toggle">
                    <label for="isActive">Active Status:</label>
                    <input type="checkbox" id="isActive" checked>
                </div>

                <div class="modal-actions">
                    <button type="submit" class="action-btn save">SAVE</button>
                    <button type="button" class="action-btn cancel" onclick="closeModal()">CANCEL</button>
                </div>
            </form>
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
    <script src="survey_management_script.js"></script>
</body>

</html>