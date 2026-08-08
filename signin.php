<?php
require_once 'config/db.php';
require_once 'includes/auth.php';

if (is_logged_in()) {
  redirect_to_dashboard();
}

$page_title = 'Sign in';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $user = $stmt->get_result()->fetch_assoc();

  if ($user && password_verify($password, $user['password'])) {
    if ($user['status'] !== 'active') {
      $error = 'Your account has been deactivated. Please contact support.';
    } else {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['name'] = $user['name'];
      $_SESSION['role'] = $user['role'];
      redirect_to_dashboard();
    }
  } else {
    $error = 'Invalid email or password.';
  }
}

include 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card">
    <h2>Welcome back</h2>
    <p class="auth-sub">Sign in to manage your appointments and reports.</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?php echo h($error); ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="form-group">
        <label for="email">Email</label>
        <input class="form-control" type="email" id="email" name="email" required autofocus>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input class="form-control" type="password" id="password" name="password" required>
        <div style="text-align:right;margin-top:6px;">
          <a href="forgot_password.php" style="font-size:.85rem;color:var(--pulse);font-weight:600;">Forgot
            password?</a>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Sign in</button>
    </form>
    <div class="auth-foot">Don't have an account? <a href="signup.php">Create one</a></div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>