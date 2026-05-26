<?php
$pageTitle = 'Register | FITZONE Elite';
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
            <p class="text-gray small tracking-widest text-uppercase">Initiate Transformation</p>
        </div>

        <form id="registerForm">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control-elite" placeholder="WARRIOR NAME" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control-elite" placeholder="warrior@fitzone.com" required>
            </div>
            <div class="form-group mb-5">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control-elite" placeholder="********" minlength="6" required>
            </div>

            <div id="formMessage" class="small text-orange mb-3"></div>
            <button type="submit" class="btn-premium w-100 mb-4">Begin Journey</button>

            <div class="text-center">
                <p class="text-gray small">Already authorized? <a href="<?php echo url('pages/login.php'); ?>" class="text-orange text-decoration-none fw-bold">LOGIN HERE</a></p>
            </div>
        </form>
    </div>
<?php require_once __DIR__ . '/../includes/footer.php';
