<?php

require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login-final.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Cancel booking — only if Pending, restores seat
if (isset($_POST['cancelbooking'])) {
    $booking_id = intval($_POST['booking_id']);
    $seat_id    = intval($_POST['seat_id']);

    $cancelsql = "Update tbl_booking set status = 'Cancelled'
                  where booking_id = ".$booking_id." and user_id = ".$user_id." and status = 'Pending'";
    $conn->query($cancelsql);

    // Restore the seat
    $conn->query("Update tbl_seat set seat_status = 'Available' where seat_id = ".$seat_id);

    // Restore available_seats in tbl_showtime
    $showsql = "Select showtime_id from tbl_booking where booking_id = ".$booking_id;
    $showrow = $conn->query($showsql)->fetch_assoc();
    if ($showrow) {
        $conn->query("Update tbl_showtime set available_seats = available_seats + 1 where showtime_id = ".$showrow['showtime_id']);
    }

    header("Location: my-bookings.php");
    exit();
}

// Get all bookings for this user — one row per seat
$bookingsql = "Select b.booking_id, b.seat_id, b.booking_date, b.num_tickets, b.status,
               s.show_date, s.show_time, s.showtime_id,
               m.title, m.genre, m.image,
               t.theater_name, t.location,
               se.seat_number
               from tbl_booking b
               join tbl_showtime s on b.showtime_id = s.showtime_id
               join tbl_movie m on b.movie_id = m.movie_id
               join tbl_theater t on s.theater_id = t.theater_id
               join tbl_seat se on b.seat_id = se.seat_id
               where b.user_id = ".$user_id."
               order by b.booking_date desc, b.booking_id desc";
$result = $conn->query($bookingsql);

$bookings = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}

$genreColors = [
    'Action'  => 'action',
    'Drama'   => 'drama',
    'Comedy'  => 'comedy',
    'Horror'  => 'horror',
    'Sci-Fi'  => 'scifi',
    'Romance' => 'romance',
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | My Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex flex-column min-vh-100 custom-bg-gradient">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 py-2">
        <div class="container-fluid">
            <a class="navbar-brand m-0 p-0" href="movies.php">
                <img src="logo.png" alt="VivaMark" style="height: 40px; width: auto;">
            </a>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <span class="text-secondary small">Welcome, <span class="text-white fw-semibold"><?php echo htmlspecialchars($_SESSION['fullname']); ?></span></span>
                <a href="my-bookings.php" class="nav-link-custom active"><i class="bi bi-ticket-perforated me-1"></i>My Bookings</a>
                <a href="login-final.php" class="nav-link-custom"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
            </div>
        </div>
    </nav>

    <div class="container flex-grow-1 py-5">

        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="text-white fw-bold mb-1">My Bookings</h4>
                <p class="text-white-50 small mb-0">Track your reservations and booking history</p>
            </div>
            <a href="movies.php" class="btn-login" style="width: auto; padding: 10px 20px; font-size: 13px;">
                <i class="bi bi-plus me-1"></i>New Booking
            </a>
        </div>

        <!-- Filter Tabs -->
        <div class="booking-tabs mb-4">
            <button class="booking-tab active" data-tab="all">All</button>
            <button class="booking-tab" data-tab="pending">Pending</button>
            <button class="booking-tab" data-tab="approved">Approved</button>
            <button class="booking-tab" data-tab="cancelled">Cancelled</button>
        </div>

        <!-- Booking Cards -->
        <div id="bookingList">

            <?php if (!empty($bookings)): ?>
                <?php foreach ($bookings as $booking): ?>
                    <?php
                    $colorClass  = isset($genreColors[$booking['genre']]) ? $genreColors[$booking['genre']] : 'action';
                    $statusLower = strtolower($booking['status']);
                    ?>
                    <div class="booking-card mb-3 <?php echo $statusLower == 'cancelled' ? 'cancelled-card' : ''; ?>" data-status="<?php echo $statusLower; ?>">
                        <div class="row g-0 align-items-center">
                            <div class="col-auto me-3">
                                <?php if (!empty($booking['image'])): ?>
                                    <img src="uploads/movies/<?php echo htmlspecialchars($booking['image']); ?>" alt="<?php echo htmlspecialchars($booking['title']); ?>" style="width:60px;height:80px;object-fit:cover;border-radius:6px;<?php echo $statusLower == 'cancelled' ? 'opacity:0.5;' : ''; ?>">
                                <?php else: ?>
                                    <div class="poster-placeholder-sm <?php echo $colorClass; ?> d-flex align-items-center justify-content-center rounded-2">
                                        <i class="bi bi-film" style="font-size: 1.4rem; color: rgba(255,255,255,0.3);"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h6 class="fw-bold mb-0 <?php echo $statusLower == 'cancelled' ? 'text-secondary' : ''; ?>"><?php echo htmlspecialchars($booking['title']); ?></h6>
                                    <span class="status-badge <?php echo $statusLower; ?>"><?php echo htmlspecialchars($booking['status']); ?></span>
                                </div>
                                <p class="text-secondary small mb-1">
                                    <i class="bi bi-calendar me-1"></i><?php echo date('M d, Y', strtotime($booking['show_date'])); ?> &nbsp;•&nbsp;
                                    <i class="bi bi-clock me-1"></i><?php echo date('g:i A', strtotime($booking['show_time'])); ?> &nbsp;•&nbsp;
                                    <i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($booking['theater_name']); ?> — <?php echo htmlspecialchars($booking['location']); ?>
                                </p>
                                <p class="text-secondary small mb-0">
                                    Seat: <strong><?php echo htmlspecialchars($booking['seat_number']); ?></strong>
                                </p>
                            </div>
                            <div class="col-auto text-end">
                                <p class="text-secondary small mb-1"><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></p>
                                <?php if ($statusLower == 'pending'): ?>
                                <form action="my-bookings.php" method="POST" onsubmit="return confirm('Cancel this seat booking?')">
                                    <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                                    <input type="hidden" name="seat_id" value="<?php echo $booking['seat_id']; ?>">
                                    <button type="submit" name="cancelbooking" class="cancel-btn">Cancel</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>

        <!-- Empty State -->
        <div id="emptyState" class="text-center py-5 <?php echo empty($bookings) ? '' : 'd-none'; ?>">
            <i class="bi bi-ticket-perforated text-white-50" style="font-size: 3rem;"></i>
            <p class="text-white-50 mt-3 mb-3">No bookings found.</p>
            <a href="movies.php" class="btn-login" style="width: auto; padding: 10px 24px; display: inline-block;">Browse Movies</a>
        </div>

    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 border-top border-secondary border-opacity-10">
        <p class="m-0 text-secondary" style="font-size: 0.8rem;">
            &copy; 2026 VivaMark. Movie Booking System<br>
            Powered and Developed by Vivamark
        </p>
    </footer>

    <script src="script.js"></script>
</body>
</html>