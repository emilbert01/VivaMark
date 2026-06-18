<?php

require_once "dbmoviebookingsystem.php";
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Employee — Theaters</title>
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
            <a href="employee-theaters.php" class="sidebar-link active"><i class="bi bi-building"></i> Theaters</a>
            <a href="employee-showtimes.php" class="sidebar-link"><i class="bi bi-calendar-week"></i> Showtimes</a>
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
                    <h5 class="topbar-title">Theaters</h5>
                    <p class="topbar-sub">Manage cinema halls and venues</p>
                </div>
            </div>
            <button class="btn-dash-primary" onclick="openModal('theaterModal')">
                <i class="bi bi-plus-lg me-1"></i> Add Theater
            </button>
        </div>

        <div class="dashboard-content">
            <div class="dash-card">
                <div class="d-flex gap-2 mb-4">
                    <form action="employee-theaters.php" method="post" class="d-flex gap-2">
                        <div class="search-box">
                            <i class="bi bi-search search-icon-dash"></i>
                            <input type="text" name="searchinput" class="search-input-dash" placeholder="Search theaters...">
                        </div>
                        <input type="submit" name="btnsearch" value="Search" class="btn btn-sm btn-outline-secondary">
                    </form>
                </div>
                <div class="table-wrapper">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Theater Name</th>
                                <th>Location</th>
                                <th>Capacity</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php

                        if (isset($_POST['btnsearch'])) {
                            $searchinput = $_POST['searchinput'];
                            $theatersql = "Select * from tbl_theater where theater_name LIKE '%".$searchinput."%' or location LIKE '%".$searchinput."%'";
                        } else {
                            $theatersql = "Select * from tbl_theater";
                        }

                        $result = $conn->query($theatersql);

                        foreach ($result as $theater) {
                            echo "<tr>";
                            echo "<td class='text-mono'>#T-".str_pad($theater['theater_id'], 2, '0', STR_PAD_LEFT)."</td>";
                            echo "<td class='fw-semibold'>".$theater['theater_name']."</td>";
                            echo "<td><i class='bi bi-geo-alt text-secondary me-1'></i>".$theater['location']."</td>";
                            echo "<td>".$theater['capacity']." seats</td>";
                            echo "<td>
                                    <div class='action-btns'>
                                        <button class='btn-icon edit' onclick=\"openEditModal(".$theater['theater_id'].", '".addslashes($theater['theater_name'])."', '".addslashes($theater['location'])."', '".addslashes($theater['capacity'])."')\"><i class='bi bi-pencil'></i></button>
                                        <button class='btn-icon delete' onclick=\"setDeleteTheater(".$theater['theater_id'].")\"><i class='bi bi-trash'></i></button>
                                    </div>
                                  </td>";
                            echo "</tr>";
                        }

                        ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Theater Modal -->
    <div class="modal-overlay d-none" id="theaterModal">
        <div class="modal-panel">
            <div class="modal-panel-header">
                <h6 class="modal-panel-title" id="theaterModalTitle">Add Theater</h6>
                <button class="modal-close" onclick="closeModal('theaterModal')"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-panel-body">
                <form action="employee-theaters.php" method="post">
                    <input type="hidden" name="theater_id" id="edit_theater_id" value="">
                    <div class="mb-3">
                        <label class="dash-label">Theater Name</label>
                        <input type="text" name="theater_name" id="edit_theater_name" class="form-input" placeholder="e.g. Cinema 1 — Hall A" required>
                    </div>
                    <div class="mb-3">
                        <label class="dash-label">Location</label>
                        <input type="text" name="location" id="edit_location" class="form-input" placeholder="e.g. SM City" required>
                    </div>
                    <div class="mb-4">
                        <label class="dash-label">Capacity (seats)</label>
                        <input type="text" name="capacity" id="edit_capacity" class="form-input" placeholder="180" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="savetheater" class="btn-dash-primary flex-grow-1">Save Theater</button>
                        <button type="button" class="btn-dash-secondary" onclick="closeModal('theaterModal')">Cancel</button>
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
                <p class="mb-1 fw-semibold">Delete this theater?</p>
                <p class="text-secondary small mb-4">All related seats and showtimes will also be affected.</p>
                <form action="employee-theaters.php" method="post">
                    <input type="hidden" name="delete_theater_id" id="delete_theater_id" value="">
                    <div class="d-flex gap-2">
                        <button type="submit" name="deletetheater" class="btn-dash-danger flex-grow-1">Yes, Delete</button>
                        <button type="button" class="btn-dash-secondary flex-grow-1" onclick="closeModal('deleteModal')">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="script.js"></script>
    <script>
        function openEditModal(id, name, location, capacity) {
            document.getElementById('theaterModalTitle').textContent = id ? 'Edit Theater' : 'Add Theater';
            document.getElementById('edit_theater_id').value   = id;
            document.getElementById('edit_theater_name').value = name;
            document.getElementById('edit_location').value     = location;
            document.getElementById('edit_capacity').value     = capacity;
            openModal('theaterModal');
        }
        function setDeleteTheater(id) {
            document.getElementById('delete_theater_id').value = id;
            openModal('deleteModal');
        }
    </script>
</body>
</html>

<?php

if (isset($_POST['savetheater'])) {
    $theater_id   = $_POST['theater_id'];
    $theater_name = $_POST['theater_name'];
    $location     = $_POST['location'];
    $capacity     = $_POST['capacity'];

    if ($theater_id == '') {
        $savesql = "Insert into tbl_theater (theater_name, location, capacity) 
        values ('$theater_name', '$location', '$capacity')";
    } else {
        $savesql = "Update tbl_theater set theater_name = '$theater_name', location = '$location', capacity = '$capacity' 
        where theater_id = '$theater_id'";
    }

    $result = $conn->query($savesql);

    if ($result == true) {
        ?>
        <script>
        Swal.fire({
            position: "center",
            icon: "success",
            title: "Theater Saved Successfully!",
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            window.location.href = "employee-theaters.php";
        });
        </script>
        <?php
    } else {
        echo $conn->error;
    }
}

if (isset($_POST['deletetheater'])) {
    $theater_id = $_POST['delete_theater_id'];

    $deletesql = "Delete from tbl_theater where theater_id = '".$theater_id."'";
    $result = $conn->query($deletesql);

    if ($result == true) {
        ?>
        <script>
        Swal.fire({
            position: "center",
            icon: "success",
            title: "Theater Deleted!",
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            window.location.href = "employee-theaters.php";
        });
        </script>
        <?php
    } else {
        echo $conn->error;
    }
}

?>