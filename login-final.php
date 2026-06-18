<?php

require_once "dbmoviebookingsystem.php";
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex flex-column min-vh-100 custom-bg-gradient">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 py-2">
        <div class="container-fluid">
            <a class="navbar-brand m-0 p-0" href="#">
                <img src="logo.png" alt="VivaMark" style="height: 40px; width: auto;">
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container flex-grow-1 d-flex align-items-center justify-content-center py-4">
        <div class="col-12 col-sm-9 col-md-6 col-lg-4">

            <!-- Login Card -->
            <div class="card login-card mb-4">
                <form action="login-final.php" method="POST">

                    <div class="mb-3">
                        <label for="email" class="form-label text-secondary fw-semibold small">Email</label>
                        <input type="email" name="email" id="email" class="form-input" placeholder="example@email.com" required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label text-secondary fw-semibold small">Password</label>
                        <div class="password-group">
                            <input type="password" name="password" id="password" class="form-input" placeholder="•••••••••" required>
                            <span class="toggle-password" id="togglePassword">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </span>
                        </div>
                    </div>

                    <input type="submit" value="Log In" name="sub" class="btn-login">

                    <div class="mt-3">
                        <a href="#" class="forgot-link">Forgot password?</a>
                    </div>

                </form>
            </div>

            <!-- OR Divider -->
            <div class="or-divider">
                <div class="or-line"></div>
                <span class="or-label">OR</span>
                <div class="or-line"></div>
            </div>

            <!-- Sign Up -->
            <a href="signup.php" class="btn-signup bg-dark">Sign up</a>

        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 border-top border-secondary border-opacity-10">
        <p class="m-0 text-secondary" style="font-size: 0.8rem;">
            &copy; 2026 VivaMark. Movie Booking System<br>
            Powered and Developed by Vivamark
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="script.js"></script>

</body>
</html>

<?php

if (isset($_POST['sub'])) {

    $email    = $_POST['email'];
    $password = md5($_POST['password']);

    $loginsql = "Select * from tbl_userdetails where email = '".$email."' and password = '".$password."'";
    $result   = $conn->query($loginsql);

    if ($result->num_rows == 1) {
        $fieldname = $result->fetch_assoc();

        $_SESSION['user_id']  = $fieldname['user_id'];
        $_SESSION['fname']    = $fieldname['fname'];
        $_SESSION['lname']    = $fieldname['lname'];
        $_SESSION['fullname'] = $fieldname['fname']." ".$fieldname['lname'];
        $_SESSION['usertype'] = $fieldname['usertype'];

        if ($fieldname['usertype'] == 'Admin') {
            $redirect = "admin-dashboard.php";
        } elseif ($fieldname['usertype'] == 'Employee') {
            $redirect = "employee-dashboard.php";
        } else {
            $redirect = "movies.php";
        }

        ?>
        <script>
        window.location.href = "<?php echo $redirect; ?>";
        </script>
        <?php

    } else {
        ?>
        <script>
        Swal.fire({
            position: "center",
            icon: "error",
            title: "Invalid email / password",
            showConfirmButton: false,
            timer: 1500
        });
        </script>
        <?php
    }
}

?>