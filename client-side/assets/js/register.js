
// Use an IIFE or similar to avoid global scope pollution if possible, 
// strictly though, we need global functions for the onclick handlers in the HTML (refactor later to event listeners if preferred).
// For now, I'll expose the necessary functions globally as per the HTML onclick="selectRole(...)".

let selectedRole = '';

function selectRole(role) {
    selectedRole = role;

    // Animate transition
    const roleView = document.getElementById('roleSelectionView');
    const formView = document.getElementById('formView');
    const container = document.getElementById('registerContainer');

    // 1. Hide Role View
    roleView.style.opacity = '0';
    setTimeout(() => {
        roleView.style.display = 'none';

        // 2. Adjust Container width
        container.classList.add('form-mode');

        // 3. Show Form View
        formView.style.display = 'block';

        // 4. Toggle specific form
        document.querySelectorAll('.form-section').forEach(el => {
            el.classList.remove('active');
            el.style.display = 'none';
        });

        const activeForm = document.getElementById(role + 'Form');
        activeForm.style.display = 'block';
        // Trigger reflow/animation
        setTimeout(() => activeForm.classList.add('active'), 50);

    }, 300);
}

function resetRoleSelection() {
    selectedRole = '';

    const roleView = document.getElementById('roleSelectionView');
    const formView = document.getElementById('formView');
    const container = document.getElementById('registerContainer');

    // Hide Form View
    formView.style.display = 'none';
    container.classList.remove('form-mode');

    // Show Role View
    roleView.style.display = 'block';
    setTimeout(() => {
        roleView.style.opacity = '1';
    }, 50);
}

// Global exposure for HTML onclick
window.selectRole = selectRole;
window.resetRoleSelection = resetRoleSelection;


document.addEventListener('DOMContentLoaded', () => {

    // === Password Toggle ===
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (input.type === 'password') {
                input.type = 'text';
                this.classList.remove('bi-eye-slash');
                this.classList.add('bi-eye');
            } else {
                input.type = 'password';
                this.classList.remove('bi-eye');
                this.classList.add('bi-eye-slash');
            }
        });
    });

    // === Form Submission Handler ===
    async function handleRegister(e) {
        e.preventDefault();
        const form = e.target;
        const btn = form.querySelector('button[type="submit"]');

        // Basic Validation
        const password = form.querySelector('input[name="password"]').value;
        // In the new HTML, confirm fields are named just id="...confirm" without name attribute to avoid sending,
        // or we check by ID. Let's look at the HTML I wrote.
        // I didn't give 'name' to confirm input, but it has IDs like student_confirm / instructor_confirm
        // Let's find requirements dynamically
        const confirmInput = form.querySelector('input[id$="_confirm"]');
        const errorDiv = form.querySelector('.validation-error');

        if (password !== confirmInput.value) {
            errorDiv.style.display = 'block';
            return;
        } else {
            errorDiv.style.display = 'none';
        }

        // Prepare Data
        const formData = new FormData(form);

        // Combine Names for Backend (username)
        const firstname = formData.get('firstname');
        const lastname = formData.get('lastname');
        formData.append('username', `${firstname} ${lastname}`.trim());

        // Loading State
        const originalBtnText = btn.innerText;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const response = await fetch('/elimuspace/server-side/api/register.php', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                // Success - Redirect
                // Optionally show success message
                alert('Registration successful! Redirecting...');
                window.location.href = 'login.php';
            } else {
                alert('Error: ' + (result.message || 'Registration failed'));
            }

        } catch (error) {
            console.error('Error:', error);
            alert('An unexpected error occurred. Please try again.');
        } finally {
            btn.disabled = false;
            btn.innerText = originalBtnText;
        }
    }

    // Attach listener to both forms
    document.getElementById('studentForm').addEventListener('submit', handleRegister);
    document.getElementById('instructorForm').addEventListener('submit', handleRegister);

});
