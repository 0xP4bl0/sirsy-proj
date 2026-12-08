<div class="auth-shell">
    <div class="auth-layout">
        <section class="auth-brand-panel">
            <a class="auth-brand" href="<?= url('/') ?>">
                <span class="auth-logo-wrap">
                    <img src="<?= url('assets/images/cvsu_logo.png') ?>" alt="App Logo" class="auth-logo">
                </span>
                <span class="sr-only">CvSU Feedback</span>
            </a>

            <p class="auth-brand-name">CVSU - CEIT</p>
            <h2 class="auth-brand-title">Document Request and Approval Management System</h2>
            <p class="auth-tagline">Request. Track. Approve.</p>
        </section>

        <section class="auth-form-panel">
            <div class="auth-tabs">
                <a href="<?= url('/login') ?>">Login</a>
                <span class="active">Registration</span>
            </div>

            <h1 class="auth-title">Create account</h1>

            <?php $flash = take_flash(); if ($flash): ?>
                <div class="flash flash-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= url('/api/register') ?>" class="auth-form" id="register-form">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <div class="field">
                    <label for="name">Full name</label>
                    <input type="text" id="name" name="name" placeholder="Full name"
                           autocomplete="name" required>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Email"
                           autocomplete="email" required>
                </div>

                <div class="field">
                    <label for="account-type">Account Type</label>
                    <select id="account-type" name="role" required>
                        <option value="student">Student</option>
                        <option value="admin">CEIT Student Council</option>
                    </select>
                </div>

                <div class="field">
                    <label for="student-number">Student No.</label>
                    <input type="text" id="student-number" name="student_number" placeholder="Student No."
                           autocomplete="off" required>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Password"
                           autocomplete="new-password" required>
                </div>

                <div class="field">
                    <label for="password-confirmation">Confirm password</label>
                    <input type="password" id="password-confirmation" name="password_confirmation"
                           placeholder="Confirm password" autocomplete="new-password" required>
                </div>

                <div id="register-error" class="flash flash-error" style="display:none;"></div>

                <button type="submit" class="btn-submit" id="register-btn">Register</button>
            </form>

            <p class="auth-switch">
                Already have an account? <a href="<?= url('/login') ?>">Login here</a>
            </p>
        </section>
    </div>
</div>

<script>
document.getElementById('register-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    const btn = document.getElementById('register-btn');
    const errorBox = document.getElementById('register-error');
    errorBox.style.display = 'none';
    errorBox.textContent = '';

    const formData = new FormData(this);
    const data = {
        name: formData.get('name'),
        email: formData.get('email'),
        role: formData.get('role'),
        student_number: formData.get('student_number'),
        password: formData.get('password'),
        password_confirmation: formData.get('password_confirmation')
    };

    btn.disabled = true;
    btn.textContent = 'Registering...';

    try {
        const res = await fetch('<?= url('/api/register') ?>', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        const result = await res.json();

        if (res.ok && result.ok) {
            window.location.href = '<?= url('/login') ?>';
        } else {
            errorBox.textContent = result.error || 'Registration failed.';
            errorBox.style.display = 'block';
            btn.disabled = false;
            btn.textContent = 'Register';
        }
    } catch (err) {
        errorBox.textContent = 'Network error. Please try again.';
        errorBox.style.display = 'block';
        btn.disabled = false;
        btn.textContent = 'Register';
    }
});
</script>
