<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
$page_title = 'About';
include 'includes/header.php';
?>

<section class="hero" style="padding-bottom:0;">
  <div class="container">
    <span class="eyebrow">About MediCare</span>
    <h1 style="max-width:20ch;">Built to make healthcare booking feel human again.</h1>
    <p class="hero-lede">MediCare connects patients with the right doctors and keeps every appointment, prescription, and report organized in one dashboard — for the patient and the doctor alike.</p>
  </div>
</section>

<section class="section">
  <div class="container grid-3">
    <div class="card">
      <span class="fnum">Our mission</span>
      <h3>Reduce the friction of getting care</h3>
      <p>No more waiting on hold. Patients can see doctor availability, book instantly, and track the status of every visit.</p>
    </div>
    <div class="card">
      <span class="fnum">For doctors</span>
      <h3>Less admin, more care</h3>
      <p>Doctors manage their schedule, confirm or reschedule requests, and share reports directly — without a separate system.</p>
    </div>
    <div class="card">
      <span class="fnum">For patients</span>
      <h3>Your history, always at hand</h3>
      <p>Every report and appointment lives in one place, downloadable whenever it's needed — for a follow-up or a second opinion.</p>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container" style="text-align:center;">
    <h2>Ready to book your first appointment?</h2>
    <p class="hero-lede" style="margin:0 auto 24px;">Create a free patient account and find a specialist in minutes.</p>
    <a href="signup.php" class="btn btn-primary">Get started</a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
