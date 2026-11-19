<?php 
require_once(__DIR__.'/includes/header.php'); 
require_once(__DIR__.'/../../src/Core/CSRF.php');
?>

<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }
    .login-card {
        width: 100%;
        max-width: 420px;
        background: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        padding: 2.5rem 2rem;
    }
    .brand-icon {
        width: 48px;
        height: 48px;
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
    .form-control {
        padding: 0.7rem 0.95rem;
        border-radius: 10px;
        border: 1px solid #dee2e6;
        transition: all 0.2s ease;
    }
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.12);
    }
    .btn-primary-modern {
        padding: 0.75rem;
        border-radius: 10px;
        font-weight: 600;
        letter-spacing: 0.2px;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn-primary-modern:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25);
    }
    .status-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #495057;
        text-decoration: none;
        font-size: 0.9rem;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        transition: background-color 0.2s ease, color 0.2s ease;
    }
    .status-link:hover {
        background-color: #f1f3f5;
        color: #198754;
    }
    .status-dot {
        width: 8px;
        height: 8px;
        background-color: #198754;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.2);
    }
    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6c757d;
        cursor: pointer;
        padding: 0;
        font-size: 0.85rem;
    }
    .password-toggle:hover {
        color: #212529;
    }
</style>

<div class="login-wrapper">
    <div class="login-card">
        
        <!-- Header / Branding -->
        <div class="text-center mb-4">
            <div class="brand-icon">
                <!-- Clean SVG Activity/Pulse Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                </svg>
            </div>
            <h4 class="fw-bold mb-1 text-dark">Welcome Back</h4>
            <p class="text-muted small mb-0">API Monitoring System</p>
        </div>

        <!-- General Error Alert -->
        <?php if (isset($_SESSION['errors']['general'])): ?>
            <div class="alert alert-danger d-flex align-items-center py-2 px-3 small rounded-3" role="alert">
                <span><?= htmlspecialchars($_SESSION['errors']['general']) ?></span>
            </div>
            <?php unset($_SESSION['errors']['general']); ?>
        <?php endif; ?>

        <!-- Login Form -->
        <form method="POST" action="/process/login" novalidate>
            <?= CSRF::csrfField() ?>

            <!-- Username Field -->
            <div class="mb-3">
                <label for="username" class="form-label small fw-semibold text-secondary">Username</label>
                <input 
                    type="text" 
                    name="username" 
                    id="username" 
                    class="form-control <?= isset($_SESSION['errors']['username']) ? 'is-invalid' : '' ?>" 
                    placeholder="Enter your username"
                    autocomplete="username"
                    required
                >
                <?php if (isset($_SESSION['errors']['username'])): ?>
                    <div class="invalid-feedback">
                        <?= htmlspecialchars($_SESSION['errors']['username']) ?>
                    </div>
                    <?php unset($_SESSION['errors']['username']); ?>
                <?php endif; ?>
            </div>

            <!-- Password Field -->
            <div class="mb-4">
                <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                <div class="position-relative">
                    <input 
                        type="password" 
                        name="password" 
                        id="password" 
                        class="form-control pe-5 <?= isset($_SESSION['errors']['password']) ? 'is-invalid' : '' ?>" 
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="password-toggle" onclick="togglePassword()" aria-label="Toggle password visibility">
                        Show
                    </button>
                    <?php if (isset($_SESSION['errors']['password'])): ?>
                        <div class="invalid-feedback">
                            <?= htmlspecialchars($_SESSION['errors']['password']) ?>
                        </div>
                        <?php unset($_SESSION['errors']['password']); ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Primary Submit Button -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-primary-modern">
                    Sign In
                </button>
            </div>
        </form>

        <!-- Divider & Secondary Action -->
        <hr class="my-4 text-muted opacity-25">
        
        <div class="text-center">
            <a href="/view-public-status" class="status-link">
                <span class="status-dot"></span>
                View Public Service Status
            </a>
        </div>

    </div>
</div>

<script>
    function togglePassword() {
        const pwdInput = document.getElementById('password');
        const toggleBtn = document.querySelector('.password-toggle');
        if (pwdInput.type === 'password') {
            pwdInput.type = 'text';
            toggleBtn.textContent = 'Hide';
        } else {
            pwdInput.type = 'password';
            toggleBtn.textContent = 'Show';
        }
    }
</script>

<?php require_once(__DIR__.'/includes/footer.php'); ?>