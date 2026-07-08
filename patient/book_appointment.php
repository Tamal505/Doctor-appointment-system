<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');
$page_title = 'Book Appointment';

$stmt = $conn->prepare("SELECT id FROM patients WHERE user_id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$patientId = $stmt->get_result()->fetch_assoc()['id'];

$doctors = $conn->query("SELECT d.*, u.name FROM doctors d JOIN users u ON u.id=d.user_id WHERE u.status='active' ORDER BY u.name");

$selectedDoctorId = (int)($_GET['doctor_id'] ?? 0);
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctorId = (int)$_POST['doctor_id'];
    $date = $_POST['appointment_date'] ?? '';
    $time = trim($_POST['appointment_time'] ?? '');
    $reason = trim($_POST['reason'] ?? '');

    if (!$doctorId || !$date || !$time) {
        $errors[] = 'Please choose a doctor, date, and time.';
    } elseif (strtotime($date) < strtotime(date('Y-m-d'))) {
        $errors[] = 'Appointment date cannot be in the past.';
    }

    if (empty($errors)) {
        $ins = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason) VALUES (?, ?, ?, ?, ?)");
        $ins->bind_param('iisss', $patientId, $doctorId, $date, $time, $reason);
        $ins->execute();
        $success = 'Appointment request sent! The doctor will confirm it shortly.';
        $selectedDoctorId = $doctorId;
    }
}

include '../includes/header.php';
?>

<div class="dash-shell">
  <?php include '../includes/patient_sidebar.php'; ?>
  <main class="dash-main">
    <div class="dash-header">
      <div><h1>Book an Appointment</h1><p>Pick a doctor, date and time that works for you.</p></div>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo h($success); ?></div><?php endif; ?>
    <?php foreach ($errors as $e): ?><div class="alert alert-error"><?php echo h($e); ?></div><?php endforeach; ?>

    <div class="card" style="max-width:640px;">
      <form method="post">
        <div class="form-group">
          <label for="doctor_id">Doctor</label>
          <select class="form-control" id="doctor_id" name="doctor_id" required>
            <option value="">-- Select a doctor --</option>
            <?php while ($d = $doctors->fetch_assoc()): ?>
              <option value="<?php echo $d['id']; ?>" <?php echo $selectedDoctorId==$d['id']?'selected':''; ?>>
                <?php echo h($d['name']) . ' — ' . h($d['specialization']) . ' (Tk ' . number_format($d['consultation_fee']) . ')'; ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="appointment_date">Date</label>
            <input class="form-control" type="date" id="appointment_date" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
          </div>
          <div class="form-group">
            <label for="appointment_time">Time</label>
            <input class="form-control" type="time" id="appointment_time" name="appointment_time" required>
          </div>
        </div>
        <div class="form-group">
          <label for="reason">Reason for visit</label>
          <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Briefly describe your symptoms or reason for the visit"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Request appointment</button>
      </form>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
