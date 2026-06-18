<?php
require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['usertype'] != 'Admin') {
    header("Location: login-final.php");
    exit();
}

$bookingsql = "SELECT b.booking_id, b.booking_date, b.num_tickets, b.status,
               b.seat_id, se.seat_number,
               s.show_date, s.show_time,
               m.title,
               t.theater_name, t.location,
               u.fname, u.lname
               FROM tbl_booking b
               JOIN tbl_showtime s ON b.showtime_id = s.showtime_id
               JOIN tbl_movie m ON b.movie_id = m.movie_id
               JOIN tbl_theater t ON s.theater_id = t.theater_id
               JOIN tbl_seat se ON b.seat_id = se.seat_id
               JOIN tbl_userdetails u ON b.user_id = u.user_id
               ORDER BY b.booking_id DESC";
$result   = $conn->query($bookingsql);
$bookings = [];
$pending_count = 0;
if ($result) while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
    if (strtolower($row['status']) == 'pending') $pending_count++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Admin — Bookings</title>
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
            <a href="admin-bookings.php" class="sidebar-link active"><i class="bi bi-ticket-perforated"></i> Bookings</a>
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
                    <h5 class="topbar-title">Bookings</h5>
                    <p class="topbar-sub">View all customer reservations</p>
                </div>
            </div>
        </div>

        <div class="dashboard-content">
            <div class="d-flex gap-2 flex-wrap mb-3">
                <button class="booking-tab active" onclick="filterBookings('all',this)">All</button>
                <button class="booking-tab" onclick="filterBookings('pending',this)">
                    Pending <?php if ($pending_count > 0): ?><span class="pending-count-badge ms-1"><?php echo $pending_count; ?></span><?php endif; ?>
                </button>
                <button class="booking-tab" onclick="filterBookings('approved',this)">Approved</button>
                <button class="booking-tab" onclick="filterBookings('cancelled',this)">Cancelled</button>
            </div>

            <div class="dash-card">
                <div class="table-wrapper">
                    <table class="dash-table" id="bookingsTable">
                        <thead>
                            <tr><th>ID</th><th>Customer</th><th>Movie</th><th>Theater</th><th>Date & Time</th><th>Seat</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($bookings)):
                            foreach ($bookings as $b):
                                $sl = strtolower($b['status']); ?>
                            <tr data-status="<?php echo $sl; ?>">
                                <td class="text-mono">#<?php echo $b['booking_id']; ?></td>
                                <td><?php echo htmlspecialchars($b['fname'].' '.$b['lname']); ?></td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($b['title']); ?></td>
                                <td class="text-secondary small"><?php echo htmlspecialchars($b['theater_name']); ?></td>
                                <td class="text-secondary small"><?php echo date('M j', strtotime($b['show_date'])); ?> • <?php echo date('g:i A', strtotime($b['show_time'])); ?></td>
                                <td><?php echo htmlspecialchars($b['seat_number']); ?></td>
                                <td><span class="status-badge <?php echo $sl; ?>"><?php echo $b['status']; ?></span></td>
                            </tr>
                            <?php endforeach;
                        else: ?>
                            <tr><td colspan="7" class="text-center text-secondary py-4">No bookings found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        function filterBookings(status, btn) {
            document.querySelectorAll('.booking-tab').forEach(t => t.classList.remove('active'));
            btn.classList.add('active');
            document.querySelectorAll('#bookingsTable tbody tr').forEach(row => {
                row.style.display = (status === 'all' || row.dataset.status === status) ? '' : 'none';
            });
        }
    </script>
</body>
</html>