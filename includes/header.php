<?php
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'FITZONE | Elite Fitness Destination';
$bodyClass = $bodyClass ?? '';
$showNavbar = $showNavbar ?? true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo sanitize($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <?php echo $extraHead ?? ''; ?>
    <script>window.FITZONE_BASE = <?php echo json_encode(base_path()); ?>;</script>
</head>
<body class="<?php echo sanitize($bodyClass); ?>">
<?php if ($showNavbar): ?>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-2 bebas" href="<?php echo url('index.php'); ?>">
                <span class="text-orange">FIT</span>ZONE
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link <?php echo current_page_is('index.php'); ?>" href="<?php echo url('index.php'); ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo current_page_is('services.php'); ?>" href="<?php echo url('pages/services.php'); ?>">Programs</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo current_page_is('schedule.php'); ?>" href="<?php echo url('pages/schedule.php'); ?>">Schedule</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo current_page_is('coaches.php'); ?>" href="<?php echo url('pages/coaches.php'); ?>">Coaches</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo current_page_is('events.php'); ?>" href="<?php echo url('pages/events.php'); ?>">Events</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item"><a class="nav-link <?php echo current_page_is('diet-plan.php'); ?>" href="<?php echo url('pages/diet-plan.php'); ?>">Diet Plan</a></li>
                        <?php if (isAdmin()): ?>
                            <li class="nav-item"><a class="nav-link <?php echo current_page_is('dashboard.php'); ?>" href="<?php echo url('admin/dashboard.php'); ?>">Admin</a></li>
                        <?php endif; ?>
                        <li class="nav-item ms-lg-4"><a class="btn-premium" href="<?php echo url('api/logout.php'); ?>" style="padding: 12px 30px; font-size: 0.8rem;">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-4"><a class="btn-premium" href="<?php echo url('pages/login.php'); ?>" style="padding: 12px 30px; font-size: 0.8rem;">Join Now</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
<?php endif;
