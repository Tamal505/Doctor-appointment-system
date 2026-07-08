<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');
$page_title = 'Patient Dashboard';

$stmt = $conn->prepare("SELECT * FROM patients WHERE user_id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$patientId = $patient['id'] ?? 0;

$counts = $conn->prepare("SELECT
  SUM(status='pending') as pending,
  SUM(status='confirmed') as confirmed,
  SUM(status='completed') as completed,
  COUNT(*) as total
  FROM appointments WHERE patient_id = ?");
$counts->bind_param('i', $patientId);
$counts->execute();
$stats = $counts->get_result()->fetch_assoc();

$upcoming = $conn->prepare("SELECT a.*, u.name as doctor_name, d.specialization FROM appointments a
  JOIN doctors d ON d.id = a.doctor_id JOIN users u ON u.id = d.user_id
  WHERE a.patient_id = ? AND a.status IN ('pending','confirmed')
  ORDER BY a.appointment_date ASC LIMIT 5");
$upcoming->bind_param('i', $patientId);
$upcoming->execute();
$upcomingList = $upcoming->get_result();

include '../includes/header.php';
?>

<div class="dash-shell">
  <?php include '../includes/patient_sidebar.php'; ?>
  <main class="dash-main">
    <div class="dash-header">
      <div>
        <h1>Welcome back, <?php echo h(explode(' ', $_SESSION['name'])[0]); ?></h1>
        <p>Here's what's happening with your care.</p>
      </div>
      <a href="../doctors.php" class="btn btn-primary">Book new appointment</a>
    </div>

    <div class="stat-row">
      <div class="stat-card"><div class="s-label">Total</div><div class="s-value"><?php echo (int)$stats['total']; ?></div></div>
      <div class="stat-card"><div class="s-label">Pending</div><div class="s-value"><?php echo (int)$stats['pending']; ?></div></div>
      <div class="stat-card"><div class="s-label">Confirmed</div><div class="s-value"><?php echo (int)$stats['confirmed']; ?></div></div>
      <div class="stat-card"><div class="s-label">Completed</div><div class="s-value"><?php echo (int)$stats['completed']; ?></div></div>
    </div>

    <h3>Upcoming appointments</h3>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Doctor</th><th>Department</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
        <tbody>
        <?php if ($upcomingList->num_rows > 0): ?>
          <?php while ($a = $upcomingList->fetch_assoc()): ?>
            <tr>
              <td><?php echo h($a['doctor_name']); ?></td>
              <td><?php echo h($a['specialization']); ?></td>
              <td><?php echo date('d M Y', strtotime($a['appointment_date'])); ?></td>
              <td><?php echo h($a['appointment_time']); ?></td>
              <td><span class="status-pill status-<?php echo $a['status']; ?>"><?php echo ucfirst($a['status']); ?></span></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5" style="text-align:center;color:var(--ink-soft);">No upcoming appointments yet.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
