// ── Nav shadow on scroll ────────────────────────────────────────────────────
const nav = document.getElementById('main-nav');

if (nav) {
    window.addEventListener('scroll', function () {
        if (window.scrollY > 10) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });
}

// ── Live table search ───────────────────────────────────────────────────────
const searchBar = document.getElementById('search-bar');
const table     = document.getElementById('student-table');

if (searchBar && table) {
    const rows = Array.from(table.querySelectorAll('tbody tr'));

    searchBar.addEventListener('keyup', function () {
        const term = this.value.toLowerCase();

        rows.forEach(function (row) {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(term) ? '' : 'none';
        });
    });
}

// ── Confirm before delete ───────────────────────────────────────────────────
document.addEventListener('click', function (e) {
    const btn = e.target.closest('button[data-confirm]');
    if (!btn) return;

    const message = btn.getAttribute('data-confirm') || 'Are you sure?';
    if (!confirm(message)) {
        e.preventDefault();
    }
});

// ── Client-side form validation (add/edit student forms) ────────────────────
const studentForm = document.getElementById('add-student-form');

if (studentForm) {
    studentForm.addEventListener('submit', function (e) {
        const idField   = document.getElementById('student_id');
        const nameField = document.getElementById('name');
        const emailField = document.getElementById('email');

        let valid = true;

        // Clear previous inline errors
        studentForm.querySelectorAll('.inline-error').forEach(el => el.remove());

        function showError(input, msg) {
            const err = document.createElement('span');
            err.className = 'inline-error';
            err.style.cssText = 'color:#9b2020; font-size:.8rem; display:block; margin-top:.2rem;';
            err.textContent = msg;
            input.after(err);
            valid = false;
        }

        if (idField && idField.value.trim() === '') {
            showError(idField, 'Student ID is required.');
        }
        if (nameField && nameField.value.trim() === '') {
            showError(nameField, 'Name is required.');
        }
        if (emailField) {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(emailField.value.trim())) {
                showError(emailField, 'Enter a valid email address.');
            }
        }

        if (!valid) {
            e.preventDefault();
        }
    });
}

// ── Enquiry form validation (index.html) ────────────────────────────────────
const enquiryForm = document.getElementById('enquiry-form');

if (enquiryForm) {
    enquiryForm.addEventListener('submit', function (e) {
        enquiryForm.querySelectorAll('.inline-error').forEach(el => el.remove());
        let valid = true;

        function showError(input, msg) {
            const err = document.createElement('span');
            err.className   = 'inline-error';
            err.style.cssText = 'color:#9b2020; font-size:.8rem; display:block; margin-top:.2rem;';
            err.textContent = msg;
            input.after(err);
            valid = false;
        }

        const name    = document.getElementById('full-name');
        const email   = document.getElementById('email');
        const message = document.getElementById('message');

        if (name && name.value.trim().length < 2)          showError(name, 'Please enter your full name.');
        if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) showError(email, 'Enter a valid email.');
        if (message && message.value.trim() === '')        showError(message, 'Message cannot be empty.');

        if (!valid) e.preventDefault();
    });
}
