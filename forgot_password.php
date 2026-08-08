<?php
require_once 'config/db.php';
require_once 'config/mail.php';
require_once 'includes/auth.php';
require_once 'includes/mailer.php';

if (is_logged_in()) { redirect_to_dashboard(); }

$page_title = 'Forgot Password';
$message = '';
$messageType = 'success'; // success | error

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';
    } else {
        $stmt = $conn->prepare("SELECT id, name FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user) {
            // Remove any previous OTPs for this user so only the newest one is valid
            $del = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
            $del->bind_param('i', $user['id']);
            $del->execute();

            // Generate a 6-digit numeric OTP; only its HASH is stored in the DB
            $otp = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $otpHash = hash('sha256', $otp);
            $expiresAt = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY_MINUTES . ' minutes'));

            $ins = $conn->prepare("INSERT INTO password_resets (user_id, otp_hash, expires_at) VALUES (?, ?, ?)");
            $ins->bind_param('iss', $user['id'], $otpHash, $expiresAt);
            $ins->execute();

            $sendResult = send_otp_email($email, $user['name'], $otp);

            if ($sendResult === true) {
                // Remember which email this OTP belongs to for the next page
                $_SESSION['otp_reset_email'] = $email;
                header('Location: verify_otp.php');
                exit;
            } else {
                // Shown here to help with debugging during development.
                $message = 'Could not send the email. SMTP error: ' . h($sendResult) . ' — please check config/mail.php.';
                $messageType = 'error';
            }
        } else {
            // Same generic message whether or not the email exists,
            // so we don't reveal which emails are registered.
            $message = 'If that email is registered, a verification code has been sent.';
            $messageType = 'success';
        }
    }
}

include 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card">
    <h2>Forgot your password?</h2>
    <p class="auth-sub">Enter your account email and we'll send you a 6-digit verification code.</p>

    <?php if ($message): ?>
      <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'error'; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="form-group">
        <label for="email">Email</label>
        <input class="form-control" type="email" id="email" name="email" required autofocus>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Send verification code</button>
    </form>
    <div class="auth-foot"><a href="signin.php">Back to sign in</a></div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
