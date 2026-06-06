<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_management.php");
    exit();
}

include 'db_connect.php';

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$sort_column = $_GET['sort'] ?? 'admin_fullName'; 
$sort_order = $_GET['order'] ?? 'ASC'; 

$allowed_columns = ['admin_fullName', 'admin_joinedDate', 'admin_lastActive', 'admin_email', 'admin_age', 'admin_role'];
$allowed_orders = ['ASC', 'DESC'];

if (!in_array($sort_column, $allowed_columns)) {
    $sort_column = 'admin_fullName'; 
}

if (!in_array(strtoupper($sort_order), $allowed_orders)) {
    $sort_order = 'ASC'; 
}

$admin_id = intval($_SESSION['admin_id']);
$update_sql = "UPDATE tbl_admin SET admin_status = 1, admin_lastActive = NOW() WHERE admin_id = ?";

if ($stmt = $conn->prepare($update_sql)) {
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $stmt->close();
}

$sql = "SELECT admin_id, admin_fullName, admin_email, admin_age, admin_status, admin_role, admin_joinedDate, admin_lastActive 
        FROM tbl_admin 
        ORDER BY $sort_column $sort_order"; 

$result = $conn->query($sql);

if (!$result) {
    die("Error retrieving data: " . $conn->error);
}

function get_sort_link($column, $display_name, $current_sort_col, $current_sort_order, $icon_path = null)
{
    $new_order = 'ASC';
    $arrow = '<span class="sort-arrow"></span>'; 

    if ($column === $current_sort_col) {
        $new_order = (strtoupper($current_sort_order) === 'ASC') ? 'DESC' : 'ASC';
    }

    $link = "admin_management.php?sort={$column}&order={$new_order}";

    $icon_html = '';
    if ($icon_path) {
        $icon_html = "<img src='{$icon_path}' alt='{$display_name} Icon' class='sort-icon'>";
    }

    $active_class = ($column === $current_sort_col) ? ' active-sort-btn' : '';

    return "<a href='{$link}' class='toolbar-sort-btn{$active_class}' data-sort-column='{$column}'>{$icon_html} {$display_name} {$arrow}</a>";
}

ob_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ValSyntrix Admin Management</title>
    <link rel="stylesheet" href="admin_management.css">
</head>

<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="logo-section">
                <img src="assets/valenzuela_logo.png" alt="Valenzuela Logo" class="city-logo">
            </div>

            <nav class="nav-menu">
                <a href="admin_management.php" class="nav-item active">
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
                <h2 class="adminh2">Admin <br>Management</h2>
                <div class="welcome-box">Welcome, Admin!</div>
            </header>

            <div class="toolbar">
                <div class="filters">
                    <div class="search-input">
                        <img src="assets/search_icon.png" alt="Search Icon" class="searchIcon">
                        <input type="text" id="adminSearchInput" placeholder="Search">
                    </div>
                    <select id="statusFilter">
                        <option value="">All Statuses</option>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>

                    <?php echo get_sort_link('admin_fullName', 'Full Name', $sort_column, $sort_order, 'assets/name_icon.png'); ?>

                    <?php echo get_sort_link('admin_joinedDate', 'Date', $sort_column, $sort_order, 'assets/calendar_icon.png'); ?>

                </div>

                <div class="toolbar-actions">
                    <button class="create-btn" id="createAdminBtn">CREATE ADMIN</button>
                    <button class="export-btn" id="exportBtn">EXPORT</button>
                </div>
            </div>

            <div class="data-table">
                <div class="table-header">
                    <div class="header-cell">Full Name</div>
                    <div class="header-cell">Email</div>
                    <div class="header-cell">Age</div>
                    <div class="header-cell">Status</div>
                    <div class="header-cell">Role</div>
                    <div class="header-cell">Joined Date</div>
                    <div class="header-cell">Last Active</div>
                </div>

                <?php
                $inactivity_threshold_seconds = 300; 
                $current_time = time();
                $logged_in_admin_id = isset($_SESSION['admin_id']) ? intval($_SESSION['admin_id']) : 0;

                if ($result->num_rows > 0) {

                    while ($row = $result->fetch_assoc()) {

                        $row_admin_id = intval($row['admin_id']);
                        $last_active_timestamp = strtotime($row['admin_lastActive']);

                        $status_text = 'Inactive';
                        $status_class = 'status-inactive';

                        if ($row_admin_id === $logged_in_admin_id) {
                            $status_text = 'Active';
                            $status_class = 'status-active';
                        }
                        else if ($last_active_timestamp !== false && ($current_time - $last_active_timestamp) <= $inactivity_threshold_seconds) {
                            $status_text = 'Active';
                            $status_class = 'status-active';
                        }
                
                        echo '<div class="table-row">';
                        echo '<div class="data-cell">' . htmlspecialchars($row['admin_fullName']) . '</div>';
                        echo '<div class="data-cell">' . htmlspecialchars($row['admin_email']) . '</div>';
                        echo '<div class="data-cell">' . htmlspecialchars($row['admin_age']) . '</div>';
                        echo '<div class="data-cell"><span class="' . $status_class . '">' . $status_text . '</span></div>';
                        echo '<div class="data-cell">' . htmlspecialchars($row['admin_role']) . '</div>';
                        echo '<div class="data-cell">' . htmlspecialchars($row['admin_joinedDate']) . '</div>';
                        echo '<div class="data-cell">' . htmlspecialchars($row['admin_lastActive']) . '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="table-row">';
                    echo '<div class="data-cell" style="grid-column: 1 / span 6; text-align: center; padding: 20px;">No admin accounts found.</div>';
                    echo '</div>';
                }
                $conn->close();
                ?>
            </div>
        </main>
    </div>
    <div id="createAdminModal" class="modal"
        style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.45);align-items:center;justify-content:center;z-index:9999;">
        <div style="background:#fff;padding:30px;border-radius:10px;max-width:400px;width:100%;text-align:center;">
            <h3 style="margin:0 0 12px;">Create Admin Account</h3>
            <p style="color:#666;margin:0 0 20px;">You will be redirected to the signup form.</p>
            <div style="display:flex;gap:10px;justify-content:center;">
                <button type="button" id="confirmCancel"
                    style="padding:10px 20px;background:#ccc;border:none;border-radius:6px;cursor:pointer;">CANCEL</button>
                <button type="button" id="confirmCreate"
                    style="padding:10px 20px;background:#2e7d32;color:#fff;border:none;border-radius:6px;cursor:pointer;">CONTINUE</button>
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

    <script src="admin_management_script.js"></script>
    <script>
        document.getElementById('createAdminBtn').addEventListener('click', () => {
            document.getElementById('createAdminModal').style.display = 'flex';
        });
        document.getElementById('confirmCancel').addEventListener('click', () => {
            document.getElementById('createAdminModal').style.display = 'none';
        });
        document.getElementById('confirmCreate').addEventListener('click', () => {
            window.location.href = 'signup.php';
        });
        document.getElementById('logoutTrigger').addEventListener('click', (e) => {
            e.preventDefault(); 
            logoutModal.style.display = 'flex';
        });

        document.getElementById('cancelLogout').addEventListener('click', () => {
            logoutModal.style.display = 'none';
        });

        document.getElementById('confirmLogout').addEventListener('click', () => {
            window.location.href = 'logout.php';
        });

        window.addEventListener('click', (e) => {
            const modal = document.getElementById('createAdminModal');
            if (e.target === modal) modal.style.display = 'none';
        });

        window.addEventListener('click', (e) => {
            const logoutModal = document.getElementById('logoutModal');
            if (e.target === logoutModal) {
                logoutModal.style.display = 'none';
            }
        });
    </script>
</body>

</html>
<?php ob_end_flush(); ?>