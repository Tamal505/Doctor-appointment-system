document.addEventListener('DOMContentLoaded', function () {
  // Mobile nav toggle
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open);
    });
  }

  // Role toggle visual state on signup page
  document.querySelectorAll('.role-toggle input').forEach(function (input) {
    input.addEventListener('change', function () {
      var doctorFields = document.getElementById('doctorFields');
      var patientFields = document.getElementById('patientFields');
      if (!doctorFields || !patientFields) return;
      if (input.value === 'doctor') {
        doctorFields.style.display = 'block';
        patientFields.style.display = 'none';
      } else {
        doctorFields.style.display = 'none';
        patientFields.style.display = 'block';
      }
    });
  });

  // Confirm before cancelling an appointment
  document.querySelectorAll('.js-confirm').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm(el.dataset.confirm || 'Are you sure?')) {
        e.preventDefault();
      }
    });
  });
});
