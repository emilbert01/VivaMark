<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require 'mail_config.php';

function send_verification($fullname, $email, $otp) {

    $mail = new PHPMailer(true);

    try {

        // ── SMTP Configuration ──────────────────────────────
        $mail->isSMTP();
        $mail->Host       = $smtp_host;
        $mail->SMTPAuth   = true;
        $mail->Username   = $smtp_username;
        $mail->Password   = $smtp_password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $smtp_port;

        // ── Recipients ──────────────────────────────────────
        $mail->setFrom('jhoncarlo.abutal.cics@ust.edu.ph', 'VivaMark');
        $mail->addAddress($email);

        // ── Email Content ───────────────────────────────────
        $mail->isHTML(true);
        $mail->Subject = 'Your VivaMark Verification Code';
        $mail->Body    = '
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0; padding:0; background-color:#111827; font-family:-apple-system, BlinkMacSystemFont, \'Segoe UI\', Arial, sans-serif;">

  <table width="100%" cellpadding="0" cellspacing="0" border="0"
         style="background-color:#111827; padding:48px 16px;">
    <tr>
      <td align="center">
        <table width="100%" cellpadding="0" cellspacing="0" border="0"
               style="max-width:520px;">

          <!-- ── Header ─────────────────────────────────── -->
          <tr>
            <td align="center"
                style="background:linear-gradient(135deg,#1c1c1c 0%,#1a1a2e 100%);
                       border-radius:16px 16px 0 0;
                       border:3px solid #2c2c2c;
                       border-bottom:none;
                       padding:32px 40px 28px;">

              <!-- Brand pill -->
              <div style="display:inline-block;
                          background:linear-gradient(135deg,#c94a00,#ff7043);
                          border-radius:8px;
                          padding:7px 20px;">
                <span style="color:#ffffff; font-size:22px; font-weight:800;
                             letter-spacing:0.1em; text-transform:uppercase;">
                  VivaMark
                </span>
              </div>

              <p style="margin:10px 0 0; font-size:11px; font-weight:700;
                        letter-spacing:0.18em; text-transform:uppercase;
                        color:rgba(255,255,255,0.3);">
                Movie Booking System
              </p>
            </td>
          </tr>

          <!-- ── Body ───────────────────────────────────── -->
          <tr>
            <td style="background:#ffffff;
                       border:3px solid #2c2c2c;
                       border-top:none;
                       border-bottom:none;
                       padding:36px 40px;">

              <!-- Greeting -->
              <h2 style="margin:0 0 10px; font-size:20px; font-weight:700; color:#1c1c1c;">
                Hello, ' . htmlspecialchars($fullname) . '!
              </h2>
              <p style="margin:0 0 24px; font-size:14px; color:#666; line-height:1.7;">
                Thank you for signing up at <strong style="color:#1c1c1c;">VivaMark</strong>.
                To complete your registration, enter the verification code below
                on the OTP page.
              </p>

              <!-- Divider -->
              <div style="height:1px; background:#eeeeee; margin-bottom:24px;"></div>

              <!-- OTP label -->
              <p style="margin:0 0 12px; font-size:11px; font-weight:700;
                        letter-spacing:0.16em; text-transform:uppercase; color:#999;">
                Your one-time verification code
              </p>

              <!-- OTP block -->
              <div style="background:linear-gradient(135deg,#1c1c1c 0%,#1a1a2e 100%);
                          border-radius:12px;
                          padding:28px 16px;
                          text-align:center;">
                <span style="font-size:42px; font-weight:800;
                             letter-spacing:0.28em; color:#ff7043;
                             font-variant-numeric:tabular-nums;">
                  ' . htmlspecialchars($otp) . '
                </span>
              </div>

              <!-- Expiry note -->
              <p style="margin:14px 0 0; font-size:12px; color:#aaa; text-align:center;">
                This code expires in <strong style="color:#888;">10 minutes</strong>.
                Never share it with anyone.
              </p>

              <!-- Divider -->
              <div style="height:1px; background:#eeeeee; margin:28px 0;"></div>

              <!-- Safety note -->
              <p style="margin:0; font-size:12px; color:#bbb; line-height:1.7;">
                If you did not create a VivaMark account, you can safely ignore
                this email — no further action is needed.
              </p>

            </td>
          </tr>

          <!-- ── Footer ─────────────────────────────────── -->
          <tr>
            <td align="center"
                style="background:#1c1c1c;
                       border-radius:0 0 16px 16px;
                       border:3px solid #2c2c2c;
                       border-top:1px solid rgba(255,255,255,0.06);
                       padding:20px 32px;">
              <p style="margin:0 0 3px; font-size:12px;
                        color:rgba(255,255,255,0.3);">
                &copy; 2026 VivaMark &mdash; Movie Booking System
              </p>
              <p style="margin:0; font-size:11px; color:rgba(255,255,255,0.15);">
                Powered and Developed by VivaMark
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>

</body>
</html>';

        // Plain-text fallback for clients that can't render HTML
        $mail->AltBody = "Hello, {$fullname}!\n\n"
            . "Thank you for signing up at VivaMark.\n\n"
            . "Your verification code is: {$otp}\n\n"
            . "This code expires in 10 minutes. Never share it with anyone.\n\n"
            . "If you did not create a VivaMark account, please ignore this email.\n\n"
            . "— VivaMark Team";

        $mail->send();

        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Email Sent!',
                text: 'A verification code has been sent to your email address.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#1c1c1c'
            });
        </script>";

    } catch (Exception $e) {

        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Email Failed',
                text: 'We could not send the verification email. Please try again.',
                footer: '" . addslashes($mail->ErrorInfo) . "',
                confirmButtonColor: '#c94a00'
            });
        </script>";
    }
}
?>