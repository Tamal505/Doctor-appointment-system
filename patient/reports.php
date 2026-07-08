<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');
$page_title = 'My Reports';

$stmt = $conn->prepare("SELECT id FROM patients WHERE user_id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$patientId = $stmt->get_result()->fetch_assoc()['id'];

$list = $conn->prepare("SELECT r.*, u.name as doctor_name, d.specialization FROM reports r
  JOIN doctors d ON d.id=r.doctor_id JOIN users u ON u.id=d.user_id
  WHERE r.patient_id=? ORDER BY r.created_at DESC");
$list->bind_param('i', $patientId);
$list->execute();
$reports = $list->get_result();

include '../includes/header.php';
?>

<div class="dash-shell">
  <?php include '../includes/patient_sidebar.php'; ?>
  <main class="dash-main">
    <div class="dash-header">
      <div><h1>My Reports</h1><p>Medical reports and notes shared by your doctors.</p></div>
    </div>

    <?php if ($reports->num_rows > 0): ?>
      <div class="grid-2">
        <?php while ($r = $reports->fetch_assoc()): ?>
          <div class="card">
            <span class="badge badge-teal"><?php echo h($r['specialization']); ?></span>
            <h3 style="margin-top:10px;"><?php echo h($r['title']); ?></h3>
            <p style="color:var(--ink-soft);font-size:.88rem;">By Dr. <?php echo h($r['doctor_name']); ?> &middot; <?php echo date('d M Y', strtotime($r['created_at'])); ?></p>
            <p><?php echo nl2br(h($r['notes'])); ?></p>
            <?php if ($r['file_path']): ?>
              <a href="download_report.php?id=<?php echo $r['id']; ?>" class="btn btn-outline btn-sm">Download attachment</a>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3>No reports yet</h3>
        <p>Reports will appear here after a doctor uploads them following your appointment.</p>
      </div>
    <?php endif; ?>
  </main>
</div>

<?php include '../includes/footer.php'; ?>
