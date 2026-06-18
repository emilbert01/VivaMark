<?php

require_once "dbmoviebookingsystem.php";
session_start();

// Reset seat to Available
if (isset($_POST['resetseat'])) {
    $seat_id = intval($_POST['seat_id']);
    $conn->query("Update tbl_seat set seat_status = 'Available' where seat_id = ".$seat_id);
    header("Location: employee-seats.php?theater_id=".$_POST['theater_id']);
    exit();
}

// Get all theaters for dropdown
$theaters_result = $conn->query("Select * from tbl_theater order by theater_name");
$theaters = [];
if ($theaters_result && $theaters_result->num_rows > 0) {
    while ($row = $theaters_result->fetch_assoc()) {
        $theaters[] = $row;
    }
}

$selected_theater_id = isset($_GET['theater_id']) ? intval($_GET['theater_id']) : ($theaters ? $theaters[0]['theater_id'] : 0);

$selected_theater = null;
foreach ($theaters as $t) {
    if ($t['theater_id'] == $selected_theater_id) {
        $selected_theater = $t;
        break;
    }
}

// Get seats for selected theater
$seats = [];
if ($selected_theater_id > 0) {
    $seats_result = $conn->query("Select * from tbl_seat where theater_id = ".$selected_theater_id." order by seat_number");
    if ($seats_result && $seats_result->num_rows > 0) {
        while ($row = $seats_result->fetch_assoc()) {
            $seats[] = $row;
        }
    }
}

$booked_count    = count(array_filter($seats, fn($s) => $s['seat_status'] == 'Booked'));
$available_count = count(array_filter($seats, fn($s) => $s['seat_status'] == 'Available'));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Employee — Seats</title>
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
            <a href="employee-dashboard.php" class="sidebar-link"><i class="bi bi-grid-1x2"></i> Dashboard</a>
        </nav>
        <div class="sidebar-section-label">Manage</div>
        <nav class="sidebar-nav">
            <a href="employee-movies.php" class="sidebar-link"><i class="bi bi-film"></i> Movies</a>
            <a href="employee-theaters.php" class="sidebar-link"><i class="bi bi-building"></i> Theaters</a>
            <a href="employee-showtimes.php" class="sidebar-link"><i class="bi bi-calendar-week"></i> Showtimes</a>
            <a href="employee-seats.php" class="sidebar-link active"><i class="bi bi-grid-3x3"></i> Seats</a>
            <a href="employee-bookings.php" class="sidebar-link"><i class="bi bi-ticket-perforated"></i> Bookings</a>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar">E</div>
                <div>
                    <p class="sidebar-username">Employee</p>
                    <p class="sidebar-role">Staff</p>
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
                    <h5 class="topbar-title">Seats</h5>
                    <p class="topbar-sub">View and manage seat availability per theater</p>
                </div>
            </div>
        </div>

        <div class="dashboard-content">

            <!-- Theater Filter -->
            <div class="dash-card">
                <div class="d-flex gap-2 align-items-center flex-wrap">
                    <label class="dash-label mb-0">Theater:</label>
                    <select class="filter-select-dash" id="theaterFilter" onchange="window.location.href='employee-seats.php?theater_id='+this.value">
                        <?php foreach ($theaters as $t): ?>
                        <option value="<?php echo $t['theater_id']; ?>" <?php echo ($t['theater_id'] == $selected_theater_id) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($t['theater_name']); ?> — <?php echo htmlspecialchars($t['location']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($selected_theater): ?>
                    <span class="text-secondary small ms-2">
                        Capacity: <strong><?php echo $selected_theater['capacity']; ?> seats</strong>
                        &nbsp;•&nbsp; Available: <strong class="text-success"><?php echo $available_count; ?></strong>
                        &nbsp;•&nbsp; Booked: <strong class="text-danger"><?php echo $booked_count; ?></strong>
                    </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row g-4">
                <!-- Seat Grid -->
                <div class="col-lg-8">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title">Seat Map<?php echo $selected_theater ? ' — '.htmlspecialchars($selected_theater['theater_name']) : ''; ?></h6>
                            <div class="d-flex gap-3">
                                <span class="legend-item"><span class="seat-legend available-seat"></span> Available</span>
                                <span class="legend-item"><span class="seat-legend booked-seat"></span> Booked</span>
                            </div>
                        </div>
                        <div class="screen-bar mb-4">
                            <span class="screen-label">SCREEN</span>
                        </div>
                        <div class="seat-map" id="adminSeatMap">
                            <?php
                            // Group seats by row letter
                            $rows = [];
                            foreach ($seats as $seat) {
                                $rowLetter = substr($seat['seat_number'], 0, 1);
                                $rows[$rowLetter][] = $seat;
                            }
                            foreach ($rows as $rowLetter => $rowSeats):
                            ?>
                            <div class="seat-row">
                                <span class="row-label"><?php echo $rowLetter; ?></span>
                                <?php foreach ($rowSeats as $seat): ?>
                                <div class="seat <?php echo $seat['seat_status'] == 'Booked' ? 'booked' : ''; ?>"
                                     title="<?php echo htmlspecialchars($seat['seat_number']); ?> — <?php echo $seat['seat_status']; ?>">
                                    <?php echo substr($seat['seat_number'], 1); ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Seat Table -->
                <div class="col-lg-4">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title">Seat List</h6>
                        </div>
                        <div class="table-wrapper" style="max-height: 400px; overflow-y: auto;">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th>Seat</th>
                                        <th>Status</th>
                                        <th>Reset</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($seats)): ?>
                                        <?php foreach ($seats as $seat): ?>
                                        <tr>
                                            <td class="text-mono fw-semibold"><?php echo htmlspecialchars($seat['seat_number']); ?></td>
                                            <td>
                                                <span class="status-badge <?php echo $seat['seat_status'] == 'Booked' ? 'cancelled' : 'approved'; ?>">
                                                    <?php echo $seat['seat_status']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($seat['seat_status'] == 'Booked'): ?>
                                                <form action="employee-seats.php" method="POST">
                                                    <input type="hidden" name="seat_id" value="<?php echo $seat['seat_id']; ?>">
                                                    <input type="hidden" name="theater_id" value="<?php echo $selected_theater_id; ?>">
                                                    <button type="submit" name="resetseat" class="btn-icon edit" title="Reset to Available" style="width:auto;padding:4px 8px;font-size:11px;">
                                                        <i class="bi bi-arrow-counterclockwise"></i>
                                                    </button>
                                                </form>
                                                <?php else: ?>
                                                —
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="3" class="text-center text-secondary py-3">No seats found.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>