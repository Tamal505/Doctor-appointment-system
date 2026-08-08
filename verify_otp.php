<?php
require_once 'config/db.php';
require_once 'config/mail.php';
require_once 'includes/auth.php';

if (is_logged_in()) { redirect_to_dashboard(); }

// Must have come from forgot_password.php with an email in session
if (empty($_SESSION['otp_reset_email'])) {
    header('Location: forgot_password.php');
    exit;
}
$email = $_SESSION['otp_reset_email'];

$page_title = 'Verify Code';
$errors = [];
$success = false;

// Look up the user + their active (unexpired) OTP record
$stmt = $conn->prepare("SELECT u.id as user_id, u.name, pr.id as reset_id, pr.otp_hash, pr.attempts, pr.expires_at
    FROM users u JOIN password_resets pr ON pr.user_id = u.id
    WHERE u.email = ? ORDER BY pr.id DESC LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$reset = $stmt->get_result()->fetch_assoc();

$expired = !$reset || strtotime($reset['expires_at']) < time();
$locked  = $reset && $reset['attempts'] >= OTP_MAX_ATTEMPTS;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$expired && !$locked) {
    $otpInput = trim($_POST['otp'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    $otpHashInput = hash('sha256', $otpInput);

    if ($otpHashInput !== $reset['otp_hash']) {
        // Wrong code — count the attempt
        $u = $conn->prepare("UPDATE password_resets SET attempts = attempts + 1 WHERE id = ?");
        $u->bind_param('i', $reset['reset_id']);
        $u->execute();

        $remaining = OTP_MAX_ATTEMPTS - ($reset['attempts'] + 1);
        if ($remaining <= 0) {
            $errors[] = 'Too many incorrect attempts. Please request a new code.';
            $locked = true;
        } else {
            $errors[] = "Incorrect code. $remaining attempt(s) remaining.";
        }
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $u = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $u->bind_param('si', $hash, $reset['user_id']);
        $u->execute();

        // Invalidate the OTP so it can't be reused
        $d = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
        $d->bind_param('i', $reset['user_id']);
        $d->execute();

        unset($_SESSION['otp_reset_email']);
        $success = true;
    }
}

include 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card">
    <?php if ($success): ?>
      <h2>Password updated</h2>
      <p class="auth-sub">Your password has been changed successfully.</p>
      <div class="alert alert-success">You can now sign in with your new password.</div>
      <a href="signin.php" class="btn btn-primary btn-block">Go to sign in</a>

    <?php elseif ($expired || $locked): ?>
      <h2><?php echo $locked ? 'Too many attempts' : 'Code expired'; ?></h2>
      <p class="auth-sub">
        <?php echo $locked
          ? 'You entered the wrong code too many times. For your security, please request a new one.'
          : 'This verification code has expired. Codes are valid for ' . OTP_EXPIRY_MINUTES . ' minutes.'; ?>
      </p>
      <div class="alert alert-error">Please request a new verification code.</div>
      <a href="forgot_password.php" class="btn btn-primary btn-block">Request new code</a>

    <?php else: ?>
      <h2>Enter verification code</h2>
      <p class="auth-sub">We sent a 6-digit code to <strong><?php echo h($email); ?></strong>. Enter it below along with your new password.</p>

      <?php foreach ($errors as $e): ?>
        <div class="alert alert-error"><?php echo h($e); ?></div>
      <?php endforeach; ?>

      <form method="post">
        <div class="form-group">
          <label for="otp">Verification code</label>
          <input class="form-control" type="text" id="otp" name="otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                 style="letter-spacing:8px;font-family:var(--font-mono);font-size:1.2rem;text-align:center;" required autofocus>
        </div>
        <div class="form-group">
          <label for="password">New password</label>
          <input class="form-control" type="password" id="password" name="password" minlength="6" required>
        </div>
        <div class="form-group">
          <label for="confirm_password">Confirm new password</label>
          <input class="form-control" type="password" id="confirm_password" name="confirm_password" minlength="6" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Reset password</button>
      </form>
      <div class="auth-foot">
        Didn't get a code? <a href="forgot_password.php">Send again</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
