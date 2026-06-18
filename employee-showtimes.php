<?php

require_once "dbmoviebookingsystem.php";
session_start();

// Save showtime (add or edit)
if (isset($_POST['saveshowtime'])) {
    $showtime_id     = $_POST['showtime_id'];
    $movie_id        = intval($_POST['movie_id']);
    $theater_id      = intval($_POST['theater_id']);
    $show_date       = $_POST['show_date'];
    $show_time       = $_POST['show_time'];
    $available_seats = intval($_POST['available_seats']);

    if ($showtime_id == '') {
        $savesql = "Insert into tbl_showtime (movie_id, theater_id, show_date, show_time, available_seats)
                    values (".$movie_id.", ".$theater_id.", '".$show_date."', '".$show_time."', ".$available_seats.")";
    } else {
        $savesql = "Update tbl_showtime set movie_id = ".$movie_id.", theater_id = ".$theater_id.",
                    show_date = '".$show_date."', show_time = '".$show_time."', available_seats = ".$available_seats."
                    where showtime_id = ".intval($showtime_id);
    }

    $result = $conn->query($savesql);

    if ($result == true) {
        ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
        window.onload = function() {
            Swal.fire({ position: "center", icon: "success", title: "Showtime Saved!", showConfirmButton: false, timer: 1500 })
            .then(() => { window.location.href = "employee-showtimes.php"; });
        };
        </script>
        <?php
    } else {
        echo $conn->error;
    }
    exit();
}

// Delete showtime
if (isset($_POST['deleteshowtime'])) {
    $showtime_id = intval($_POST['delete_showtime_id']);
    $result = $conn->query("Delete from tbl_showtime where showtime_id = ".$showtime_id);

    if ($result == true) {
        ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
        window.onload = function() {
            Swal.fire({ position: "center", icon: "success", title: "Showtime Deleted!", showConfirmButton: false, timer: 1500 })
            .then(() => { window.location.href = "employee-showtimes.php"; });
        };
        </script>
        <?php
    } else {
        echo $conn->error;
    }
    exit();
}

// Get all showtimes
$showtimesql = "Select s.showtime_id, s.show_date, s.show_time, s.available_seats,
                m.title, t.theater_name, t.location
                from tbl_showtime s
                join tbl_movie m on s.movie_id = m.movie_id
                join tbl_theater t on s.theater_id = t.theater_id
                order by s.show_date desc, s.show_time";
$result = $conn->query($showtimesql);

$showtimes = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $showtimes[] = $row;
    }
}

// Get movies and theaters for dropdowns
$movies   = $conn->query("Select movie_id, title from tbl_movie order by title");
$theaters = $conn->query("Select theater_id, theater_name, location from tbl_theater order by theater_name");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Employee — Showtimes</title>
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
            <a href="employee-showtimes.php" class="sidebar-link active"><i class="bi bi-calendar-week"></i> Showtimes</a>
            <a href="employee-seats.php" class="sidebar-link"><i class="bi bi-grid-3x3"></i> Seats</a>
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
                    <h5 class="topbar-title">Showtimes</h5>
                    <p class="topbar-sub">Schedule and manage movie showtimes</p>
                </div>
            </div>
            <button class="btn-dash-primary" onclick="openModal('showtimeModal')">
                <i class="bi bi-plus-lg me-1"></i> Add Showtime
            </button>
        </div>

        <div class="dashboard-content">
            <div class="dash-card">
                <div class="table-wrapper">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Movie</th>
                                <th>Theater</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Available Seats</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($showtimes)): ?>
                                <?php foreach ($showtimes as $st): ?>
                                    <?php
                                    $seats = intval($st['available_seats']);
                                    $seatsClass = $seats == 0 ? 'seats-none' : ($seats <= 20 ? 'seats-low' : 'seats-available');
                                    ?>
                                    <tr>
                                        <td class="text-mono">#ST-<?php echo str_pad($st['showtime_id'], 3, '0', STR_PAD_LEFT); ?></td>
                                        <td class="fw-semibold"><?php echo htmlspecialchars($st['title']); ?></td>
                                        <td><?php echo htmlspecialchars($st['theater_name']); ?> — <?php echo htmlspecialchars($st['location']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($st['show_date'])); ?></td>
                                        <td><?php echo date('g:i A', strtotime($st['show_time'])); ?></td>
                                        <td><span class="<?php echo $seatsClass; ?>"><?php echo $seats; ?></span></td>
                                        <td>
                                            <div class="action-btns">
                                                <button class="btn-icon edit"
                                                    onclick="openEditModal(<?php echo $st['showtime_id']; ?>)">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn-icon delete"
                                                    onclick="setDeleteShowtime(<?php echo $st['showtime_id']; ?>)">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center text-secondary py-4">No showtimes found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Showtime Modal -->
    <div class="modal-overlay d-none" id="showtimeModal">
        <div class="modal-panel">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title" id="showtimeModalTitle">Add Showtime</h6>
                <button class="modal-close" onclick="closeModal('showtimeModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body">
                <form action="employee-showtimes.php" method="post">
                    <input type="hidden" name="showtime_id" id="edit_showtime_id" value="">
                    <div class="mb-3">
                        <label class="dash-label">Movie</label>
                        <select name="movie_id" id="edit_movie_id" class="form-input" required>
                            <option value="">Select movie...</option>
                            <?php
                            if ($movies && $movies->num_rows > 0) {
                                foreach ($movies as $m) {
                                    echo "<option value='".$m['movie_id']."'>".htmlspecialchars($m['title'])."</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="dash-label">Theater</label>
                        <select name="theater_id" id="edit_theater_id" class="form-input" required>
                            <option value="">Select theater...</option>
                            <?php
                            if ($theaters && $theaters->num_rows > 0) {
                                foreach ($theaters as $t) {
                                    echo "<option value='".$t['theater_id']."'>".htmlspecialchars($t['theater_name'])." — ".htmlspecialchars($t['location'])."</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="dash-label">Show Date</label>
                            <input type="date" name="show_date" id="edit_show_date" class="form-input" required>
                        </div>
                        <div class="col-6">
                            <label class="dash-label">Show Time</label>
                            <input type="time" name="show_time" id="edit_show_time" class="form-input" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="dash-label">Available Seats</label>
                        <input type="number" name="available_seats" id="edit_available_seats" class="form-input" placeholder="180" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="saveshowtime" class="btn-dash-primary flex-grow-1">Save Showtime</button>
                        <button type="button" class="btn-dash-secondary" onclick="closeModal('showtimeModal')">Cancel</button>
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
                <p class="mb-1 fw-semibold">Delete this showtime?</p>
                <p class="text-secondary small mb-4">All related bookings for this schedule may be affected.</p>
                <form action="employee-showtimes.php" method="post">
                    <input type="hidden" name="delete_showtime_id" id="delete_showtime_id" value="">
                    <div class="d-flex gap-2">
                        <button type="submit" name="deleteshowtime" class="btn-dash-danger flex-grow-1">Yes, Delete</button>
                        <button type="button" class="btn-dash-secondary flex-grow-1" onclick="closeModal('deleteModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="script.js"></script>
    <script>
        function openEditModal(id) {
            // Fetch showtime data via a quick GET to fill form
            fetch('employee-showtimes.php?get_showtime=' + id)
                .then(r => r.json())
                .then(data => {
                    document.getElementById('showtimeModalTitle').textContent  = 'Edit Showtime';
                    document.getElementById('edit_showtime_id').value          = data.showtime_id;
                    document.getElementById('edit_movie_id').value             = data.movie_id;
                    document.getElementById('edit_theater_id').value           = data.theater_id;
                    document.getElementById('edit_show_date').value            = data.show_date;
                    document.getElementById('edit_show_time').value            = data.show_time;
                    document.getElementById('edit_available_seats').value      = data.available_seats;
                    openModal('showtimeModal');
                });
        }
        function setDeleteShowtime(id) {
            document.getElementById('delete_showtime_id').value = id;
            openModal('deleteModal');
        }
    </script>
</body>
</html>

<?php
// JSON endpoint for edit modal
if (isset($_GET['get_showtime'])) {
    $sid = intval($_GET['get_showtime']);
    $row = $conn->query("Select * from tbl_showtime where showtime_id = ".$sid)->fetch_assoc();
    echo json_encode($row);
    exit();
}
?>