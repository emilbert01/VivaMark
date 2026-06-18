<?php
require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['usertype'] != 'Admin') {
    header("Location: login-final.php");
    exit();
}

$total_movies   = $conn->query("SELECT COUNT(*) as c FROM tbl_movie")->fetch_assoc()['c'];
$total_bookings = $conn->query("SELECT COUNT(*) as c FROM tbl_booking")->fetch_assoc()['c'];
$pending_count  = $conn->query("SELECT COUNT(*) as c FROM tbl_booking WHERE status = 'Pending'")->fetch_assoc()['c'];
$total_users    = $conn->query("SELECT COUNT(*) as c FROM tbl_userdetails WHERE usertype = 'Customer'")->fetch_assoc()['c'];

$recentsql = "SELECT b.booking_id, b.status, b.booking_date,
              u.fname, u.lname,
              m.title,
              se.seat_number
              FROM tbl_booking b
              JOIN tbl_userdetails u ON b.user_id = u.user_id
              JOIN tbl_movie m ON b.movie_id = m.movie_id
              JOIN tbl_seat se ON b.seat_id = se.seat_id
              ORDER BY b.booking_id DESC LIMIT 5";
$recent_result = $conn->query($recentsql);
$recent_bookings = [];
if ($recent_result && $recent_result->num_rows > 0) {
    while ($row = $recent_result->fetch_assoc()) $recent_bookings[] = $row;
}

$nowsql = "SELECT m.movie_id, m.title, m.genre, m.duration, m.image, COUNT(b.booking_id) as bcount
           FROM tbl_movie m
           LEFT JOIN tbl_booking b ON m.movie_id = b.movie_id
           GROUP BY m.movie_id
           ORDER BY bcount DESC LIMIT 4";
$now_result = $conn->query($nowsql);
$now_showing = [];
if ($now_result && $now_result->num_rows > 0) {
    while ($row = $now_result->fetch_assoc()) $now_showing[] = $row;
}

$genreColors = ['Action'=>'action','Drama'=>'drama','Comedy'=>'comedy','Horror'=>'horror','Sci-Fi'=>'scifi','Romance'=>'romance'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <img src="logo.png" alt="VivaMark" style="height: 36px; width: auto;">
        </div>
        <div class="sidebar-section-label">Main</div>
        <nav class="sidebar-nav">
            <a href="admin-dashboard.php" class="sidebar-link active"><i class="bi bi-grid-1x2"></i> Dashboard</a>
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
                    <h5 class="topbar-title">Dashboard</h5>
                    <p class="topbar-sub">Welcome back, <?php echo htmlspecialchars($_SESSION['fname']); ?></p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="admin-badge">Admin</span>
            </div>
        </div>

        <div class="dashboard-content">

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon movies"><i class="bi bi-film"></i></div>
                    <div>
                        <p class="stat-label">Total Movies</p>
                        <p class="stat-value"><?php echo $total_movies; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bookings"><i class="bi bi-ticket-perforated"></i></div>
                    <div>
                        <p class="stat-label">Total Bookings</p>
                        <p class="stat-value"><?php echo $total_bookings; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon pending"><i class="bi bi-hourglass-split"></i></div>
                    <div>
                        <p class="stat-label">Pending Approvals</p>
                        <p class="stat-value"><?php echo $pending_count; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon users"><i class="bi bi-people"></i></div>
                    <div>
                        <p class="stat-label">Registered Users</p>
                        <p class="stat-value"><?php echo $total_users; ?></p>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title">Recent Bookings</h6>
                            <a href="admin-bookings.php" class="dash-card-link">View all</a>
                        </div>
                        <div class="table-wrapper">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Customer</th>
                                        <th>Movie</th>
                                        <th>Seat</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recent_bookings)): ?>
                                        <?php foreach ($recent_bookings as $b): ?>
                                        <tr>
                                            <td class="text-mono">#<?php echo $b['booking_id']; ?></td>
                                            <td><?php echo htmlspecialchars($b['fname'].' '.$b['lname']); ?></td>
                                            <td><?php echo htmlspecialchars($b['title']); ?></td>
                                            <td><?php echo htmlspecialchars($b['seat_number']); ?></td>
                                            <td><span class="status-badge <?php echo strtolower($b['status']); ?>"><?php echo $b['status']; ?></span></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" class="text-center text-secondary py-4">No bookings yet.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="dash-card h-100">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title">Now Showing</h6>
                            <a href="admin-movies.php" class="dash-card-link">Manage</a>
                        </div>
                        <div class="now-showing-list">
                            <?php if (!empty($now_showing)): ?>
                                <?php foreach ($now_showing as $m): ?>
                                <?php $cc = isset($genreColors[$m['genre']]) ? $genreColors[$m['genre']] : 'action'; ?>
                                <div class="now-showing-item">
                                    <?php if (!empty($m['image'])): ?>
                                        <img src="uploads/movies/<?php echo htmlspecialchars($m['image']); ?>" class="ns-poster" style="object-fit:cover;border-radius:6px;width:48px;height:64px;">
                                    <?php else: ?>
                                        <div class="ns-poster <?php echo $cc; ?>"><i class="bi bi-film"></i></div>
                                    <?php endif; ?>
                                    <div class="ns-info">
                                        <p class="ns-title"><?php echo htmlspecialchars($m['title']); ?></p>
                                        <p class="ns-meta"><?php echo $m['genre']; ?> • <?php echo $m['duration']; ?></p>
                                    </div>
                                    <span class="ns-bookings"><?php echo $m['bcount']; ?></span>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-secondary small p-3">No movies added yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>