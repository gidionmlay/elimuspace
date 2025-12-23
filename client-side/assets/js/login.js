document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const submitBtn = loginForm.querySelector('button[type="submit"]');

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Logging In...';

        try {
            const formData = new FormData();
            formData.append('email', email);
            formData.append('password', password);
            // Append CSRF token to body as well if needed, but header is standard
            // formData.append('csrf_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            const response = await fetch('/elimuspace/server-side/api/login.php', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                alert('Login successful! Redirecting...');
                window.location.href = '../index.php'; // Redirect to home
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            console.error('Error during login:', error);
            alert('An unexpected error occurred. Please try again later.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerText = 'Login';
        }
    });
});
