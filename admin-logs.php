<?php
require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['usertype'] != 'Admin') {
    header("Location: login-final.php");
    exit();
}

// Pull recent activity from tbl_booking as a pseudo-log
$logsql = "SELECT b.booking_id, b.booking_date, b.status,
           u.fname, u.lname, u.usertype,
           m.title,
           se.seat_number
           FROM tbl_booking b
           JOIN tbl_userdetails u ON b.user_id = u.user_id
           JOIN tbl_movie m ON b.movie_id = m.movie_id
           JOIN tbl_seat se ON b.seat_id = se.seat_id
           ORDER BY b.booking_id DESC LIMIT 100";
$result = $conn->query($logsql);
$logs = [];
if ($result) while ($row = $result->fetch_assoc()) $logs[] = $row;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Admin — Logs</title>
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
            <a href="admin-users.php" class="sidebar-link"><i class="bi bi-people"></i> Users</a>
            <a href="admin-logs.php" class="sidebar-link active"><i class="bi bi-journal-text"></i> Logs</a>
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
                    <h5 class="topbar-title">Activity Logs</h5>
                    <p class="topbar-sub">Recent booking activity across the system</p>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="dash-card">
                <div class="table-wrapper">
                    <table class="dash-table">
                        <thead>
                            <tr><th>Booking ID</th><th>Date</th><th>User</th><th>Role</th><th>Movie</th><th>Seat</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($logs)):
                            foreach ($logs as $log):
                                $sl = strtolower($log['status']);
                                $icon = $sl == 'approved' ? 'bi-check-circle-fill text-success' : ($sl == 'cancelled' ? 'bi-x-circle-fill text-danger' : 'bi-hourglass-split text-warning');
                        ?>
                            <tr>
                                <td class="text-mono">#<?php echo $log['booking_id']; ?></td>
                                <td class="text-secondary small"><?php echo date('M d, Y', strtotime($log['booking_date'])); ?></td>
                                <td><?php echo htmlspecialchars($log['fname'].' '.$log['lname']); ?></td>
                                <td><span class="<?php echo strtolower($log['usertype']); ?>-badge" style="font-size:10px;padding:2px 8px;"><?php echo $log['usertype']; ?></span></td>
                                <td><?php echo htmlspecialchars($log['title']); ?></td>
                                <td><?php echo htmlspecialchars($log['seat_number']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $sl; ?>">
                                        <i class="bi <?php echo $icon; ?> me-1" style="font-size:10px;"></i>
                                        <?php echo $log['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach;
                        else: ?>
                            <tr><td colspan="7" class="text-center text-secondary py-4">No activity logs yet.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>