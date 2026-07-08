<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_role('doctor');
$page_title = 'Upload Report';

$stmt = $conn->prepare("SELECT id FROM doctors WHERE user_id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$doctorId = $stmt->get_result()->fetch_assoc()['id'];

// Only show completed appointments for this doctor (reports make sense after a visit)
$appts = $conn->prepare("SELECT a.*, u.name as patient_name FROM appointments a
  JOIN patients p ON p.id=a.patient_id JOIN users u ON u.id=p.user_id
  WHERE a.doctor_id = ? AND a.status = 'completed' ORDER BY a.appointment_date DESC");
$appts->bind_param('i', $doctorId);
$appts->execute();
$appointments = $appts->get_result();

$selectedAppt = (int)($_GET['appointment_id'] ?? 0);
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentId = (int)$_POST['appointment_id'];
    $title = trim($_POST['title'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    // Verify this appointment belongs to this doctor and get the patient id
    $chk = $conn->prepare("SELECT patient_id FROM appointments WHERE id = ? AND doctor_id = ?");
    $chk->bind_param('ii', $appointmentId, $doctorId);
    $chk->execute();
    $apptRow = $chk->get_result()->fetch_assoc();

    if (!$apptRow) {
        $errors[] = 'Invalid appointment selected.';
    } elseif ($title === '') {
        $errors[] = 'Please give the report a title.';
    }

    $filePath = null;
    if (empty($errors) && !empty($_FILES['report_file']['name'])) {
        $allowed = ['pdf','jpg','jpeg','png','doc','docx'];
        $ext = strtolower(pathinfo($_FILES['report_file']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = 'Allowed file types: ' . implode(', ', $allowed);
        } elseif ($_FILES['report_file']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'File must be smaller than 5MB.';
        } else {
            $filePath = 'report_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            move_uploaded_file($_FILES['report_file']['tmp_name'], '../uploads/reports/' . $filePath);
        }
    }

    if (empty($errors)) {
        $ins = $conn->prepare("INSERT INTO reports (appointment_id, patient_id, doctor_id, title, notes, file_path) VALUES (?, ?, ?, ?, ?, ?)");
        $ins->bind_param('iiisss', $appointmentId, $apptRow['patient_id'], $doctorId, $title, $notes, $filePath);
        $ins->execute();
        $success = 'Report uploaded and shared with the patient.';
    }
}

include '../includes/header.php';
?>

<div class="dash-shell">
  <?php include '../includes/doctor_sidebar.php'; ?>
  <main class="dash-main">
    <div class="dash-header">
      <div><h1>Upload Report</h1><p>Share notes or a file with a patient after a completed visit.</p></div>
    </div>

    <?php if ($success): ?><div class="alert alert-success"><?php echo h($success); ?></div><?php endif; ?>
    <?php foreach ($errors as $e): ?><div class="alert alert-error"><?php echo h($e); ?></div><?php endforeach; ?>

    <div class="card" style="max-width:640px;">
      <?php if ($appointments->num_rows === 0): ?>
        <div class="empty-state">
          <h3>No completed appointments yet</h3>
          <p>Mark an appointment as completed first, then come back to attach a report.</p>
        </div>
      <?php else: ?>
        <form method="post" enctype="multipart/form-data">
          <div class="form-group">
            <label for="appointment_id">Appointment</label>
            <select class="form-control" id="appointment_id" name="appointment_id" required>
              <option value="">-- Select a completed appointment --</option>
              <?php while ($a = $appointments->fetch_assoc()): ?>
                <option value="<?php echo $a['id']; ?>" <?php echo $selectedAppt==$a['id']?'selected':''; ?>>
                  <?php echo h($a['patient_name']) . ' — ' . date('d M Y', strtotime($a['appointment_date'])); ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="form-group">
            <label for="title">Report title</label>
            <input class="form-control" type="text" id="title" name="title" placeholder="e.g. Blood Test Summary" required>
          </div>
          <div class="form-group">
            <label for="notes">Notes for the patient</label>
            <textarea class="form-control" id="notes" name="notes" rows="4" placeholder="Diagnosis, prescription, follow-up advice..."></textarea>
          </div>
          <div class="form-group">
            <label for="report_file">Attach file (optional, PDF/image/doc, max 5MB)</label>
            <input class="form-control" type="file" id="report_file" name="report_file">
          </div>
          <button type="submit" class="btn btn-primary">Share report</button>
        </form>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
