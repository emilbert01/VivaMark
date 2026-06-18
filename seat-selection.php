<?php

require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login-final.php");
    exit();
}

if (!isset($_GET['showtime_id'])) {
    header("Location: movies.php");
    exit();
}

$showtime_id = intval($_GET['showtime_id']);

// Get showtime + movie + theater info
$showtimesql = "Select s.showtime_id, s.show_date, s.show_time, s.available_seats,
                m.movie_id, m.title, m.genre,
                t.theater_id, t.theater_name, t.location
                from tbl_showtime s
                join tbl_movie m on s.movie_id = m.movie_id
                join tbl_theater t on s.theater_id = t.theater_id
                where s.showtime_id = ".$showtime_id;
$result = $conn->query($showtimesql);

if ($result->num_rows == 0) {
    header("Location: movies.php");
    exit();
}

$showtime = $result->fetch_assoc();

// Get seats for this theater from tbl_seat
$seatssql = "Select seat_id, seat_number, seat_status from tbl_seat
             where theater_id = ".$showtime['theater_id']."
             order by seat_number";
$seats_result = $conn->query($seatssql);

$allSeats = [];
if ($seats_result && $seats_result->num_rows > 0) {
    while ($row = $seats_result->fetch_assoc()) {
        $allSeats[] = $row;
    }
}

// Get already booked seat_ids for this showtime (Pending or Approved)
$bookedsql = "Select seat_id from tbl_booking
              where showtime_id = ".$showtime_id." and status != 'Cancelled'";
$booked_result = $conn->query($bookedsql);
$bookedSeatIds = [];
if ($booked_result && $booked_result->num_rows > 0) {
    while ($row = $booked_result->fetch_assoc()) {
        $bookedSeatIds[] = $row['seat_id'];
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
$colorClass = isset($genreColors[$showtime['genre']]) ? $genreColors[$showtime['genre']] : 'action';

// Pass seat data to JS
$seatsForJs = [];
foreach ($allSeats as $s) {
    $seatsForJs[] = [
        'seat_id'     => $s['seat_id'],
        'seat_number' => $s['seat_number'],
        'booked'      => in_array($s['seat_id'], $bookedSeatIds)
    ];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Select Seats</title>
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
                <a href="my-bookings.php" class="nav-link-custom"><i class="bi bi-ticket-perforated me-1"></i>My Bookings</a>
                <a href="login-final.php" class="nav-link-custom"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
            </div>
        </div>
    </nav>

    <div class="container flex-grow-1 py-5">

        <a href="movie-detail.php?movie_id=<?php echo $showtime['movie_id']; ?>" class="back-link mb-4 d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Showtimes
        </a>

        <!-- Booking Summary Bar -->
        <div class="booking-summary-bar mb-4">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <div>
                    <span class="text-white fw-bold"><?php echo htmlspecialchars($showtime['title']); ?></span>
                    <span class="text-white-50 mx-2">•</span>
                    <span class="text-white-50 small"><?php echo date('l, F j, Y', strtotime($showtime['show_date'])); ?></span>
                    <span class="text-white-50 mx-2">•</span>
                    <span class="text-white-50 small"><?php echo date('g:i A', strtotime($showtime['show_time'])); ?></span>
                    <span class="text-white-50 mx-2">•</span>
                    <span class="text-white-50 small"><?php echo htmlspecialchars($showtime['theater_name']); ?> — <?php echo htmlspecialchars($showtime['location']); ?></span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Seat Map -->
            <div class="col-lg-8">
                <div class="card login-card">
                    <!-- Screen -->
                    <div class="screen-bar mb-4">
                        <span class="screen-label">SCREEN</span>
                    </div>

                    <!-- Seat Grid -->
                    <div class="seat-map" id="seatMap">
                        <!-- Rows generated by JS -->
                    </div>

                    <!-- Legend -->
                    <div class="d-flex gap-4 justify-content-center mt-4 pt-3 border-top flex-wrap">
                        <span class="legend-item"><span class="seat-legend available-seat"></span> Available</span>
                        <span class="legend-item"><span class="seat-legend selected-seat"></span> Selected</span>
                        <span class="legend-item"><span class="seat-legend booked-seat"></span> Booked</span>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card login-card order-summary">
                    <h6 class="fw-bold mb-4 small text-uppercase" style="letter-spacing: 0.1em; color: #444;">Order Summary</h6>

                    <div class="summary-row">
                        <span class="text-secondary small">Movie</span>
                        <span class="small fw-semibold"><?php echo htmlspecialchars($showtime['title']); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="text-secondary small">Date & Time</span>
                        <span class="small fw-semibold"><?php echo date('M j', strtotime($showtime['show_date'])); ?> • <?php echo date('g:i A', strtotime($showtime['show_time'])); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="text-secondary small">Theater</span>
                        <span class="small fw-semibold"><?php echo htmlspecialchars($showtime['theater_name']); ?></span>
                    </div>
                    <div class="summary-row border-bottom pb-3 mb-3">
                        <span class="text-secondary small">Selected Seats</span>
                        <span class="small fw-semibold" id="selectedSeatsDisplay">None</span>
                    </div>

                    <div class="summary-row">
                        <span class="text-secondary small">Tickets</span>
                        <span class="small fw-semibold" id="ticketCount">0 × ₱280.00</span>
                    </div>
                    <div class="summary-row border-bottom pb-3 mb-3">
                        <span class="text-secondary small">Convenience Fee</span>
                        <span class="small fw-semibold" id="convFee">₱0.00</span>
                    </div>

                    <div class="summary-row mb-4">
                        <span class="fw-bold">Total</span>
                        <span class="fw-bold total-price" id="totalPrice">₱0.00</span>
                    </div>

                    <form action="booking-confirmation.php" method="POST" id="bookingForm">
                        <input type="hidden" name="showtime_id" value="<?php echo $showtime_id; ?>">
                        <input type="hidden" name="selected_seat_ids" id="hiddenSeatIds" value="">
                        <input type="hidden" name="selected_seat_numbers" id="hiddenSeatNumbers" value="">
                        <input type="hidden" name="num_tickets" id="hiddenNumTickets" value="0">
                        <button type="submit" class="btn-login d-block w-100 text-center" id="proceedBtn" style="opacity: 0.4; pointer-events: none;">
                            Proceed to Confirm
                        </button>
                    </form>
                    <p class="text-center text-secondary mt-2" style="font-size: 11px;">Select at least 1 seat to continue</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 border-top border-secondary border-opacity-10">
        <p class="m-0 text-secondary" style="font-size: 0.8rem;">
            &copy; 2026 VivaMark. Movie Booking System<br>
            Powered and Developed by Vivamark
        </p>
    </footer>

    <script>
    const seatsData = <?php echo json_encode($seatsForJs); ?>;
    </script>
    <script src="script.js"></script>
</body>
</html>