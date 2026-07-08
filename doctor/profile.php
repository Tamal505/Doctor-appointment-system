<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_role('doctor');
$page_title = 'My Profile';

$userId = $_SESSION['user_id'];
$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $experience = (int)($_POST['experience_years'] ?? 0);
    $fee = (float)($_POST['consultation_fee'] ?? 0);
    $bio = trim($_POST['bio'] ?? '');
    $available_days = trim($_POST['available_days'] ?? '');
    $available_time = trim($_POST['available_time'] ?? '');

    if ($name === '' || $specialization === '') {
        $errors[] = 'Name and specialization are required.';
    }

    if (empty($errors)) {
        $u = $conn->prepare("UPDATE users SET name=?, phone=? WHERE id=?");
        $u->bind_param('ssi', $name, $phone, $userId);
        $u->execute();

        $d = $conn->prepare("UPDATE doctors SET specialization=?, qualification=?, experience_years=?, consultation_fee=?, bio=?, available_days=?, available_time=? WHERE user_id=?");
        $d->bind_param('ssidsssi', $specialization, $qualification, $experience, $fee, $bio, $available_days, $available_time, $userId);
        $d->execute();

        $_SESSION['name'] = $name;
        $success = 'Profile updated successfully.';
    }
}

$stmt = $conn->prepare("SELECT u.*, d.* FROM users u JOIN doctors d ON d.user_id = u.id WHERE u.id = ?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();

include '../includes/header.php';
?>

<div class="dash-shell">
  <?php include '../includes/doctor_sidebar.php'; ?>
  <main class="dash-main">
    <div class="dash-header">
      <div><h1>My Profile</h1><p>Update the details patients see on your public profile.</p></div>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo h($success); ?></div><?php endif; ?>
    <?php foreach ($errors as $e): ?><div class="alert alert-error"><?php echo h($e); ?></div><?php endforeach; ?>

    <div class="card" style="max-width:700px;">
      <form method="post">
        <div class="form-row">
          <div class="form-group">
            <label for="name">Full name</label>
            <input class="form-control" type="text" id="name" name="name" value="<?php echo h($doctor['name']); ?>" required>
          </div>
          <div class="form-group">
            <label for="phone">Phone</label>
            <input class="form-control" type="text" id="phone" name="phone" value="<?php echo h($doctor['phone']); ?>">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="specialization">Specialization</label>
            <input class="form-control" type="text" id="specialization" name="specialization" value="<?php echo h($doctor['specialization']); ?>" required>
          </div>
          <div class="form-group">
            <label for="qualification">Qualification</label>
            <input class="form-control" type="text" id="qualification" name="qualification" value="<?php echo h($doctor['qualification']); ?>">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="experience_years">Experience (years)</label>
            <input class="form-control" type="number" id="experience_years" name="experience_years" value="<?php echo h($doctor['experience_years']); ?>">
          </div>
          <div class="form-group">
            <label for="consultation_fee">Fee (Tk)</label>
            <input class="form-control" type="number" id="consultation_fee" name="consultation_fee" value="<?php echo h($doctor['consultation_fee']); ?>">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="available_days">Available days</label>
            <input class="form-control" type="text" id="available_days" name="available_days" value="<?php echo h($doctor['available_days']); ?>" placeholder="e.g. Sat-Wed">
          </div>
          <div class="form-group">
            <label for="available_time">Available time</label>
            <input class="form-control" type="text" id="available_time" name="available_time" value="<?php echo h($doctor['available_time']); ?>" placeholder="e.g. 10:00 AM - 5:00 PM">
          </div>
        </div>
        <div class="form-group">
          <label for="bio">Bio</label>
          <textarea class="form-control" id="bio" name="bio" rows="4"><?php echo h($doctor['bio']); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
