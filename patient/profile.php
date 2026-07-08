<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');
$page_title = 'My Profile';

$userId = $_SESSION['user_id'];
$success = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $gender = $_POST['gender'] ?? 'Other';
    $blood_group = trim($_POST['blood_group'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name === '') {
        $errors[] = 'Name cannot be empty.';
    }

    if (empty($errors)) {
        $u = $conn->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
        $u->bind_param('ssi', $name, $phone, $userId);
        $u->execute();

        $p = $conn->prepare("UPDATE patients SET age=?, gender=?, blood_group=?, address=? WHERE user_id=?");
        $p->bind_param('isssi', $age, $gender, $blood_group, $address, $userId);
        $p->execute();

        $_SESSION['name'] = $name;
        $success = 'Profile updated successfully.';
    }
}

$stmt = $conn->prepare("SELECT u.*, p.age, p.gender, p.blood_group, p.address FROM users u JOIN patients p ON p.user_id = u.id WHERE u.id = ?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

include '../includes/header.php';
?>

<div class="dash-shell">
  <?php include '../includes/patient_sidebar.php'; ?>
  <main class="dash-main">
    <div class="dash-header">
      <div><h1>My Profile</h1><p>Keep your personal and medical details up to date.</p></div>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo h($success); ?></div><?php endif; ?>
    <?php foreach ($errors as $e): ?><div class="alert alert-error"><?php echo h($e); ?></div><?php endforeach; ?>

    <div class="profile-hero">
      <div class="profile-avatar"><?php echo strtoupper(substr($patient['name'],0,1)); ?></div>
      <div>
        <h2 style="margin-bottom:2px;"><?php echo h($patient['name']); ?></h2>
        <p style="margin:0;color:var(--ink-soft);"><?php echo h($patient['email']); ?></p>
      </div>
    </div>

    <div class="card" style="max-width:640px;">
      <form method="post">
        <div class="form-row">
          <div class="form-group">
            <label for="name">Full name</label>
            <input class="form-control" type="text" id="name" name="name" value="<?php echo h($patient['name']); ?>" required>
          </div>
          <div class="form-group">
            <label for="phone">Phone</label>
            <input class="form-control" type="text" id="phone" name="phone" value="<?php echo h($patient['phone']); ?>">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="age">Age</label>
            <input class="form-control" type="number" id="age" name="age" value="<?php echo h($patient['age']); ?>">
          </div>
          <div class="form-group">
            <label for="gender">Gender</label>
            <select class="form-control" id="gender" name="gender">
              <?php foreach (['Male','Female','Other'] as $g): ?>
                <option value="<?php echo $g; ?>" <?php echo $patient['gender']==$g?'selected':''; ?>><?php echo $g; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="blood_group">Blood group</label>
            <input class="form-control" type="text" id="blood_group" name="blood_group" value="<?php echo h($patient['blood_group']); ?>" placeholder="e.g. O+">
          </div>
          <div class="form-group">
            <label for="address">Address</label>
            <input class="form-control" type="text" id="address" name="address" value="<?php echo h($patient['address']); ?>">
          </div>
        </div>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </form>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
