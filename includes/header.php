<?php
// Expects $conn (db) and auth.php to already be included by the calling page.
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($page_title) ? h($page_title) . ' | MediCare' : 'MediCare — Doctor Appointment System'; ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
</head>
<body>

<header class="site-header">
  <div class="container header-inner">
    <a href="<?php echo base_url('index.php'); ?>" class="logo">
      <span class="logo-pulse" aria-hidden="true">
        <svg viewBox="0 0 60 24" width="40" height="16">
          <polyline points="0,12 14,12 19,3 25,21 31,8 36,16 41,12 60,12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </span>
      MediCare
    </a>

    <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>

    <nav class="main-nav" id="mainNav">
      <a href="<?php echo base_url('index.php'); ?>" class="<?php echo $current_page=='index.php'?'active':''; ?>">Home</a>
      <a href="<?php echo base_url('doctors.php'); ?>" class="<?php echo $current_page=='doctors.php'?'active':''; ?>">Doctors</a>
      <a href="<?php echo base_url('about.php'); ?>" class="<?php echo $current_page=='about.php'?'active':''; ?>">About</a>

      <?php if (is_logged_in()): ?>
        <a href="<?php echo current_role()=='doctor' ? base_url('doctor/dashboard.php') : base_url('patient/dashboard.php'); ?>" class="nav-cta">Dashboard</a>
        <a href="<?php echo base_url('logout.php'); ?>" class="nav-ghost">Log out</a>
      <?php else: ?>
        <a href="<?php echo base_url('signin.php'); ?>" class="nav-ghost">Sign in</a>
        <a href="<?php echo base_url('signup.php'); ?>" class="nav-cta">Get started</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
