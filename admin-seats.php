<?php
require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['usertype'] != 'Admin') {
    header("Location: login-final.php");
    exit();
}

// Add seats in bulk
if (isset($_POST['addseats'])) {
    $theater_id = intval($_POST['theater_id']);
    $rows       = intval($_POST['seat_rows']);
    $cols       = intval($_POST['seat_cols']);
    $letters    = range('A', 'Z');
    for ($r = 0; $r < $rows; $r++) {
        for ($c = 1; $c <= $cols; $c++) {
            $seat_number = $letters[$r] . $c;
            $conn->query("INSERT IGNORE INTO tbl_seat (theater_id, seat_number, seat_status)
                          VALUES ($theater_id, '$seat_number', 'Available')");
        }
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>window.onload=()=>Swal.fire({icon:'success',title:'Seats Added!',showConfirmButton:false,timer:1500}).then(()=>location.href='admin-seats.php?theater_id=<?php echo $theater_id; ?>');</script>
    <?php exit();
}

// Reset a seat
if (isset($_POST['resetseat'])) {
    $seat_id = intval($_POST['seat_id']);
    $conn->query("UPDATE tbl_seat SET seat_status='Available' WHERE seat_id=$seat_id");
    header("Location: admin-seats.php?theater_id=".$_POST['theater_id']);
    exit();
}

// Delete all seats for theater
if (isset($_POST['clearseats'])) {
    $tid = intval($_POST['clear_theater_id']);
    $conn->query("DELETE FROM tbl_seat WHERE theater_id=$tid");
    header("Location: admin-seats.php?theater_id=$tid");
    exit();
}

$theaters_result = $conn->query("SELECT * FROM tbl_theater ORDER BY theater_name");
$theaters = [];
if ($theaters_result) while ($row = $theaters_result->fetch_assoc()) $theaters[] = $row;

$selected_theater_id = isset($_GET['theater_id']) ? intval($_GET['theater_id']) : ($theaters ? $theaters[0]['theater_id'] : 0);
$selected_theater = null;
foreach ($theaters as $t) { if ($t['theater_id'] == $selected_theater_id) { $selected_theater = $t; break; } }

$seats = [];
if ($selected_theater_id > 0) {
    $sr = $conn->query("SELECT * FROM tbl_seat WHERE theater_id=$selected_theater_id ORDER BY seat_number");
    if ($sr) while ($row = $sr->fetch_assoc()) $seats[] = $row;
}

$booked_count    = count(array_filter($seats, fn($s) => $s['seat_status'] == 'Booked'));
$available_count = count(array_filter($seats, fn($s) => $s['seat_status'] == 'Available'));

// Group by row
$rowMap = [];
foreach ($seats as $s) { $rowMap[substr($s['seat_number'],0,1)][] = $s; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Admin — Seats</title>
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
            <a href="admin-seats.php" class="sidebar-link active"><i class="bi bi-grid-3x3"></i> Seats</a>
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
                    <h5 class="topbar-title">Seats</h5>
                    <p class="topbar-sub">View and manage seat availability per theater</p>
                </div>
            </div>
            <button class="btn-dash-primary" onclick="openModal('addSeatsModal')">
                <i class="bi bi-plus-lg me-1"></i> Generate Seats
            </button>
        </div>

        <div class="dashboard-content">

            <!-- Theater Filter -->
            <div class="dash-card mb-4">
                <div class="d-flex gap-2 align-items-center flex-wrap">
                    <label class="dash-label mb-0">Theater:</label>
                    <select class="filter-select-dash" onchange="location.href='admin-seats.php?theater_id='+this.value">
                        <?php foreach ($theaters as $t): ?>
                        <option value="<?php echo $t['theater_id']; ?>" <?php echo $t['theater_id']==$selected_theater_id?'selected':''; ?>>
                            <?php echo htmlspecialchars($t['theater_name']); ?> — <?php echo htmlspecialchars($t['location']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($selected_theater): ?>
                    <span class="text-secondary small ms-2">
                        Capacity: <strong><?php echo $selected_theater['capacity']; ?></strong>
                        &nbsp;•&nbsp; Available: <strong class="text-success"><?php echo $available_count; ?></strong>
                        &nbsp;•&nbsp; Booked: <strong class="text-danger"><?php echo $booked_count; ?></strong>
                    </span>
                    <?php if (!empty($seats)): ?>
                    <button class="btn-dash-danger ms-auto" onclick="openModal('clearModal')" style="font-size:12px;padding:6px 14px;">
                        <i class="bi bi-trash me-1"></i>Clear All Seats
                    </button>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row g-4">
                <!-- Seat Map -->
                <div class="col-lg-8">
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <h6 class="dash-card-title">Seat Map<?php echo $selected_theater ? ' — '.htmlspecialchars($selected_theater['theater_name']) : ''; ?></h6>
                            <div class="d-flex gap-3">
                                <span class="legend-item"><span class="seat-legend available-seat"></span> Available</span>
                                <span class="legend-item"><span class="seat-legend booked-seat"></span> Booked</span>
                            </div>
                        </div>
                        <div class="screen-bar mb-4"><span class="screen-label">SCREEN</span></div>
                        <div class="seat-map">
                            <?php if (!empty($rowMap)):
                                foreach ($rowMap as $letter => $rowSeats): ?>
                                <div class="seat-row">
                                    <span class="row-label"><?php echo $letter; ?></span>
                                    <?php foreach ($rowSeats as $idx => $seat):
                                        if ($idx == 5): ?><div class="seat-gap"></div><?php endif; ?>
                                    <div class="seat <?php echo $seat['seat_status']=='Booked' ? 'booked' : ''; ?>"
                                         title="<?php echo htmlspecialchars($seat['seat_number']); ?> — <?php echo $seat['seat_status']; ?>">
                                        <?php echo substr($seat['seat_number'],1); ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php endforeach;
                            else: ?>
                                <p class="text-secondary small text-center py-4">No seats found. Click "Generate Seats" to add seats for this theater.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Seat Table -->
                <div class="col-lg-4">
                    <div class="dash-card">
                        <div class="dash-card-header"><h6 class="dash-card-title">Seat List</h6></div>
                        <div class="table-wrapper" style="max-height:400px;overflow-y:auto;">
                            <table class="dash-table">
                                <thead><tr><th>Seat</th><th>Status</th><th>Reset</th></tr></thead>
                                <tbody>
                                <?php if (!empty($seats)):
                                    foreach ($seats as $seat): ?>
                                    <tr>
                                        <td class="text-mono fw-semibold"><?php echo $seat['seat_number']; ?></td>
                                        <td><span class="status-badge <?php echo $seat['seat_status']=='Booked'?'cancelled':'approved'; ?>"><?php echo $seat['seat_status']; ?></span></td>
                                        <td>
                                            <?php if ($seat['seat_status']=='Booked'): ?>
                                            <form action="admin-seats.php" method="POST">
                                                <input type="hidden" name="seat_id" value="<?php echo $seat['seat_id']; ?>">
                                                <input type="hidden" name="theater_id" value="<?php echo $selected_theater_id; ?>">
                                                <button type="submit" name="resetseat" class="btn-icon edit" style="width:auto;padding:4px 8px;font-size:11px;" title="Reset to Available">
                                                    <i class="bi bi-arrow-counterclockwise"></i>
                                                </button>
                                            </form>
                                            <?php else: ?>—<?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach;
                                else: ?>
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

    <!-- Generate Seats Modal -->
    <div class="modal-overlay d-none" id="addSeatsModal">
        <div class="modal-panel">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title">Generate Seats</h6>
                <button class="modal-close" onclick="closeModal('addSeatsModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body">
                <p class="text-secondary small mb-3">This will auto-generate seats (e.g. A1–A10, B1–B10...) for the selected theater.</p>
                <form action="admin-seats.php" method="post">
                    <div class="mb-3">
                        <label class="dash-label">Theater</label>
                        <select name="theater_id" class="form-input" required>
                            <?php foreach ($theaters as $t): ?>
                            <option value="<?php echo $t['theater_id']; ?>" <?php echo $t['theater_id']==$selected_theater_id?'selected':''; ?>>
                                <?php echo htmlspecialchars($t['theater_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="dash-label">Rows (A–Z)</label>
                            <input type="number" name="seat_rows" class="form-input" min="1" max="26" value="8" required>
                        </div>
                        <div class="col-6">
                            <label class="dash-label">Seats per row</label>
                            <input type="number" name="seat_cols" class="form-input" min="1" max="30" value="10" required>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="addseats" class="btn-dash-primary flex-grow-1">Generate Seats</button>
                        <button type="button" class="btn-dash-secondary" onclick="closeModal('addSeatsModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Clear All Seats Modal -->
    <div class="modal-overlay d-none" id="clearModal">
        <div class="modal-panel modal-panel-sm">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title">Clear All Seats</h6>
                <button class="modal-close" onclick="closeModal('clearModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body text-center">
                <div class="delete-icon mb-3"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <p class="mb-1 fw-semibold">Clear all seats for this theater?</p>
                <p class="text-secondary small mb-4">This will delete all seat records. Existing bookings referencing these seats may break.</p>
                <form action="admin-seats.php" method="post">
                    <input type="hidden" name="clear_theater_id" value="<?php echo $selected_theater_id; ?>">
                    <div class="d-flex gap-2">
                        <button type="submit" name="clearseats" class="btn-dash-danger flex-grow-1">Yes, Clear All</button>
                        <button type="button" class="btn-dash-secondary flex-grow-1" onclick="closeModal('clearModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="script.js"></script>
</body>
</html>