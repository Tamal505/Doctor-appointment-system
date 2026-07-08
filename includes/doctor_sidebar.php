<?php $cur = basename($_SERVER['PHP_SELF']); ?>
<aside class="dash-side">
  <div class="side-user">
    <div class="side-avatar"><?php echo strtoupper(substr($_SESSION['name'],0,1)); ?></div>
    <div>
      <div>Dr. <?php echo h($_SESSION['name']); ?></div>
      <small>Doctor</small>
    </div>
  </div>
  <nav>
    <a href="dashboard.php" class="<?php echo $cur=='dashboard.php'?'active':''; ?>">Overview</a>
    <a href="appointments.php" class="<?php echo $cur=='appointments.php'?'active':''; ?>">Appointments</a>
    <a href="upload_report.php" class="<?php echo $cur=='upload_report.php'?'active':''; ?>">Upload report</a>
    <a href="profile.php" class="<?php echo $cur=='profile.php'?'active':''; ?>">Profile</a>
    <a href="../logout.php">Log out</a>
  </nav>
</aside>
