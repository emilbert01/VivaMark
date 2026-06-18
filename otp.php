<?php
session_start();
require "dbmoviebookingsystem.php";

// Process form submission first, store result in session, then redirect back
// This is the POST → redirect → GET pattern, which guarantees the page
// is always served as a full HTML document before any alert fires.
if (isset($_POST['ver'])) {
    $userotp = $_POST['otp'];

    $otpsql = "SELECT * FROM tbl_userdetails WHERE otp = '" . $userotp . "'";
    $result = $conn->query($otpsql);

    if ($result->num_rows == 1) {
        $updatesql = "UPDATE tbl_userdetails SET otp = NULL, status = 'Active' WHERE otp = '" . $userotp . "'";
        $conn->query($updatesql);
        $_SESSION['otp_status'] = 'success';
    } else {
        $_SESSION['otp_status'] = 'error';
    }

    header("Location: otp.php");
    exit;
}

// Pull the status set above (if any) and clear it immediately
$otp_status = $_SESSION['otp_status'] ?? null;
unset($_SESSION['otp_status']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VivaMark | OTP Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .otp-inputs {
            display: flex;
            gap: 10px;
            justify-content: center;
        }
        .otp-digit {
            width: 52px;
            height: 58px;
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            color: #111;
            background: #fff;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            caret-color: #c94a00;
        }
        .otp-digit:focus {
            border-color: #1c1c1c;
            box-shadow: 0 0 0 3px rgba(28,28,28,0.08);
        }
        .otp-digit.filled {
            border-color: #c94a00;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100 custom-bg-gradient">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 py-2">
        <div class="container-fluid">
            <a class="navbar-brand m-0 p-0" href="login-final.php">
                <img src="logo.png" alt="VivaMark" style="height: 40px; width: auto;">
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container flex-grow-1 d-flex align-items-center justify-content-center py-4">
        <div class="col-12 col-sm-9 col-md-6 col-lg-4">

            <!-- OTP Card -->
            <div class="card login-card mb-4">

                <!-- Icon + heading -->
                <div class="text-center mb-4">
                    <div style="width:56px; height:56px; border-radius:14px;
                                background:linear-gradient(135deg,#c94a00,#ff7043);
                                display:flex; align-items:center; justify-content:center;
                                margin:0 auto 16px;">
                        <i class="bi bi-shield-lock-fill" style="font-size:24px; color:#fff;"></i>
                    </div>
                    <h5 class="fw-bold mb-1" style="font-size:13px; color:#888; letter-spacing:0.12em; text-transform:uppercase;">
                        Email Verification
                    </h5>
                    <p class="mb-0" style="font-size:13px; color:#aaa; line-height:1.6;">
                        We sent a 6-digit code to your email.<br>Enter it below to verify your account.
                    </p>
                </div>

                <!-- OTP Form -->
                <form action="otp.php" method="POST" id="otpForm">

                    <div class="otp-inputs mb-4">
                        <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                        <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                        <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                        <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                        <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                        <input class="otp-digit" type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                    </div>

                    <input type="hidden" name="otp" id="otpHidden">

                    <button type="submit" name="ver" class="btn-login">
                        Verify Code
                    </button>

                </form>

                <div class="mt-3 text-center">
                    <a href="signup.php" class="forgot-link">
                        <i class="bi bi-arrow-left me-1"></i> Back to Sign Up
                    </a>
                </div>

            </div>

            <!-- OR Divider -->
            <div class="or-divider">
                <div class="or-line"></div>
                <span class="or-label">OR</span>
                <div class="or-line"></div>
            </div>

            <a href="login-final.php" class="btn-signup bg-dark">Log in to existing account</a>

        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 border-top border-secondary border-opacity-10">
        <p class="m-0 text-secondary" style="font-size: 0.8rem;">
            &copy; 2026 VivaMark. Movie Booking System<br>
            Powered and Developed by VivaMark
        </p>
    </footer>

    <!-- SweetAlert2 must be loaded BEFORE any Swal.fire() call -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        /* ── Fire alert AFTER SweetAlert is loaded ── */
        <?php if ($otp_status === 'success'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Verified!',
            text: 'Your email has been successfully verified.',
            confirmButtonText: 'Go to Login',
            confirmButtonColor: '#1c1c1c'
        }).then(() => {
            window.location.href = 'login-final.php';
        });
        <?php elseif ($otp_status === 'error'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Invalid Code',
            text: 'The OTP you entered is incorrect. Please try again.',
            confirmButtonText: 'Try Again',
            confirmButtonColor: '#c94a00'
        });
        <?php endif; ?>

        /* ── OTP digit-box logic ── */
        const digits = document.querySelectorAll('.otp-digit');
        const hidden = document.getElementById('otpHidden');
        const form   = document.getElementById('otpForm');

        digits.forEach((input, idx) => {
            input.addEventListener('input', () => {
                const val = input.value.replace(/\D/g, '');
                input.value = val;
                input.classList.toggle('filled', val !== '');
                if (val && idx < digits.length - 1) digits[idx + 1].focus();
                syncHidden();
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && idx > 0) {
                    digits[idx - 1].focus();
                    digits[idx - 1].value = '';
                    digits[idx - 1].classList.remove('filled');
                    syncHidden();
                }
            });

            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pasted = (e.clipboardData || window.clipboardData)
                    .getData('text').replace(/\D/g, '').slice(0, 6);
                pasted.split('').forEach((ch, i) => {
                    if (digits[i]) {
                        digits[i].value = ch;
                        digits[i].classList.add('filled');
                    }
                });
                digits[Math.min(pasted.length, digits.length - 1)].focus();
                syncHidden();
            });
        });

        function syncHidden() {
            hidden.value = Array.from(digits).map(d => d.value).join('');
        }

        form.addEventListener('submit', (e) => {
            syncHidden();
            if (hidden.value.length < 6) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplete Code',
                    text: 'Please enter all 6 digits of your verification code.',
                    confirmButtonColor: '#1c1c1c'
                });
            }
        });

        digits[0].focus();
    </script>

</body>
</html>