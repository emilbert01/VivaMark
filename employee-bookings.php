<?php

require_once "dbmoviebookingsystem.php";
session_start();

// Approve booking
if (isset($_POST['approvebooking'])) {
    $booking_id = intval($_POST['booking_id']);
    $conn->query("Update tbl_booking set status = 'Approved' where booking_id = ".$booking_id);
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    window.onload = function() {
        Swal.fire({ position: "center", icon: "success", title: "Booking Approved!", showConfirmButton: false, timer: 1500 })
        .then(() => { window.location.href = "employee-bookings.php"; });
    };
    </script>
    <?php
    exit();
}

// Reject booking — restore seat + available_seats
if (isset($_POST['rejectbooking'])) {
    $booking_id = intval($_POST['booking_id']);

    $getrow = $conn->query("Select seat_id, showtime_id from tbl_booking where booking_id = ".$booking_id)->fetch_assoc();
    if ($getrow) {
        $conn->query("Update tbl_seat set seat_status = 'Available' where seat_id = ".$getrow['seat_id']);
        $conn->query("Update tbl_showtime set available_seats = available_seats + 1 where showtime_id = ".$getrow['showtime_id']);
    }
    $conn->query("Update tbl_booking set status = 'Cancelled' where booking_id = ".$booking_id);
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    window.onload = function() {
        Swal.fire({ position: "center", icon: "info", title: "Booking Rejected", showConfirmButton: false, timer: 1500 })
        .then(() => { window.location.href = "employee-bookings.php"; });
    };
    </script>
    <?php
    exit();
}

// Fetch all bookings
$bookingsql = "Select b.booking_id, b.booking_date, b.num_tickets, b.status,
               b.seat_id, se.seat_number,
               s.show_date, s.show_time, s.showtime_id,
               m.title, m.image,
               t.theater_name, t.location,
               u.fname, u.lname
               from tbl_booking b
               join tbl_showtime s on b.showtime_id = s.showtime_id
               join tbl_movie m on b.movie_id = m.movie_id
               join tbl_theater t on s.theater_id = t.theater_id
               join tbl_seat se on b.seat_id = se.seat_id
               join tbl_userdetails u on b.user_id = u.user_id
               order by b.booking_date desc, b.booking_id desc";
$result = $conn->query($bookingsql);

$bookings      = [];
$pending_count = 0;
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
        if (strtolower($row['status']) == 'pending') $pending_count++;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Employee — Bookings</title>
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
            <a href="employee-seats.php" class="sidebar-link"><i class="bi bi-grid-3x3"></i> Seats</a>
            <a href="employee-bookings.php" class="sidebar-link active"><i class="bi bi-ticket-perforated"></i> Bookings</a>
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
                    <h5 class="topbar-title">Bookings</h5>
                    <p class="topbar-sub">Review and approve customer reservations</p>
                </div>
            </div>
        </div>

        <div class="dashboard-content">

            <div class="d-flex gap-2 flex-wrap mb-3">
                <button class="booking-tab active" data-filter="all" onclick="filterBookings('all', this)">All</button>
                <button class="booking-tab" data-filter="pending" onclick="filterBookings('pending', this)">
                    Pending <?php if ($pending_count > 0): ?><span class="pending-count-badge ms-1"><?php echo $pending_count; ?></span><?php endif; ?>
                </button>
                <button class="booking-tab" data-filter="approved" onclick="filterBookings('approved', this)">Approved</button>
                <button class="booking-tab" data-filter="cancelled" onclick="filterBookings('cancelled', this)">Cancelled</button>
            </div>

            <div class="dash-card">
                <div class="table-wrapper">
                    <table class="dash-table" id="bookingsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Movie</th>
                                <th>Date & Time</th>
                                <th>Seat</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($bookings)): ?>
                                <?php foreach ($bookings as $b): ?>
                                    <?php $statusLower = strtolower($b['status']); ?>
                                    <tr data-status="<?php echo $statusLower; ?>">
                                        <td class="text-mono">#<?php echo $b['booking_id']; ?></td>
                                        <td><?php echo htmlspecialchars($b['fname'].' '.$b['lname']); ?></td>
                                        <td><?php echo htmlspecialchars($b['title']); ?></td>
                                        <td class="text-secondary small"><?php echo date('M j', strtotime($b['show_date'])); ?> • <?php echo date('g:i A', strtotime($b['show_time'])); ?></td>
                                        <td><?php echo htmlspecialchars($b['seat_number']); ?></td>
                                        <td><span class="status-badge <?php echo $statusLower; ?>"><?php echo htmlspecialchars($b['status']); ?></span></td>
                                        <td>
                                            <div class="action-btns">
                                                <?php if ($statusLower == 'pending'): ?>
                                                <button class="btn-icon approve" title="Approve"
                                                    onclick="setBookingAction(<?php echo $b['booking_id']; ?>, '<?php echo htmlspecialchars($b['fname'].' '.$b['lname']); ?>', '<?php echo addslashes($b['title']); ?>', 'approve')">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                                <button class="btn-icon reject" title="Reject"
                                                    onclick="setBookingAction(<?php echo $b['booking_id']; ?>, '<?php echo htmlspecialchars($b['fname'].' '.$b['lname']); ?>', '<?php echo addslashes($b['title']); ?>', 'reject')">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                                <?php endif; ?>
                                                <button class="btn-icon view-btn" title="View Details"
                                                    onclick="viewDetail(<?php echo $b['booking_id']; ?>, '<?php echo htmlspecialchars($b['fname'].' '.$b['lname']); ?>', '<?php echo addslashes($b['title']); ?>', '<?php echo htmlspecialchars($b['theater_name'].' — '.$b['location']); ?>', '<?php echo date('M j, Y', strtotime($b['show_date'])); ?>', '<?php echo date('g:i A', strtotime($b['show_time'])); ?>', '<?php echo htmlspecialchars($b['seat_number']); ?>', '<?php echo $b['status']; ?>', '<?php echo !empty($b['image']) ? 'uploads/movies/'.htmlspecialchars($b['image']) : ''; ?>')">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center text-secondary py-4">No bookings found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div class="modal-overlay d-none" id="approveModal">
        <div class="modal-panel modal-panel-sm">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title">Approve Booking</h6>
                <button class="modal-close" onclick="closeModal('approveModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body text-center">
                <div class="approve-icon mb-3"><i class="bi bi-check-circle-fill"></i></div>
                <p class="mb-1 fw-semibold">Approve this booking?</p>
                <p class="text-secondary small mb-4" id="approveModalText"></p>
                <form action="employee-bookings.php" method="POST">
                    <input type="hidden" name="booking_id" id="approveBookingId" value="">
                    <div class="d-flex gap-2">
                        <button type="submit" name="approvebooking" class="btn-dash-primary flex-grow-1">Yes, Approve</button>
                        <button type="button" class="btn-dash-secondary flex-grow-1" onclick="closeModal('approveModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal-overlay d-none" id="rejectModal">
        <div class="modal-panel modal-panel-sm">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title">Reject Booking</h6>
                <button class="modal-close" onclick="closeModal('rejectModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body text-center">
                <div class="delete-icon mb-3"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <p class="mb-1 fw-semibold">Reject this booking?</p>
                <p class="text-secondary small mb-4" id="rejectModalText"></p>
                <form action="employee-bookings.php" method="POST">
                    <input type="hidden" name="booking_id" id="rejectBookingId" value="">
                    <div class="d-flex gap-2">
                        <button type="submit" name="rejectbooking" class="btn-dash-danger flex-grow-1">Yes, Reject</button>
                        <button type="button" class="btn-dash-secondary flex-grow-1" onclick="closeModal('rejectModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Detail Modal -->
    <div class="modal-overlay d-none" id="detailModal">
        <div class="modal-panel">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title">Booking Details</h6>
                <button class="modal-close" onclick="closeModal('detailModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body">
                <div class="d-flex gap-3 mb-4 pb-4 border-bottom">
                    <div id="detail_poster" class="flex-shrink-0"></div>
                    <div>
                        <h6 class="fw-bold mb-1" id="detail_title"></h6>
                        <p class="text-secondary small mb-0"><i class="bi bi-geo-alt me-1"></i><span id="detail_theater"></span></p>
                        <p class="text-secondary small mb-0"><i class="bi bi-calendar me-1"></i><span id="detail_date"></span> &nbsp;•&nbsp; <i class="bi bi-clock me-1"></i><span id="detail_time"></span></p>
                    </div>
                </div>
                <div class="summary-row"><span class="text-secondary small">Booking ID</span><span class="small fw-semibold text-mono" id="detail_id"></span></div>
                <div class="summary-row"><span class="text-secondary small">Customer</span><span class="small fw-semibold" id="detail_customer"></span></div>
                <div class="summary-row"><span class="text-secondary small">Seat</span><span class="small fw-semibold" id="detail_seat"></span></div>
                <div class="summary-row mt-2">
                    <span class="text-secondary small">Status</span>
                    <span class="status-badge" id="detail_status_badge"></span>
                </div>
                <div class="d-flex gap-2 mt-4" id="detail_actions"></div>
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

        function setBookingAction(id, customer, movie, type) {
            if (type === 'approve') {
                document.getElementById('approveBookingId').value = id;
                document.getElementById('approveModalText').textContent = customer + ' — ' + movie;
                openModal('approveModal');
            } else {
                document.getElementById('rejectBookingId').value = id;
                document.getElementById('rejectModalText').textContent = customer + ' — ' + movie;
                openModal('rejectModal');
            }
        }

        function viewDetail(id, customer, movie, theater, date, time, seat, status, imgSrc) {
            document.getElementById('detail_id').textContent       = '#' + id;
            document.getElementById('detail_title').textContent    = movie;
            document.getElementById('detail_theater').textContent  = theater;
            document.getElementById('detail_date').textContent     = date;
            document.getElementById('detail_time').textContent     = time;
            document.getElementById('detail_customer').textContent = customer;
            document.getElementById('detail_seat').textContent     = seat;

            const posterEl = document.getElementById('detail_poster');
            if (imgSrc) {
                posterEl.innerHTML = `<img src="${imgSrc}" alt="${movie}" style="width:56px;height:72px;object-fit:cover;border-radius:6px;">`;
            } else {
                posterEl.innerHTML = `<div class="ns-poster action d-flex align-items-center justify-content-center rounded-2" style="width:56px;height:72px;"><i class="bi bi-film" style="font-size:1.2rem;color:rgba(255,255,255,0.3);"></i></div>`;
            }

            const badge = document.getElementById('detail_status_badge');
            badge.textContent = status;
            badge.className   = 'status-badge ' + status.toLowerCase();

            const actions = document.getElementById('detail_actions');
            if (status.toLowerCase() === 'pending') {
                actions.innerHTML = `
                    <button class="btn-dash-primary flex-grow-1" onclick="closeModal('detailModal'); setBookingAction(${id}, '${customer}', '${movie}', 'approve')"><i class="bi bi-check-lg me-1"></i>Approve</button>
                    <button class="btn-dash-danger" onclick="closeModal('detailModal'); setBookingAction(${id}, '${customer}', '${movie}', 'reject')"><i class="bi bi-x-lg me-1"></i>Reject</button>
                    <button class="btn-dash-secondary" onclick="closeModal('detailModal')">Close</button>
                `;
            } else {
                actions.innerHTML = `<button class="btn-dash-secondary" onclick="closeModal('detailModal')">Close</button>`;
            }

            openModal('detailModal');
        }
    </script>
</body>
</html>