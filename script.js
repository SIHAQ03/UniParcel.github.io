// assets/js/script.js
document.getElementById('registerForm')?.addEventListener('submit', function(e) {
    const username = document.getElementById('username').value.trim();
    const email    = document.getElementById('email').value.trim();
    const phone    = document.getElementById('phone').value.trim();
    const password = document.getElementById('password').value;
    const confirm  = document.getElementById('confirm_password').value;

    // 1. Required fields (username, email, password)
    if (!username || !email || !password) {
        alert('Username, email, and password are required!');
        e.preventDefault();
        return;
    }

    // 2. Valid email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address!');
        e.preventDefault();
        return;
    }

    // 3. Password match
    if (password !== confirm) {
        alert('Passwords do not match!');
        e.preventDefault();
        return;
    }

    // 4. Phone format (optional but counts as validation) - Malaysian format example
    if (phone && !/^\+?6?01[0-9]{8,9}$/.test(phone)) {
        alert('Invalid phone number format! (e.g., 60123456789)');
        e.preventDefault();
        return;
    }

    // If all pass → form submits
});