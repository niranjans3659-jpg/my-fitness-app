<?php
$pageTitle = 'Manage Coaches | FITZONE';
require_once __DIR__ . '/../includes/functions.php';
if (!isAdmin()) { redirect('index.php'); }
require_once __DIR__ . '/../includes/header.php';
?>
<section class="section-padding mt-5">
    <div class="container">
        <h1 class="bebas display-4">Manage Coaches</h1>
        <p class="text-gray">Coach management is ready for expansion.</p>
        <a href="<?php echo url('admin/dashboard.php'); ?>" class="btn-outline">Back to Dashboard</a>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php';
