<?php
require_once 'config/db.php';
require_once 'includes/auth.php';

if (is_logged_in()) { redirect_to_dashboard(); }

$page_title = 'Sign up';
$errors = [];
$old = ['name'=>'','email'=>'','phone'=>'','role'=>'patient'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']  = trim($_POST['name'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $old['phone'] = trim($_POST['phone'] ?? '');
    $old['role']  = $_POST['role'] ?? 'patient';
    $password     = $_POST['password'] ?? '';

    if ($old['name'] === '' || $old['email'] === '' || $password === '') {
        $errors[] = 'Name, email and password are required.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param('s', $old['email']);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $errors[] = 'An account with this email already exists.';
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $old['name'], $old['email'], $hash, $old['role'], $old['phone']);
        $stmt->execute();
        $userId = $stmt->insert_id;

        if ($old['role'] === 'doctor') {
            $spec = trim($_POST['specialization'] ?? 'General Physician');
            $qual = trim($_POST['qualification'] ?? '');
            $exp  = (int)($_POST['experience_years'] ?? 0);
            $fee  = (float)($_POST['consultation_fee'] ?? 0);
            $d = $conn->prepare("INSERT INTO doctors (user_id, specialization, qualification, experience_years, consultation_fee) VALUES (?, ?, ?, ?, ?)");
            $d->bind_param('issid', $userId, $spec, $qual, $exp, $fee);
            $d->execute();
        } else {
            $age = (int)($_POST['age'] ?? 0);
            $gender = $_POST['gender'] ?? 'Other';
            $p = $conn->prepare("INSERT INTO patients (user_id, age, gender) VALUES (?, ?, ?)");
            $p->bind_param('iis', $userId, $age, $gender);
            $p->execute();
        }

        $_SESSION['user_id'] = $userId;
        $_SESSION['name'] = $old['name'];
        $_SESSION['role'] = $old['role'];
        redirect_to_dashboard();
    }
}

include 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="auth-card">
    <h2>Create your account</h2>
    <p class="auth-sub">Join as a patient to book appointments, or as a doctor to manage your schedule.</p>

    <?php foreach ($errors as $e): ?>
      <div class="alert alert-error"><?php echo h($e); ?></div>
    <?php endforeach; ?>

    <form method="post">
      <div class="role-toggle">
        <label>
          <input type="radio" name="role" value="patient" <?php echo $old['role']=='patient'?'checked':''; ?>>
          <span>I'm a Patient</span>
        </label>
        <label>
          <input type="radio" name="role" value="doctor" <?php echo $old['role']=='doctor'?'checked':''; ?>>
          <span>I'm a Doctor</span>
        </label>
      </div>

      <div class="form-group">
        <label for="name">Full name</label>
        <input class="form-control" type="text" id="name" name="name" value="<?php echo h($old['name']); ?>" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label for="email">Email</label>
          <input class="form-control" type="email" id="email" name="email" value="<?php echo h($old['email']); ?>" required>
        </div>
        <div class="form-group">
          <label for="phone">Phone</label>
          <input class="form-control" type="text" id="phone" name="phone" value="<?php echo h($old['phone']); ?>">
        </div>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input class="form-control" type="password" id="password" name="password" minlength="6" required>
      </div>

      <div id="patientFields" style="display:<?php echo $old['role']=='doctor'?'none':'block'; ?>;">
        <div class="form-row">
          <div class="form-group">
            <label for="age">Age</label>
            <input class="form-control" type="number" id="age" name="age" min="0" max="120">
          </div>
          <div class="form-group">
            <label for="gender">Gender</label>
            <select class="form-control" id="gender" name="gender">
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Other">Other</option>
            </select>
          </div>
        </div>
      </div>

      <div id="doctorFields" style="display:<?php echo $old['role']=='doctor'?'block':'none'; ?>;">
        <div class="form-group">
          <label for="specialization">Specialization</label>
          <input class="form-control" type="text" id="specialization" name="specialization" placeholder="e.g. Cardiologist">
        </div>
        <div class="form-group">
          <label for="qualification">Qualification</label>
          <input class="form-control" type="text" id="qualification" name="qualification" placeholder="e.g. MBBS, FCPS">
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="experience_years">Experience (years)</label>
            <input class="form-control" type="number" id="experience_years" name="experience_years" min="0">
          </div>
          <div class="form-group">
            <label for="consultation_fee">Fee (Tk)</label>
            <input class="form-control" type="number" id="consultation_fee" name="consultation_fee" min="0">
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-block">Create account</button>
    </form>
    <div class="auth-foot">Already have an account? <a href="signin.php">Sign in</a></div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
