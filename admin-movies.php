<?php
require_once "dbmoviebookingsystem.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['usertype'] != 'Admin') {
    header("Location: login-final.php");
    exit();
}

if (isset($_POST['savemovie'])) {
    $movie_id     = $_POST['movie_id'];
    $title        = $conn->real_escape_string($_POST['title']);
    $genre        = $conn->real_escape_string($_POST['genre']);
    $duration     = $conn->real_escape_string($_POST['duration']);
    $release_date = $_POST['release_date'];
    $description  = $conn->real_escape_string($_POST['description']);
    $price        = floatval($_POST['price']);

    $image_name = '';
    if (isset($_FILES['upload_img']) && $_FILES['upload_img']['error'] === 0) {
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (in_array($_FILES['upload_img']['type'], $allowed)) {
            $ext        = pathinfo($_FILES['upload_img']['name'], PATHINFO_EXTENSION);
            $image_name = 'movie_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            $upload_dir = __DIR__ . '/uploads/movies/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            move_uploaded_file($_FILES['upload_img']['tmp_name'], $upload_dir . $image_name);
        }
    }

    if ($movie_id == '') {
        if ($image_name !== '') {
            $sql = "INSERT INTO tbl_movie (title, genre, duration, release_date, description, image, price)
                    VALUES ('$title','$genre','$duration','$release_date','$description','$image_name','$price')";
        } else {
            $sql = "INSERT INTO tbl_movie (title, genre, duration, release_date, description, price)
                    VALUES ('$title','$genre','$duration','$release_date','$description','$price')";
        }
    } else {
        if ($image_name !== '') {
            $sql = "UPDATE tbl_movie SET title='$title', genre='$genre', duration='$duration',
                    release_date='$release_date', description='$description', image='$image_name', price='$price'
                    WHERE movie_id=" . intval($movie_id);
        } else {
            $sql = "UPDATE tbl_movie SET title='$title', genre='$genre', duration='$duration',
                    release_date='$release_date', description='$description', price='$price'
                    WHERE movie_id=" . intval($movie_id);
        }
    }
    $conn->query($sql);
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>window.onload=()=>Swal.fire({icon:'success',title:'Movie Saved!',showConfirmButton:false,timer:1500}).then(()=>location.href='admin-movies.php');</script>
    <?php exit();
}

if (isset($_POST['deletemovie'])) {
    $conn->query("DELETE FROM tbl_movie WHERE movie_id=" . intval($_POST['delete_movie_id']));
    ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>window.onload=()=>Swal.fire({icon:'success',title:'Movie Deleted!',showConfirmButton:false,timer:1500}).then(()=>location.href='admin-movies.php');</script>
    <?php exit();
}

$where = '';
if (isset($_POST['btnsearch'])) {
    $s = $conn->real_escape_string($_POST['searchinput']);
    $g = $conn->real_escape_string($_POST['genrefilter']);
    $where = "WHERE " . ($g ? "genre='$g' AND title LIKE '%$s%'" : "(title LIKE '%$s%' OR genre LIKE '%$s%')");
}
$movies = $conn->query("SELECT * FROM tbl_movie $where ORDER BY title");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Admin — Movies</title>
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
            <a href="admin-dashboard.php" class="sidebar-link"><i class="bi bi-grid-1x2"></i> Dashboard</a>
        </nav>
        <div class="sidebar-section-label">Manage</div>
        <nav class="sidebar-nav">
            <a href="admin-movies.php" class="sidebar-link active"><i class="bi bi-film"></i> Movies</a>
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
                    <h5 class="topbar-title">Movies</h5>
                    <p class="topbar-sub">Add, edit, and manage all movies</p>
                </div>
            </div>
            <button class="btn-dash-primary" onclick="openModal('movieModal')">
                <i class="bi bi-plus-lg me-1"></i> Add Movie
            </button>
        </div>

        <div class="dashboard-content">
            <div class="dash-card">
                <form action="admin-movies.php" method="post" class="d-flex gap-2 mb-4 flex-wrap">
                    <div class="search-box">
                        <i class="bi bi-search search-icon-dash"></i>
                        <input type="text" name="searchinput" class="search-input-dash" placeholder="Search movies..."
                               value="<?php echo isset($_POST['searchinput']) ? htmlspecialchars($_POST['searchinput']) : ''; ?>">
                    </div>
                    <select name="genrefilter" class="filter-select-dash">
                        <option value="">All Genres</option>
                        <?php foreach (['Action','Drama','Comedy','Horror','Sci-Fi','Romance'] as $g): ?>
                        <option <?php echo (isset($_POST['genrefilter']) && $_POST['genrefilter']==$g) ? 'selected' : ''; ?>><?php echo $g; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" name="btnsearch" class="btn btn-sm btn-outline-secondary">Search</button>
                </form>

                <div class="table-wrapper">
                    <table class="dash-table">
                        <thead>
                            <tr><th>ID</th><th>Poster</th><th>Title</th><th>Genre</th><th>Duration</th><th>Price</th><th>Release Date</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                        <?php if ($movies && $movies->num_rows > 0):
                            foreach ($movies as $m): ?>
                            <tr>
                                <td class="text-mono">#<?php echo str_pad($m['movie_id'],3,'0',STR_PAD_LEFT); ?></td>
                                <td>
                                    <?php if (!empty($m['image'])): ?>
                                        <img src="uploads/movies/<?php echo htmlspecialchars($m['image']); ?>" width="50" height="65" style="object-fit:cover;border-radius:4px;">
                                    <?php else: ?>
                                        <div style="width:50px;height:65px;background:#e9ecef;border-radius:4px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-film text-secondary"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold"><?php echo htmlspecialchars($m['title']); ?></td>
                                <td><span class="genre-pill <?php echo strtolower(str_replace('-','',$m['genre'])); ?>"><?php echo $m['genre']; ?></span></td>
                                <td><?php echo $m['duration']; ?></td>
                                <td>₱<?php echo number_format($m['price'], 2); ?></td>
                                <td><?php echo date('M d, Y', strtotime($m['release_date'])); ?></td>
                                <td>
                                    <div class="action-btns">
                                        <button class="btn-icon edit" onclick="openEditModal(<?php echo $m['movie_id']; ?>,'<?php echo addslashes($m['title']); ?>','<?php echo $m['genre']; ?>','<?php echo $m['duration']; ?>','<?php echo $m['release_date']; ?>','<?php echo addslashes($m['description']); ?>','<?php echo $m['price']; ?>','<?php echo !empty($m['image']) ? 'uploads/movies/'.htmlspecialchars($m['image']) : ''; ?>')"><i class="bi bi-pencil"></i></button>
                                        <button class="btn-icon delete" onclick="setDeleteMovie(<?php echo $m['movie_id']; ?>)"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach;
                        else: ?>
                            <tr><td colspan="8" class="text-center text-secondary py-4">No movies found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal-overlay d-none" id="movieModal">
        <div class="modal-panel">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title" id="movieModalTitle">Add Movie</h6>
                <button class="modal-close" onclick="closeModal('movieModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body">
                <form action="admin-movies.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="movie_id" id="edit_movie_id" value="">
                    <div class="mb-3 text-center">
                        <img src="" alt="" id="preview" width="150" height="150" class="img-thumbnail mb-2" style="object-fit:cover;display:none;">
                        <div id="preview_placeholder" style="width:150px;height:150px;background:#f0f0f0;border-radius:8px;display:flex;align-items:center;justify-content:center;margin:0 auto 8px auto;"><i class="bi bi-image text-secondary fs-2"></i></div>
                        <label class="dash-label">Movie Poster</label>
                        <input type="file" name="upload_img" id="upload_img" class="form-control mt-1" accept="image/*" onchange="previewimg(event);">
                    </div>
                    <div class="mb-3">
                        <label class="dash-label">Title</label>
                        <input type="text" name="title" id="edit_title" class="form-input" placeholder="Movie title" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="dash-label">Genre</label>
                            <select name="genre" id="edit_genre" class="form-input">
                                <?php foreach (['Action','Drama','Comedy','Horror','Sci-Fi','Romance'] as $g): ?>
                                <option><?php echo $g; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="dash-label">Duration (HH:MM:SS)</label>
                            <input type="text" name="duration" id="edit_duration" class="form-input" placeholder="02:18:00">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="dash-label">Release Date</label>
                            <input type="date" name="release_date" id="edit_release_date" class="form-input">
                        </div>
                        <div class="col-6">
                            <label class="dash-label">Price (₱)</label>
                            <input type="number" name="price" id="edit_price" class="form-input" placeholder="0.00" min="0" step="0.01" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="dash-label">Description</label>
                        <textarea name="description" id="edit_description" class="form-input" rows="3" placeholder="Movie description..."></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="savemovie" class="btn-dash-primary flex-grow-1">Save Movie</button>
                        <button type="button" class="btn-dash-secondary" onclick="closeModal('movieModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal-overlay d-none" id="deleteModal">
        <div class="modal-panel modal-panel-sm">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title">Confirm Delete</h6>
                <button class="modal-close" onclick="closeModal('deleteModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body text-center">
                <div class="delete-icon mb-3"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <p class="mb-1 fw-semibold">Delete this movie?</p>
                <p class="text-secondary small mb-4">This action cannot be undone. All related showtimes and bookings may be affected.</p>
                <form action="admin-movies.php" method="post">
                    <input type="hidden" name="delete_movie_id" id="delete_movie_id" value="">
                    <div class="d-flex gap-2">
                        <button type="submit" name="deletemovie" class="btn-dash-danger flex-grow-1">Yes, Delete</button>
                        <button type="button" class="btn-dash-secondary flex-grow-1" onclick="closeModal('deleteModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="script.js"></script>
    <script>
        function previewimg(event) {
            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('preview_placeholder');
            const file = event.target.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            }
        }

        function openEditModal(id, title, genre, duration, release_date, description, price, imgSrc) {
            document.getElementById('movieModalTitle').textContent = id ? 'Edit Movie' : 'Add Movie';
            document.getElementById('edit_movie_id').value         = id;
            document.getElementById('edit_title').value            = title;
            document.getElementById('edit_genre').value            = genre;
            document.getElementById('edit_duration').value         = duration;
            document.getElementById('edit_release_date').value     = release_date;
            document.getElementById('edit_description').value      = description;
            document.getElementById('edit_price').value            = price;

            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('preview_placeholder');
            if (imgSrc) {
                preview.src = imgSrc;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            } else {
                preview.src = '';
                preview.style.display = 'none';
                placeholder.style.display = 'flex';
            }
            openModal('movieModal');
        }

        function setDeleteMovie(id) {
            document.getElementById('delete_movie_id').value = id;
            openModal('deleteModal');
        }
    </script>
</body>
</html>