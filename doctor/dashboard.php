<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_role('doctor');
$page_title = 'Doctor Dashboard';

$stmt = $conn->prepare("SELECT * FROM doctors WHERE user_id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();
$doctorId = $doctor['id'] ?? 0;

$counts = $conn->prepare("SELECT
  SUM(status='pending') as pending,
  SUM(status='confirmed') as confirmed,
  SUM(status='completed') as completed,
  COUNT(*) as total
  FROM appointments WHERE doctor_id = ?");
$counts->bind_param('i', $doctorId);
$counts->execute();
$stats = $counts->get_result()->fetch_assoc();

$today = $conn->prepare("SELECT a.*, u.name as patient_name FROM appointments a
  JOIN patients p ON p.id = a.patient_id JOIN users u ON u.id = p.user_id
  WHERE a.doctor_id = ? AND a.appointment_date = CURDATE() ORDER BY a.appointment_time ASC");
$today->bind_param('i', $doctorId);
$today->execute();
$todayList = $today->get_result();

include '../includes/header.php';
?>

<div class="dash-shell">
  <?php include '../includes/doctor_sidebar.php'; ?>
  <main class="dash-main">
    <div class="dash-header">
      <div>
        <h1>Welcome, Dr. <?php echo h(explode(' ', $_SESSION['name'])[0]); ?></h1>
        <p><?php echo h($doctor['specialization'] ?? ''); ?></p>
      </div>
      <a href="appointments.php" class="btn btn-primary">Manage appointments</a>
    </div>

    <div class="stat-row">
      <div class="stat-card"><div class="s-label">Total</div><div class="s-value"><?php echo (int)$stats['total']; ?></div></div>
      <div class="stat-card"><div class="s-label">Pending</div><div class="s-value"><?php echo (int)$stats['pending']; ?></div></div>
      <div class="stat-card"><div class="s-label">Confirmed</div><div class="s-value"><?php echo (int)$stats['confirmed']; ?></div></div>
      <div class="stat-card"><div class="s-label">Completed</div><div class="s-value"><?php echo (int)$stats['completed']; ?></div></div>
    </div>

    <h3>Today's schedule</h3>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Patient</th><th>Time</th><th>Reason</th><th>Status</th></tr></thead>
        <tbody>
        <?php if ($todayList->num_rows > 0): ?>
          <?php while ($a = $todayList->fetch_assoc()): ?>
            <tr>
              <td><?php echo h($a['patient_name']); ?></td>
              <td><?php echo h($a['appointment_time']); ?></td>
              <td><?php echo h(substr($a['reason'] ?: '—', 0, 40)); ?></td>
              <td><span class="status-pill status-<?php echo $a['status']; ?>"><?php echo ucfirst($a['status']); ?></span></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="4" style="text-align:center;color:var(--ink-soft);">No appointments scheduled for today.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
