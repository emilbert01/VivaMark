<?php
require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['usertype'] != 'Admin') {
    header("Location: login-final.php");
    exit();
}

if (isset($_POST['savetheater'])) {
    $tid      = $_POST['theater_id'];
    $name     = $conn->real_escape_string($_POST['theater_name']);
    $loc      = $conn->real_escape_string($_POST['location']);
    $capacity = $conn->real_escape_string($_POST['capacity']);
    if ($tid == '') {
        $conn->query("INSERT INTO tbl_theater (theater_name, location, capacity) VALUES ('$name','$loc','$capacity')");
    } else {
        $conn->query("UPDATE tbl_theater SET theater_name='$name', location='$loc', capacity='$capacity' WHERE theater_id=".intval($tid));
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>window.onload=()=>Swal.fire({icon:'success',title:'Theater Saved!',showConfirmButton:false,timer:1500}).then(()=>location.href='admin-theaters.php');</script>
    <?php exit();
}

if (isset($_POST['deletetheater'])) {
    $conn->query("DELETE FROM tbl_theater WHERE theater_id=".intval($_POST['delete_theater_id']));
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>window.onload=()=>Swal.fire({icon:'success',title:'Theater Deleted!',showConfirmButton:false,timer:1500}).then(()=>location.href='admin-theaters.php');</script>
    <?php exit();
}

$where = '';
if (isset($_POST['btnsearch'])) {
    $s = $conn->real_escape_string($_POST['searchinput']);
    $where = "WHERE theater_name LIKE '%$s%' OR location LIKE '%$s%'";
}
$theaters = $conn->query("SELECT * FROM tbl_theater $where ORDER BY theater_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Admin — Theaters</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo"><img src="logo.png" alt="VivaMark" style="height:36px;width:auto;"></div>
        <div class="sidebar-section-label">Main</div>
        <nav class="sidebar-nav">
            <a href="admin-dashboard.php" class="sidebar-link"><i class="bi bi-grid-1x2"></i> Dashboard</a>
        </nav>
        <div class="sidebar-section-label">Manage</div>
        <nav class="sidebar-nav">
            <a href="admin-movies.php" class="sidebar-link"><i class="bi bi-film"></i> Movies</a>
            <a href="admin-theaters.php" class="sidebar-link active"><i class="bi bi-building"></i> Theaters</a>
            <a href="admin-showtimes.php" class="sidebar-link"><i class="bi bi-calendar-week"></i> Showtimes</a>
            <a href="admin-seats.php" class="sidebar-link"><i class="bi bi-grid-3x3"></i> Seats</a>
            <a href="admin-bookings.php" class="sidebar-link"><i class="bi bi-ticket-perforated"></i> Bookings</a>
        </nav>
        <div class="sidebar-section-label">Admin Only</div>
        <nav class="sidebar-nav">
            <a href="admin-users.php" class="sidebar-link"><i class="bi bi-people"></i> Users</a>
            <a href="admin-logs.php" class="sidebar-link"><i class="bi bi-journal-text"></i> Logs</a>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar">A</div>
                <div>
                    <p class="sidebar-username"><?php echo htmlspecialchars($_SESSION['fname']); ?></p>
                    <p class="sidebar-role">Administrator</p>
                </div>
            </div>
            <a href="login-final.php" class="sidebar-logout"><i class="bi bi-box-arrow-right"></i></a>
        </div>
    </aside>

    <div class="dashboard-main">
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle" id="sidebarToggle"><i class="bi bi-list"></i></button>
                <div>
                    <h5 class="topbar-title">Theaters</h5>
                    <p class="topbar-sub">Manage cinema halls and venues</p>
                </div>
            </div>
            <button class="btn-dash-primary" onclick="openModal('theaterModal')">
                <i class="bi bi-plus-lg me-1"></i> Add Theater
            </button>
        </div>

        <div class="dashboard-content">
            <div class="dash-card">
                <form action="admin-theaters.php" method="post" class="d-flex gap-2 mb-4">
                    <div class="search-box">
                        <i class="bi bi-search search-icon-dash"></i>
                        <input type="text" name="searchinput" class="search-input-dash" placeholder="Search theaters..."
                               value="<?php echo isset($_POST['searchinput']) ? htmlspecialchars($_POST['searchinput']) : ''; ?>">
                    </div>
                    <button type="submit" name="btnsearch" class="btn btn-sm btn-outline-secondary">Search</button>
                </form>
                <div class="table-wrapper">
                    <table class="dash-table">
                        <thead>
                            <tr><th>ID</th><th>Theater Name</th><th>Location</th><th>Capacity</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                        <?php if ($theaters && $theaters->num_rows > 0):
                            foreach ($theaters as $t): ?>
                            <tr>
                                <td class="text-mono">#T-<?php echo str_pad($t['theater_id'],2,'0',STR_PAD_LEFT); ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($t['theater_name']); ?></td>
                                <td><i class="bi bi-geo-alt text-secondary me-1"></i><?php echo htmlspecialchars($t['location']); ?></td>
                                <td><?php echo htmlspecialchars($t['capacity']); ?> seats</td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn-icon edit" onclick="openEditModal(<?php echo $t['theater_id']; ?>,'<?php echo addslashes($t['theater_name']); ?>','<?php echo addslashes($t['location']); ?>','<?php echo addslashes($t['capacity']); ?>')"><i class="bi bi-pencil"></i></button>
                                        <button class="btn-icon delete" onclick="setDelete(<?php echo $t['theater_id']; ?>)"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach;
                        else: ?>
                            <tr><td colspan="5" class="text-center text-secondary py-4">No theaters found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal-overlay d-none" id="theaterModal">
        <div class="modal-panel">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title" id="theaterModalTitle">Add Theater</h6>
                <button class="modal-close" onclick="closeModal('theaterModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body">
                <form action="admin-theaters.php" method="post">
                    <input type="hidden" name="theater_id" id="edit_theater_id" value="">
                    <div class="mb-3">
                        <label class="dash-label">Theater Name</label>
                        <input type="text" name="theater_name" id="edit_theater_name" class="form-input" required>
                    </div>
                    <div class="mb-3">
                        <label class="dash-label">Location</label>
                        <input type="text" name="location" id="edit_location" class="form-input" required>
                    </div>
                    <div class="mb-4">
                        <label class="dash-label">Capacity (seats)</label>
                        <input type="text" name="capacity" id="edit_capacity" class="form-input" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="savetheater" class="btn-dash-primary flex-grow-1">Save Theater</button>
                        <button type="button" class="btn-dash-secondary" onclick="closeModal('theaterModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal-overlay d-none" id="deleteModal">
        <div class="modal-panel modal-panel-sm">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title">Confirm Delete</h6>
                <button class="modal-close" onclick="closeModal('deleteModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body text-center">
                <div class="delete-icon mb-3"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <p class="mb-1 fw-semibold">Delete this theater?</p>
                <p class="text-secondary small mb-4">All related seats and showtimes will also be affected.</p>
                <form action="admin-theaters.php" method="post">
                    <input type="hidden" name="delete_theater_id" id="delete_theater_id" value="">
                    <div class="d-flex gap-2">
                        <button type="submit" name="deletetheater" class="btn-dash-danger flex-grow-1">Yes, Delete</button>
                        <button type="button" class="btn-dash-secondary flex-grow-1" onclick="closeModal('deleteModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="script.js"></script>
    <script>
        function openEditModal(id, name, location, capacity) {
            document.getElementById('theaterModalTitle').textContent = id ? 'Edit Theater' : 'Add Theater';
            document.getElementById('edit_theater_id').value   = id;
            document.getElementById('edit_theater_name').value = name;
            document.getElementById('edit_location').value     = location;
            document.getElementById('edit_capacity').value     = capacity;
            openModal('theaterModal');
        }
        function setDelete(id) {
            document.getElementById('delete_theater_id').value = id;
            openModal('deleteModal');
        }
    </script>
</body>
</html>