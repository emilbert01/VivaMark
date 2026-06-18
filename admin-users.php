<?php
require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['usertype'] != 'Admin') {
    header("Location: login-final.php");
    exit();
}

// Change usertype
if (isset($_POST['changeusertype'])) {
    $uid  = intval($_POST['user_id']);
    $type = $conn->real_escape_string($_POST['usertype']);
    $conn->query("UPDATE tbl_userdetails SET usertype='$type' WHERE user_id=$uid");
    header("Location: admin-users.php");
    exit();
}

// Delete user
if (isset($_POST['deleteuser'])) {
    $uid = intval($_POST['delete_user_id']);
    $conn->query("DELETE FROM tbl_userdetails WHERE user_id=$uid");
    header("Location: admin-users.php");
    exit();
}

$where = '';
if (isset($_POST['btnsearch'])) {
    $s = $conn->real_escape_string($_POST['searchinput']);
    $where = "WHERE fname LIKE '%$s%' OR lname LIKE '%$s%' OR email LIKE '%$s%'";
}
$users = $conn->query("SELECT * FROM tbl_userdetails $where ORDER BY user_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Admin — Users</title>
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
            <a href="admin-theaters.php" class="sidebar-link"><i class="bi bi-building"></i> Theaters</a>
            <a href="admin-showtimes.php" class="sidebar-link"><i class="bi bi-calendar-week"></i> Showtimes</a>
            <a href="admin-seats.php" class="sidebar-link"><i class="bi bi-grid-3x3"></i> Seats</a>
            <a href="admin-bookings.php" class="sidebar-link"><i class="bi bi-ticket-perforated"></i> Bookings</a>
        </nav>
        <div class="sidebar-section-label">Admin Only</div>
        <nav class="sidebar-nav">
            <a href="admin-users.php" class="sidebar-link active"><i class="bi bi-people"></i> Users</a>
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
                    <h5 class="topbar-title">Users</h5>
                    <p class="topbar-sub">Manage all registered users</p>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="dash-card">
                <form action="admin-users.php" method="post" class="d-flex gap-2 mb-4">
                    <div class="search-box">
                        <i class="bi bi-search search-icon-dash"></i>
                        <input type="text" name="searchinput" class="search-input-dash" placeholder="Search users..."
                               value="<?php echo isset($_POST['searchinput']) ? htmlspecialchars($_POST['searchinput']) : ''; ?>">
                    </div>
                    <button type="submit" name="btnsearch" class="btn btn-sm btn-outline-secondary">Search</button>
                </form>
                <div class="table-wrapper">
                    <table class="dash-table">
                        <thead>
                            <tr><th>ID</th><th>Name</th><th>Email</th><th>Contact</th><th>Age</th><th>Role</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                        <?php if ($users && $users->num_rows > 0):
                            foreach ($users as $u):
                                $roleClass = strtolower($u['usertype']) == 'admin' ? 'admin-badge' : (strtolower($u['usertype']) == 'employee' ? 'employee-badge' : 'customer-badge');
                        ?>
                            <tr>
                                <td class="text-mono">#<?php echo str_pad($u['user_id'],3,'0',STR_PAD_LEFT); ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($u['fname'].' '.$u['lname']); ?></td>
                                <td class="text-secondary small"><?php echo htmlspecialchars($u['email']); ?></td>
                                <td class="text-secondary small"><?php echo htmlspecialchars($u['contact']); ?></td>
                                <td><?php echo $u['age']; ?></td>
                                <td><span class="<?php echo $roleClass; ?>"><?php echo $u['usertype']; ?></span></td>
                                <td>
                                    <div class="action-btns">
                                        <?php if ($u['user_id'] != $_SESSION['user_id']): ?>
                                        <button class="btn-icon edit" title="Change Role"
                                            onclick="openRoleModal(<?php echo $u['user_id']; ?>,'<?php echo htmlspecialchars($u['fname'].' '.$u['lname']); ?>','<?php echo $u['usertype']; ?>')">
                                            <i class="bi bi-person-gear"></i>
                                        </button>
                                        <button class="btn-icon delete" title="Delete"
                                            onclick="setDeleteUser(<?php echo $u['user_id']; ?>,'<?php echo htmlspecialchars($u['fname'].' '.$u['lname']); ?>')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                        <?php else: ?>
                                        <span class="text-secondary small">You</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach;
                        else: ?>
                            <tr><td colspan="7" class="text-center text-secondary py-4">No users found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Change Role Modal -->
    <div class="modal-overlay d-none" id="roleModal">
        <div class="modal-panel modal-panel-sm">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title">Change User Role</h6>
                <button class="modal-close" onclick="closeModal('roleModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body">
                <p class="text-secondary small mb-3">Changing role for: <strong id="roleUserName"></strong></p>
                <form action="admin-users.php" method="post">
                    <input type="hidden" name="user_id" id="role_user_id" value="">
                    <div class="mb-4">
                        <label class="dash-label">Role</label>
                        <select name="usertype" id="role_select" class="form-input">
                            <option value="Admin">Admin</option>
                            <option value="Employee">Employee</option>
                            <option value="Customer">Customer</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="changeusertype" class="btn-dash-primary flex-grow-1">Save Role</button>
                        <button type="button" class="btn-dash-secondary" onclick="closeModal('roleModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal-overlay d-none" id="deleteModal">
        <div class="modal-panel modal-panel-sm">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title">Delete User</h6>
                <button class="modal-close" onclick="closeModal('deleteModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body text-center">
                <div class="delete-icon mb-3"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <p class="mb-1 fw-semibold">Delete <span id="deleteUserName"></span>?</p>
                <p class="text-secondary small mb-4">This will permanently remove the user and all their bookings.</p>
                <form action="admin-users.php" method="post">
                    <input type="hidden" name="delete_user_id" id="delete_user_id" value="">
                    <div class="d-flex gap-2">
                        <button type="submit" name="deleteuser" class="btn-dash-danger flex-grow-1">Yes, Delete</button>
                        <button type="button" class="btn-dash-secondary flex-grow-1" onclick="closeModal('deleteModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        function openRoleModal(id, name, currentRole) {
            document.getElementById('role_user_id').value      = id;
            document.getElementById('roleUserName').textContent = name;
            document.getElementById('role_select').value        = currentRole;
            openModal('roleModal');
        }
        function setDeleteUser(id, name) {
            document.getElementById('delete_user_id').value      = id;
            document.getElementById('deleteUserName').textContent = name;
            openModal('deleteModal');
        }
    </script>
</body>
</html>