function check(id, rules) {
  const form = document.getElementById(id);
  if (!form) return;
  form.addEventListener('submit', function (event) {
    const message = rules(form);
    if (message) {
      event.preventDefault();
      form.querySelector('.error').textContent = message;
    }
  });
}
const emailOk = v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);

check('registerForm', f => {
  if (f.elements['name'].value.trim().length < 3) return 'Name must be at least 3 characters.';
  if (!emailOk(f.elements['email'].value.trim())) return 'Invalid email.';
  if (!/^[0-9+ ]{8,20}$/.test(f.elements['phone'].value.trim())) return 'Invalid phone number.';
  if (f.elements['password'].value.length < 8) return 'Password must be at least 8 characters.';
  if (f.elements['password'].value !== f.elements['confirm'].value) return 'Passwords do not match.';
});

check('loginForm', f => {
  if (!emailOk(f.elements['email'].value.trim())) return 'Invalid email.';
  if (!f.elements['password'].value) return 'Enter your password.';
});

check('bookingForm', f => {
  const s = f.elements['start'].value, end = f.elements['end'].value;
  if (!s || !end) return 'Choose both dates.';
  if (end <= s) return 'End date must be after start date.';
});

check('carForm', f => {
  if (!f.elements['brand'].value.trim() || !f.elements['model'].value.trim()) return 'Enter brand and model.';
  if (Number(f.elements['price'].value) <= 0) return 'Price must be positive.';
});

const booking = document.getElementById('bookingForm');
if (booking) booking.addEventListener('change', () => {
  const days = (new Date(booking.elements['end'].value) - new Date(booking.elements['start'].value)) / 86400000;
  document.getElementById('total').textContent = days > 0 ? `Total: $${days * booking.dataset.price}` : '';
});

document.querySelectorAll('form.delete').forEach(f => f.addEventListener('submit', ev => {
  if (!confirm('Delete this car and its bookings?')) ev.preventDefault();
}));
