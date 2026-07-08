<?php
require_once 'config/db.php';
require_once 'includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT d.*, u.name, u.email, u.phone FROM doctors d JOIN users u ON u.id = d.user_id WHERE d.id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$doc = $stmt->get_result()->fetch_assoc();

if (!$doc) {
    header('Location: doctors.php');
    exit;
}
$page_title = $doc['name'];
include 'includes/header.php';
?>

<section class="section" style="padding-top:48px;">
  <div class="container">
    <div class="profile-hero">
      <div class="profile-avatar"><?php echo strtoupper(substr($doc['name'],0,1)); ?></div>
      <div style="flex:1;">
        <h2 style="margin-bottom:2px;"><?php echo h($doc['name']); ?></h2>
        <div class="doctor-spec"><?php echo h($doc['specialization']); ?></div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:10px;">
          <span class="badge badge-teal"><?php echo (int)$doc['experience_years']; ?> years experience</span>
          <span class="badge badge-gold">Tk <?php echo number_format($doc['consultation_fee']); ?> / visit</span>
          <span class="badge badge-pulse"><?php echo h($doc['available_days']); ?></span>
        </div>
      </div>
      <?php if (is_logged_in() && current_role() === 'patient'): ?>
        <a href="patient/book_appointment.php?doctor_id=<?php echo $doc['id']; ?>" class="btn btn-primary">Book appointment</a>
      <?php elseif (!is_logged_in()): ?>
        <a href="signin.php" class="btn btn-primary">Sign in to book</a>
      <?php endif; ?>
    </div>

    <div class="grid-2">
      <div class="card">
        <h3>About the doctor</h3>
        <p><?php echo nl2br(h($doc['bio'])); ?></p>
        <p><strong>Qualification:</strong> <?php echo h($doc['qualification']); ?></p>
      </div>
      <div class="card">
        <h3>Availability</h3>
        <div class="vc-row"><span>Available days</span><span><?php echo h($doc['available_days']); ?></span></div>
        <div class="vc-row"><span>Available time</span><span><?php echo h($doc['available_time']); ?></span></div>
        <div class="vc-row"><span>Consultation fee</span><span>Tk <?php echo number_format($doc['consultation_fee']); ?></span></div>
        <div class="vc-row"><span>Contact</span><span><?php echo h($doc['phone'] ?? '—'); ?></span></div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
