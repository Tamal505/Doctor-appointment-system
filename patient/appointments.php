<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');
$page_title = 'My Appointments';

$stmt = $conn->prepare("SELECT id FROM patients WHERE user_id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$patientId = $stmt->get_result()->fetch_assoc()['id'];

// Handle cancellation
if (isset($_GET['cancel'])) {
    $apptId = (int)$_GET['cancel'];
    $c = $conn->prepare("UPDATE appointments SET status='cancelled' WHERE id=? AND patient_id=? AND status IN ('pending','confirmed')");
    $c->bind_param('ii', $apptId, $patientId);
    $c->execute();
    header('Location: appointments.php');
    exit;
}

$list = $conn->prepare("SELECT a.*, u.name as doctor_name, d.specialization FROM appointments a
  JOIN doctors d ON d.id=a.doctor_id JOIN users u ON u.id=d.user_id
  WHERE a.patient_id=? ORDER BY a.appointment_date DESC");
$list->bind_param('i', $patientId);
$list->execute();
$appointments = $list->get_result();

include '../includes/header.php';
?>

<div class="dash-shell">
  <?php include '../includes/patient_sidebar.php'; ?>
  <main class="dash-main">
    <div class="dash-header">
      <div><h1>My Appointments</h1><p>Track the status of every visit you've booked.</p></div>
      <a href="../doctors.php" class="btn btn-primary">Book new appointment</a>
    </div>

    <div class="table-wrap">
      <table>
        <thead><tr><th>Doctor</th><th>Department</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php if ($appointments->num_rows > 0): ?>
          <?php while ($a = $appointments->fetch_assoc()): ?>
            <tr>
              <td><?php echo h($a['doctor_name']); ?></td>
              <td><?php echo h($a['specialization']); ?></td>
              <td><?php echo date('d M Y', strtotime($a['appointment_date'])); ?></td>
              <td><?php echo h($a['appointment_time']); ?></td>
              <td><?php echo h(substr($a['reason'] ?: '—', 0, 30)); ?></td>
              <td><span class="status-pill status-<?php echo $a['status']; ?>"><?php echo ucfirst($a['status']); ?></span></td>
              <td>
                <?php if (in_array($a['status'], ['pending','confirmed'])): ?>
                  <a class="btn btn-danger btn-sm js-confirm" data-confirm="Cancel this appointment?" href="appointments.php?cancel=<?php echo $a['id']; ?>">Cancel</a>
                <?php else: ?>
                  —
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7" style="text-align:center;color:var(--ink-soft);">No appointments yet.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
