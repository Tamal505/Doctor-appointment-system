<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
$page_title = 'Doctors';

$search = trim($_GET['q'] ?? '');
$sql = "SELECT d.*, u.name, u.status FROM doctors d JOIN users u ON u.id = d.user_id WHERE u.status='active'";
if ($search !== '') {
    $stmt = $conn->prepare("SELECT d.*, u.name, u.status FROM doctors d JOIN users u ON u.id = d.user_id WHERE u.status='active' AND (u.name LIKE ? OR d.specialization LIKE ?)");
    $like = "%$search%";
    $stmt->bind_param('ss', $like, $like);
    $stmt->execute();
    $doctors = $stmt->get_result();
} else {
    $doctors = $conn->query($sql);
}

include 'includes/header.php';
?>

<section class="section" style="padding-top:48px;">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Our specialists</span>
      <h2>Find a doctor by name or specialization</h2>
    </div>

    <form method="get" style="max-width:480px;margin:0 auto 40px;display:flex;gap:10px;">
      <input type="text" name="q" class="form-control" placeholder="e.g. Cardiologist, Dr. Farhana" value="<?php echo h($search); ?>">
      <button class="btn btn-primary" type="submit">Search</button>
    </form>

    <div class="grid-3">
      <?php if ($doctors && $doctors->num_rows > 0): ?>
        <?php while ($doc = $doctors->fetch_assoc()): ?>
          <div class="doctor-card">
            <div class="doctor-photo"><?php echo strtoupper(substr($doc['name'],0,1)); ?></div>
            <div class="doctor-body">
              <h3><?php echo h($doc['name']); ?></h3>
              <div class="doctor-spec"><?php echo h($doc['specialization']); ?></div>
              <p><?php echo h(substr($doc['qualification'] ?? '', 0, 60)); ?></p>
              <div class="doctor-meta">
                <span><?php echo (int)$doc['experience_years']; ?> yrs exp</span>
                <span>Tk <?php echo number_format($doc['consultation_fee']); ?></span>
              </div>
              <a href="doctor_profile.php?id=<?php echo $doc['id']; ?>" class="btn btn-outline btn-block btn-sm">View profile</a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="empty-state">
          <h3>No doctors found</h3>
          <p>Try a different search term.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
