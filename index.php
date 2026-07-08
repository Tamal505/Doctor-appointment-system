<?php
require_once 'config/db.php';
require_once 'includes/auth.php';
$page_title = 'Home';

// Fetch a few doctors for the homepage preview
$doctors = $conn->query("SELECT d.*, u.name, u.photo FROM doctors d JOIN users u ON u.id = d.user_id WHERE u.status='active' ORDER BY d.experience_years DESC LIMIT 3");

// Small live stats for the hero card
$totalDoctors = $conn->query("SELECT COUNT(*) c FROM doctors")->fetch_assoc()['c'];
$totalAppointments = $conn->query("SELECT COUNT(*) c FROM appointments")->fetch_assoc()['c'];
$totalPatients = $conn->query("SELECT COUNT(*) c FROM patients")->fetch_assoc()['c'];

include 'includes/header.php';
?>

<section class="hero">
  <div class="container hero-inner">
    <div class="hero-copy">
      <span class="eyebrow">Book a doctor in minutes</span>
      <h1>Healthcare that keeps time with you.</h1>
      <p class="hero-lede">Find the right specialist, book an appointment that fits your schedule, and keep every prescription and report in one place — no phone queues, no paperwork.</p>
      <div class="hero-actions">
        <a href="signup.php" class="btn btn-primary">Create free account</a>
        <a href="doctors.php" class="btn btn-outline">Browse doctors</a>
      </div>
      <div class="hero-stats">
        <div><strong><?php echo (int)$totalDoctors; ?>+</strong><span>Verified doctors</span></div>
        <div><strong><?php echo (int)$totalPatients; ?>+</strong><span>Patients served</span></div>
        <div><strong><?php echo (int)$totalAppointments; ?>+</strong><span>Appointments booked</span></div>
      </div>
    </div>

    <div class="vitals-card">
      <div class="vc-head">
        <strong>Live Appointment</strong>
        <span>TODAY, 04:30 PM</span>
      </div>
      <svg class="ekg-line" viewBox="0 0 400 70" preserveAspectRatio="none">
        <path class="ekg-anim" d="M0,35 L60,35 L75,10 L90,60 L105,35 L140,35 L155,20 L170,50 L185,35 L400,35"/>
      </svg>
      <div class="vc-row"><span>Patient</span><span>Ayesha R.</span></div>
      <div class="vc-row"><span>Doctor</span><span>Dr. Farhana Islam</span></div>
      <div class="vc-row"><span>Department</span><span>Cardiology</span></div>
      <div class="vc-row"><span>Status</span><span>Confirmed</span></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">How it works</span>
      <h2>Three steps from symptom to solution</h2>
    </div>
    <div class="grid-3">
      <div class="card feature-card">
        <span class="fnum">01</span>
        <h3>Find your specialist</h3>
        <p>Filter doctors by department, experience, and fee to find the right match for your condition.</p>
      </div>
      <div class="card feature-card">
        <span class="fnum">02</span>
        <h3>Pick a time slot</h3>
        <p>Choose a date and time that works for you and send your appointment request instantly.</p>
      </div>
      <div class="card feature-card">
        <span class="fnum">03</span>
        <h3>Get seen, get your report</h3>
        <p>After your visit, your doctor uploads notes and reports directly to your patient dashboard.</p>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Meet the team</span>
      <h2>Doctors trusted by hundreds of patients</h2>
    </div>
    <div class="grid-3">
      <?php if ($doctors && $doctors->num_rows > 0): ?>
        <?php while ($doc = $doctors->fetch_assoc()): ?>
          <div class="doctor-card">
            <div class="doctor-photo"><?php echo strtoupper(substr($doc['name'],0,1)); ?></div>
            <div class="doctor-body">
              <h3><?php echo h($doc['name']); ?></h3>
              <div class="doctor-spec"><?php echo h($doc['specialization']); ?></div>
              <p><?php echo h(substr($doc['bio'],0,80)); ?>...</p>
              <div class="doctor-meta">
                <span><?php echo (int)$doc['experience_years']; ?> yrs exp</span>
                <span>Tk <?php echo number_format($doc['consultation_fee']); ?></span>
              </div>
              <a href="doctor_profile.php?id=<?php echo $doc['id']; ?>" class="btn btn-outline btn-block btn-sm">View profile</a>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No doctors added yet. Run <code>database/schema.sql</code> to load sample data.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
