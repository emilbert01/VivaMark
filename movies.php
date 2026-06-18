<?php

require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login-final.php");
    exit();
}

$moviesql = "Select * from tbl_movie order by title asc";
$result   = $conn->query($moviesql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Movies</title>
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

    <div class="container pt-5 pb-3">
        <div class="row">
            <div class="col">
                <h4 class="text-white fw-bold mb-1">Now Showing</h4>
                <p class="text-white-50 small mb-0">Book your seats for the latest movies</p>
            </div>
            <div class="col-auto d-flex gap-2 align-items-center">
                <div class="search-box">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search movies...">
                </div>
                <select class="filter-select" id="genreFilter">
                    <option value="">All Genres</option>
                    <option value="Action">Action</option>
                    <option value="Drama">Drama</option>
                    <option value="Comedy">Comedy</option>
                    <option value="Horror">Horror</option>
                    <option value="Sci-Fi">Sci-Fi</option>
                    <option value="Romance">Romance</option>
                </select>
            </div>
        </div>
    </div>

    <div class="container pb-5 flex-grow-1">
        <div class="row g-4" id="movieGrid">

            <?php
            $genreColors = [
                'Action'  => 'action',
                'Drama'   => 'drama',
                'Comedy'  => 'comedy',
                'Horror'  => 'horror',
                'Sci-Fi'  => 'scifi',
                'Romance' => 'romance',
            ];

            if ($result && $result->num_rows > 0) {
                while ($movie = $result->fetch_assoc()) {
                    $colorClass = isset($genreColors[$movie['genre']]) ? $genreColors[$movie['genre']] : 'action';
                    ?>
                    <div class="col-6 col-md-4 col-lg-3 movie-item" data-genre="<?php echo htmlspecialchars($movie['genre']); ?>">
                        <a href="movie-detail.php?movie_id=<?php echo $movie['movie_id']; ?>" class="movie-card-link">
                            <div class="movie-card">
                                <div class="movie-poster" style="aspect-ratio:9/16;width:100%;overflow:hidden;">
                                    <?php if (!empty($movie['image'])): ?>
                                        <img src="uploads/movies/<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
                                    <?php else: ?>
                                        <div class="poster-placeholder <?php echo $colorClass; ?>" style="width:100%;height:100%;aspect-ratio:9/16;">
                                            <i class="bi bi-film"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="movie-overlay">
                                        <span class="btn-book-now">Book Now</span>
                                    </div>
                                    <span class="genre-badge"><?php echo htmlspecialchars($movie['genre']); ?></span>
                                </div>
                                <div class="movie-info">
                                    <h6 class="movie-title"><?php echo htmlspecialchars($movie['title']); ?></h6>
                                    <div class="movie-meta">
                                        <span><i class="bi bi-clock me-1"></i><?php echo htmlspecialchars($movie['duration']); ?></span>
                                        <span><i class="bi bi-calendar me-1"></i><?php echo date('M d, Y', strtotime($movie['release_date'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php
                }
            } else {
                ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-film text-white-50" style="font-size: 3rem;"></i>
                    <p class="text-white-50 mt-3">No movies available at the moment.</p>
                </div>
                <?php
            }
            ?>

        </div>

        <div id="noResults" class="text-center py-5 d-none">
            <i class="bi bi-film text-white-50" style="font-size: 3rem;"></i>
            <p class="text-white-50 mt-3">No movies found.</p>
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