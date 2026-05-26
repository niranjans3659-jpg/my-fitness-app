<?php
$pageTitle = 'Login | FITZONE Elite';
$bodyClass = 'auth-page';
$showNavbar = false;
$showFooter = false;
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

require_once __DIR__ . '/../includes/header.php';
?>
    <div class="auth-card fade-in-up">
        <div class="text-center mb-5">
            <a href="<?php echo url('index.php'); ?>" class="text-decoration-none">
                <h1 class="bebas text-white fs-1 mb-0"><span class="text-orange">FIT</span>ZONE</h1>
            </a>
            <p class="text-gray small tracking-widest text-uppercase">Elite Access Portal</p>
        </div>

        <form id="loginForm">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control-elite" placeholder="warrior@fitzone.com" required>
            </div>
            <div class="form-group mb-5">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control-elite" placeholder="********" required>
            </div>

            <div id="formMessage" class="small text-orange mb-3"></div>
            <button type="submit" class="btn-premium w-100 mb-4">Authorize Access</button>

            <div class="text-center">
                <p class="text-gray small mb-4">OR CONTINUE WITH</p>
                <div class="d-flex justify-content-center gap-3 mb-5">
                    <a href="<?php echo url('api/google-login.php'); ?>" class="btn btn-outline-light rounded-0 px-4 py-2 border-secondary">
                        <i class="fab fa-google me-2"></i> Google
                    </a>
                </div>
                <p class="text-gray small">New Recruit? <a href="<?php echo url('pages/register.php'); ?>" class="text-orange text-decoration-none fw-bold">JOIN THE ELITE</a></p>
            </div>
        </form>
    </div>
<?php require_once __DIR__ . '/../includes/footer.php';
