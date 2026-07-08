<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_role('doctor');
$page_title = 'Appointments';

$stmt = $conn->prepare("SELECT id FROM doctors WHERE user_id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$doctorId = $stmt->get_result()->fetch_assoc()['id'];

// Handle status updates
if (isset($_GET['action'], $_GET['id'])) {
    $apptId = (int)$_GET['id'];
    $action = $_GET['action'];
    $map = ['confirm' => 'confirmed', 'complete' => 'completed', 'cancel' => 'cancelled'];
    if (isset($map[$action])) {
        $u = $conn->prepare("UPDATE appointments SET status=? WHERE id=? AND doctor_id=?");
        $newStatus = $map[$action];
        $u->bind_param('sii', $newStatus, $apptId, $doctorId);
        $u->execute();
    }
    header('Location: appointments.php');
    exit;
}

$filter = $_GET['status'] ?? 'all';
$sql = "SELECT a.*, u.name as patient_name FROM appointments a
        JOIN patients p ON p.id=a.patient_id JOIN users u ON u.id=p.user_id
        WHERE a.doctor_id = ?";
if (in_array($filter, ['pending','confirmed','completed','cancelled'])) {
    $sql .= " AND a.status = '" . $filter . "'";
}
$sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$list = $conn->prepare($sql);
$list->bind_param('i', $doctorId);
$list->execute();
$appointments = $list->get_result();

include '../includes/header.php';
?>

<div class="dash-shell">
  <?php include '../includes/doctor_sidebar.php'; ?>
  <main class="dash-main">
    <div class="dash-header">
      <div><h1>Appointments</h1><p>Confirm, complete, or cancel patient requests.</p></div>
    </div>

    <div style="display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
      <?php foreach (['all'=>'All','pending'=>'Pending','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled'] as $key => $label): ?>
        <a href="?status=<?php echo $key; ?>" class="btn btn-sm <?php echo $filter==$key?'btn-primary':'btn-outline'; ?>"><?php echo $label; ?></a>
      <?php endforeach; ?>
    </div>

    <div class="table-wrap">
      <table>
        <thead><tr><th>Patient</th><th>Date</th><th>Time</th><th>Reason</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if ($appointments->num_rows > 0): ?>
          <?php while ($a = $appointments->fetch_assoc()): ?>
            <tr>
              <td><?php echo h($a['patient_name']); ?></td>
              <td><?php echo date('d M Y', strtotime($a['appointment_date'])); ?></td>
              <td><?php echo h($a['appointment_time']); ?></td>
              <td><?php echo h(substr($a['reason'] ?: '—', 0, 30)); ?></td>
              <td><span class="status-pill status-<?php echo $a['status']; ?>"><?php echo ucfirst($a['status']); ?></span></td>
              <td style="display:flex;gap:6px;flex-wrap:wrap;">
                <?php if ($a['status'] === 'pending'): ?>
                  <a href="?action=confirm&id=<?php echo $a['id']; ?>" class="btn btn-outline btn-sm">Confirm</a>
                  <a href="?action=cancel&id=<?php echo $a['id']; ?>" class="btn btn-danger btn-sm js-confirm" data-confirm="Cancel this appointment?">Cancel</a>
                <?php elseif ($a['status'] === 'confirmed'): ?>
                  <a href="?action=complete&id=<?php echo $a['id']; ?>" class="btn btn-outline btn-sm">Mark completed</a>
                  <a href="?action=cancel&id=<?php echo $a['id']; ?>" class="btn btn-danger btn-sm js-confirm" data-confirm="Cancel this appointment?">Cancel</a>
                <?php elseif ($a['status'] === 'completed'): ?>
                  <a href="upload_report.php?appointment_id=<?php echo $a['id']; ?>" class="btn btn-outline btn-sm">Add report</a>
                <?php else: ?>
                  —
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" style="text-align:center;color:var(--ink-soft);">No appointments found.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
