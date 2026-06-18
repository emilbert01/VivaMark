<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | Sign Up</title>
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
        <div class="col-12 col-sm-10 col-md-7 col-lg-5">

            <!-- Sign Up Card -->
            <div class="card login-card mb-4">
                <h6 class="fw-bold text-secondary mb-4 small text-uppercase ls-wide">Create your account</h6>
                <form action="signup.php" method="POST">

                    <!-- Name Row -->
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label for="firstName" class="form-label text-secondary fw-semibold small">First Name</label>
                            <input type="text" name="firstName" id="firstName" class="form-input" placeholder="Juan" required>
                        </div>
                        <div class="col-6">
                            <label for="lastName" class="form-label text-secondary fw-semibold small">Last Name</label>
                            <input type="text" name="lastName" id="lastName" class="form-input" placeholder="Dela Cruz" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label text-secondary fw-semibold small">Email</label>
                        <input type="email" name="email" id="email" class="form-input" placeholder="example@email.com" required>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label for="phone" class="form-label text-secondary fw-semibold small">Phone Number</label>
                        <input type="tel" name="phone" id="phone" class="form-input" placeholder="+63 912 345 6789" required>
                    </div>

                    <!-- Birthday & Age Row -->
                    <div class="row g-3 mb-3">
                        <div class="col-8">
                            <label for="birthday" class="form-label text-secondary fw-semibold small">Birthday</label>
                            <input type="date" name="birthday" id="birthday" class="form-input" required>
                        </div>
                        <div class="col-4">
                            <label for="age" class="form-label text-secondary fw-semibold small">Age</label>
                            <input type="number" name="age" id="age" class="form-input" placeholder="21" min="1" max="120" required readonly>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label text-secondary fw-semibold small">Password</label>
                        <div class="password-group">
                            <input type="password" name="password" id="password" class="form-input" placeholder="•••••••••" required>
                            <span class="toggle-password" id="togglePassword">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </span>
                        </div>
                        <div class="password-strength mt-2" id="strengthBar">
                            <div class="strength-track">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                            <span class="strength-label" id="strengthLabel"></span>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="confirmPassword" class="form-label text-secondary fw-semibold small">Confirm Password</label>
                        <div class="password-group">
                            <input type="password" name="confirmPassword" id="confirmPassword" class="form-input" placeholder="•••••••••" required>
                            <span class="toggle-password" id="toggleConfirm">
                                <i class="bi bi-eye-slash" id="toggleConfirmIcon"></i>
                            </span>
                        </div>
                        <small class="match-msg" id="matchMsg"></small>
                    </div>

                    <!-- Terms -->
                    <div class="mb-4 d-flex align-items-start gap-2">
                        <input type="checkbox" id="terms" name="terms" class="form-check-input mt-1" required>
                        <label for="terms" class="small text-secondary">
                            I agree to the <a href="#" class="forgot-link">Terms of Service</a> and <a href="#" class="forgot-link">Privacy Policy</a>
                        </label>
                    </div>

                    <input type="submit" value="Create Account" name="sub" class="btn-login">

                </form>
            </div>

            <!-- OR Divider -->
            <div class="or-divider">
                <div class="or-line"></div>
                <span class="or-label">OR</span>
                <div class="or-line"></div>
            </div>

            <!-- Back to Login -->
            <a href="login-final.php" class="btn-signup bg-dark">Log in to existing account</a>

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

require_once "dbmoviebookingsystem.php";
require "verifyemail.php";

if (isset($_POST['sub'])) {

    $fname    = $_POST['firstName'];
    $lname    = $_POST['lastName'];
    $email    = $_POST['email'];
    $contact  = $_POST['phone'];
    $birthday = $_POST['birthday'];
    $age      = $_POST['age'];
    $password = md5($_POST['password']);


    $otp = rand(000000, 999999);
    
    $insertsql = "Insert into tbl_userdetails (fname, lname, email, contact, birthday, age, password, usertype, otp, status) 
    values ('$fname', '$lname', '$email', '$contact', '$birthday', $age, '$password', 'Customer', $otp, 'Pending')";
    $result = $conn->query($insertsql);

    
    if ($result == True) {

        send_verification($fname . ' ' . $lname, $email, $otp);

        ?>

        <script>

        Swal.fire({
        position: "center",
        icon: "success",
        title: "Successfully Submitted!",
        showConfirmButton: false,
        timer: 1500
        }).then(() => {
          window.location.href = "otp.php";
        });

        </script>
        <?php

    } else {
        echo $conn->error;
    }

}


?>