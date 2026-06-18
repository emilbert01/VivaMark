<?php

require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login-final.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Store booking data in session when coming from seat-selection
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['showtime_id']) && !isset($_POST['confirmbooking'])) {
    $_SESSION['bk_showtime_id']       = intval($_POST['showtime_id']);
    $_SESSION['bk_seat_ids']          = $_POST['selected_seat_ids'];
    $_SESSION['bk_seat_numbers']      = $_POST['selected_seat_numbers'];
    $_SESSION['bk_num_tickets']       = intval($_POST['num_tickets']);
}

if (!isset($_SESSION['bk_showtime_id'])) {
    header("Location: movies.php");
    exit();
}

$showtime_id  = $_SESSION['bk_showtime_id'];
$seat_ids_str = $_SESSION['bk_seat_ids'];
$seat_numbers = $_SESSION['bk_seat_numbers'];
$num_tickets  = $_SESSION['bk_num_tickets'];

// Get showtime + movie + theater
$showtimesql = "Select s.show_date, s.show_time,
                m.movie_id, m.title, m.genre,
                t.theater_name, t.location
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

$ticket_price = 280;
$subtotal     = $num_tickets * $ticket_price;
$conv_fee     = $num_tickets * 15;
$total        = $subtotal + $conv_fee;

$genreColors = [
    'Action'  => 'action',
    'Drama'   => 'drama',
    'Comedy'  => 'comedy',
    'Horror'  => 'horror',
    'Sci-Fi'  => 'scifi',
    'Romance' => 'romance',
];
$colorClass = isset($genreColors[$showtime['genre']]) ? $genreColors[$showtime['genre']] : 'action';

// Process booking confirmation
if (isset($_POST['confirmbooking'])) {

    $booking_date = date('Y-m-d');
    $seat_ids     = explode(',', $seat_ids_str);
    $movie_id     = $showtime['movie_id'];
    $success      = true;

    foreach ($seat_ids as $seat_id) {
        $seat_id = intval(trim($seat_id));
        if ($seat_id == 0) continue;

        $insertsql = "Insert into tbl_booking (showtime_id, user_id, booking_date, num_tickets, movie_id, seat_id, status)
                      values (".$showtime_id.", ".$user_id.", '".$booking_date."', ".$num_tickets.", ".$movie_id.", ".$seat_id.", 'Pending')";
        $insertresult = $conn->query($insertsql);

        if ($insertresult == true) {
            // Mark seat as Booked in tbl_seat
            $conn->query("Update tbl_seat set seat_status = 'Booked' where seat_id = ".$seat_id);
        } else {
            $success = false;
            $error   = $conn->error;
            break;
        }
    }

    if ($success) {
        // Decrease available_seats in tbl_showtime
        $conn->query("Update tbl_showtime set available_seats = available_seats - ".$num_tickets." where showtime_id = ".$showtime_id);

        // Clear session booking data
        unset($_SESSION['bk_showtime_id']);
        unset($_SESSION['bk_seat_ids']);
        unset($_SESSION['bk_seat_numbers']);
        unset($_SESSION['bk_num_tickets']);

        ?>
        <script>
        window.onload = function() {
            document.getElementById('successModal').classList.remove('d-none');
        };
        </script>
        <?php
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Confirm Booking</title>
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
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">

                <a href="seat-selection.php?showtime_id=<?php echo $showtime_id; ?>" class="back-link mb-4 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i> Back to Seat Selection
                </a>

                <!-- Progress Steps -->
                <div class="progress-steps mb-4">
                    <div class="step done"><span class="step-num"><i class="bi bi-check"></i></span><span class="step-label">Movie</span></div>
                    <div class="step-line done"></div>
                    <div class="step done"><span class="step-num"><i class="bi bi-check"></i></span><span class="step-label">Seats</span></div>
                    <div class="step-line active"></div>
                    <div class="step active"><span class="step-num">3</span><span class="step-label">Confirm</span></div>
                    <div class="step-line"></div>
                    <div class="step"><span class="step-num">4</span><span class="step-label">Done</span></div>
                </div>

                <?php if (isset($error)): ?>
                <div class="alert alert-danger small"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <!-- Booking Detail Card -->
                <div class="card login-card mb-3">
                    <h6 class="fw-bold small text-uppercase mb-4" style="letter-spacing: 0.1em; color: #444;">Review Your Booking</h6>

                    <!-- Movie Row -->
                    <div class="d-flex gap-3 mb-4 pb-4 border-bottom">
                        <div class="poster-placeholder-sm <?php echo $colorClass; ?> d-flex align-items-center justify-content-center rounded-2 flex-shrink-0">
                            <i class="bi bi-film" style="font-size: 1.4rem; color: rgba(255,255,255,0.3);"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($showtime['title']); ?></h6>
                            <p class="text-secondary small mb-1"><i class="bi bi-geo-alt me-1"></i><?php echo htmlspecialchars($showtime['theater_name']); ?> — <?php echo htmlspecialchars($showtime['location']); ?></p>
                            <p class="text-secondary small mb-0"><i class="bi bi-calendar me-1"></i><?php echo date('l, F j, Y', strtotime($showtime['show_date'])); ?> &nbsp;•&nbsp; <i class="bi bi-clock me-1"></i><?php echo date('g:i A', strtotime($showtime['show_time'])); ?></p>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="summary-row">
                        <span class="text-secondary small">Seats</span>
                        <span class="small fw-semibold"><?php echo htmlspecialchars($seat_numbers); ?></span>
                    </div>
                    <div class="summary-row">
                        <span class="text-secondary small">Tickets (<?php echo $num_tickets; ?> × ₱<?php echo number_format($ticket_price, 2); ?>)</span>
                        <span class="small fw-semibold">₱<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="summary-row border-bottom pb-3 mb-3">
                        <span class="text-secondary small">Convenience Fee</span>
                        <span class="small fw-semibold">₱<?php echo number_format($conv_fee, 2); ?></span>
                    </div>
                    <div class="summary-row mb-4">
                        <span class="fw-bold">Total Amount</span>
                        <span class="fw-bold total-price">₱<?php echo number_format($total, 2); ?></span>
                    </div>

                    <!-- Note -->
                    <div class="notice-box mb-4">
                        <i class="bi bi-info-circle me-2"></i>
                        Your reservation will be held for <strong>15 minutes</strong> pending approval. Please present this booking at the counter.
                    </div>

                    <form action="booking-confirmation.php" method="POST">
                        <button type="submit" name="confirmbooking" class="btn-login w-100">
                            Confirm Reservation
                        </button>
                    </form>
                    <a href="seat-selection.php?showtime_id=<?php echo $showtime_id; ?>" class="btn-signup d-block text-center mt-2">Cancel</a>
                </div>

            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal-backdrop-custom d-none" id="successModal">
        <div class="modal-box">
            <div class="success-icon mb-3">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <h5 class="fw-bold mb-1">Booking Confirmed!</h5>
            <p class="text-secondary small mb-3">Your reservation is pending approval.<br>Please present at the counter.</p>
            <a href="my-bookings.php" class="btn-login d-block text-center">View My Bookings</a>
            <a href="movies.php" class="btn-signup d-block text-center mt-2">Back to Movies</a>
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