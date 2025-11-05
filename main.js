// Simple client-side validation (Login/Register)
function validateForm(id) {
  const form = document.getElementById(id);
  form.addEventListener('submit', function(e) {
    let valid = true;
    form.querySelectorAll('input[required]').forEach(input => {
      if (!input.value) valid = false;
    });
    if (!valid) {
      alert('Please fill all required fields.');
      e.preventDefault();
    }
  });
}
window.onload = function() {
  if (document.getElementById('loginForm')) {
    validateForm('loginForm');
  }
  if (document.getElementById('registerForm')) {
    validateForm('registerForm');
  }
};
