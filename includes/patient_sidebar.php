<?php $cur = basename($_SERVER['PHP_SELF']); ?>
<aside class="dash-side">
  <div class="side-user">
    <div class="side-avatar"><?php echo strtoupper(substr($_SESSION['name'],0,1)); ?></div>
    <div>
      <div><?php echo h($_SESSION['name']); ?></div>
      <small>Patient</small>
    </div>
  </div>
  <nav>
    <a href="dashboard.php" class="<?php echo $cur=='dashboard.php'?'active':''; ?>">Overview</a>
    <a href="../doctors.php">Find a doctor</a>
    <a href="appointments.php" class="<?php echo $cur=='appointments.php'?'active':''; ?>">My appointments</a>
    <a href="reports.php" class="<?php echo $cur=='reports.php'?'active':''; ?>">My reports</a>
    <a href="profile.php" class="<?php echo $cur=='profile.php'?'active':''; ?>">Profile</a>
    <a href="../logout.php">Log out</a>
  </nav>
</aside>
