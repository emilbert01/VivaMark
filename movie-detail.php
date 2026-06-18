<?php

require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login-final.php");
    exit();
}

if (!isset($_GET['movie_id'])) {
    header("Location: movies.php");
    exit();
}

$movie_id = intval($_GET['movie_id']);

$moviesql = "Select * from tbl_movie where movie_id = ".$movie_id;
$result   = $conn->query($moviesql);

if ($result->num_rows == 0) {
    header("Location: movies.php");
    exit();
}

$movie = $result->fetch_assoc();

$selected_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

$showtimesql = "Select s.showtime_id, s.show_time, s.available_seats,
                t.theater_id, t.theater_name, t.location
                from tbl_showtime s
                join tbl_theater t on s.theater_id = t.theater_id
                where s.movie_id = ".$movie_id." and s.show_date = '".$selected_date."'
                order by t.theater_name, s.show_time";
$showtimes_result = $conn->query($showtimesql);

$theaters = [];
if ($showtimes_result && $showtimes_result->num_rows > 0) {
    while ($row = $showtimes_result->fetch_assoc()) {
        $tid = $row['theater_id'];
        $theaters[$tid]['theater_name'] = $row['theater_name'];
        $theaters[$tid]['location']     = $row['location'];
        $theaters[$tid]['showtimes'][]  = $row;
    }
}

$dates = [];
for ($i = 0; $i < 5; $i++) {
    $dates[] = date('Y-m-d', strtotime("+".$i." days"));
}

$genreColors = [
    'Action'  => 'action',
    'Drama'   => 'drama',
    'Comedy'  => 'comedy',
    'Horror'  => 'horror',
    'Sci-Fi'  => 'scifi',
    'Romance' => 'romance',
];
$colorClass = isset($genreColors[$movie['genre']]) ? $genreColors[$movie['genre']] : 'action';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | <?php echo htmlspecialchars($movie['title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex flex-column min-vh-100 custom-bg-gradient">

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

        <a href="movies.php" class="back-link mb-4 d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i> Back to Movies
        </a>

        <div class="card login-card mb-4">
            <div class="row g-0 align-items-center">
                <div class="col-auto">
                    <?php if (!empty($movie['image'])): ?>
                        <img src="uploads/movies/<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" class="rounded-3 me-4" style="width:160px;height:220px;object-fit:cover;">
                    <?php else: ?>
                        <div class="poster-placeholder-lg <?php echo $colorClass; ?> d-flex align-items-center justify-content-center rounded-3 me-4">
                            <i class="bi bi-film" style="font-size: 3rem; color: rgba(255,255,255,0.3);"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="genre-badge-inline"><?php echo htmlspecialchars($movie['genre']); ?></span>
                    </div>
                    <h3 class="fw-bold mb-1" style="color: #1a1a1a;"><?php echo htmlspecialchars($movie['title']); ?></h3>
                    <div class="d-flex gap-3 mb-3">
                        <span class="text-secondary small"><i class="bi bi-clock me-1"></i><?php echo htmlspecialchars($movie['duration']); ?></span>
                        <span class="text-secondary small"><i class="bi bi-calendar me-1"></i><?php echo date('M d, Y', strtotime($movie['release_date'])); ?></span>
                    </div>
                    <p class="text-secondary small mb-0" style="line-height: 1.7; max-width: 520px;">
                        <?php echo htmlspecialchars($movie['description']); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <p class="text-white fw-semibold small mb-2">Select Date</p>
            <div class="d-flex gap-2 flex-wrap" id="dateSelector">
                <?php foreach ($dates as $d): ?>
                <a href="movie-detail.php?movie_id=<?php echo $movie_id; ?>&date=<?php echo $d; ?>"
                   class="date-btn <?php echo ($d == $selected_date) ? 'active' : ''; ?>">
                    <span class="date-day"><?php echo date('D', strtotime($d)); ?></span>
                    <span class="date-num"><?php echo date('j', strtotime($d)); ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card login-card">
            <p class="text-secondary fw-semibold small mb-3 text-uppercase" style="letter-spacing: 0.08em;">Available Showtimes</p>

            <?php if (!empty($theaters)): ?>
                <?php foreach ($theaters as $theater): ?>
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-building text-secondary"></i>
                        <span class="fw-semibold small" style="color: #1a1a1a;"><?php echo htmlspecialchars($theater['theater_name']); ?></span>
                        <span class="text-secondary small">• <?php echo htmlspecialchars($theater['location']); ?></span>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($theater['showtimes'] as $st): ?>
                            <?php
                            $seats      = intval($st['available_seats']);
                            $extraClass = '';
                            if ($seats == 0) {
                                $extraClass = 'sold-out';
                            } elseif ($seats <= 20) {
                                $extraClass = 'almost-full';
                            }
                            ?>
                            <?php if ($seats == 0): ?>
                            <span class="showtime-btn sold-out">
                                <span class="showtime-time"><?php echo date('g:i A', strtotime($st['show_time'])); ?></span>
                                <span class="showtime-seats">Sold Out</span>
                            </span>
                            <?php else: ?>
                            <a href="seat-selection.php?showtime_id=<?php echo $st['showtime_id']; ?>" class="showtime-btn <?php echo $extraClass; ?>">
                                <span class="showtime-time"><?php echo date('g:i A', strtotime($st['show_time'])); ?></span>
                                <span class="showtime-seats <?php echo ($seats <= 20) ? 'almost' : ''; ?>"><?php echo $seats; ?> seats left</span>
                            </a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-secondary small">No showtimes available for this date.</p>
            <?php endif; ?>

            <div class="d-flex gap-3 mt-4 pt-3 border-top">
                <span class="legend-item"><span class="legend-dot available"></span> Available</span>
                <span class="legend-item"><span class="legend-dot almostfull"></span> Almost Full</span>
                <span class="legend-item"><span class="legend-dot soldout"></span> Sold Out</span>
            </div>
        </div>

    </div>

    <footer class="bg-dark text-white text-center py-3 border-top border-secondary border-opacity-10">
        <p class="m-0 text-secondary" style="font-size: 0.8rem;">
            &copy; 2026 VivaMark. Movie Booking System<br>
            Powered and Developed by Vivamark
        </p>
    </footer>

    <script src="script.js"></script>
</body>
</html>