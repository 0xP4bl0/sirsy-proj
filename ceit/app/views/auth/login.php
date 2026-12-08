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
                <span class="active">Login</span>
                <a href="<?= url('/register') ?>">Registration</a>
            </div>

            <h1 class="auth-title">Login</h1>

            <?php $flash = take_flash(); if ($flash): ?>
                <div class="flash flash-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= url('/api/login') ?>" class="auth-form" id="login-form">
                <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                <div class="field">
                    <label for="email">Email / Student No.</label>
                    <input type="text" id="email" name="email" placeholder="Email / Student No."
                           autocomplete="username" autofocus required>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Password"
                           autocomplete="current-password" required>
                </div>

                <div id="login-error" class="flash flash-error" style="display:none;"></div>

                <button type="submit" class="btn-submit" id="login-btn">Login</button>
            </form>

            <p class="auth-switch">
                Don't have an account? <a href="<?= url('/register') ?>">Register here</a>
            </p>
        </section>
    </div>
</div>

<script>
document.getElementById('login-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    const btn = document.getElementById('login-btn');
    const errorBox = document.getElementById('login-error');
    errorBox.style.display = 'none';
    errorBox.textContent = '';

    const formData = new FormData(this);
    const data = {
        email: formData.get('email'),
        password: formData.get('password')
    };

    btn.disabled = true;
    btn.textContent = 'Logging in...';

    try {
        const res = await fetch('<?= url('/api/login') ?>', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        const result = await res.json();

        if (res.ok && result.ok) {
            window.location.href = '<?= url('/dashboard') ?>';
        } else {
            errorBox.textContent = result.error || 'Login failed.';
            errorBox.style.display = 'block';
            btn.disabled = false;
            btn.textContent = 'Login';
        }
    } catch (err) {
        errorBox.textContent = 'Network error. Please try again.';
        errorBox.style.display = 'block';
        btn.disabled = false;
        btn.textContent = 'Login';
    }
});
</script>
