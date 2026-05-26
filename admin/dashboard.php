<?php
$pageTitle = 'Admin Dashboard | FITZONE';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

if (!isAdmin()) {
    redirect('index.php');
}

$totalUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$activeSubs = (int) $pdo->query("SELECT COUNT(*) FROM subscriptions WHERE status = 'active'")->fetchColumn();
$revenue = (float) $pdo->query('SELECT COALESCE(SUM(amount), 0) FROM payments WHERE MONTH(payment_date) = MONTH(CURRENT_DATE()) AND YEAR(payment_date) = YEAR(CURRENT_DATE())')->fetchColumn();
$recentSubscriptions = $pdo->query(
    "SELECT u.name, s.plan_name, s.amount, s.start_date, s.status
     FROM subscriptions s
     INNER JOIN users u ON u.id = s.user_id
     ORDER BY s.id DESC
     LIMIT 5"
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container section-padding">
    <div class="row mt-5">
        <div class="col-md-3">
            <div class="card-custom p-4">
                <h4 class="mb-4">Admin Panel</h4>
                <div class="list-group list-group-flush bg-transparent">
                    <a href="<?php echo url('admin/dashboard.php'); ?>" class="list-group-item list-group-item-action bg-transparent text-orange fw-bold border-0">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                    <a href="<?php echo url('admin/users.php'); ?>" class="list-group-item list-group-item-action bg-transparent text-white border-0">
                        <i class="fas fa-users me-2"></i> Manage Users
                    </a>
                    <a href="<?php echo url('admin/classes.php'); ?>" class="list-group-item list-group-item-action bg-transparent text-white border-0">
                        <i class="fas fa-calendar-alt me-2"></i> Manage Classes
                    </a>
                    <a href="<?php echo url('admin/coaches.php'); ?>" class="list-group-item list-group-item-action bg-transparent text-white border-0">
                        <i class="fas fa-user-tie me-2"></i> Manage Coaches
                    </a>
                    <a href="<?php echo url('admin/events.php'); ?>" class="list-group-item list-group-item-action bg-transparent text-white border-0">
                        <i class="fas fa-bolt me-2"></i> Manage Events
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card-custom p-4 text-center">
                        <h6 class="text-secondary text-uppercase">Total Users</h6>
                        <h2 class="display-5 fw-bold text-orange"><?php echo number_format($totalUsers); ?></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-custom p-4 text-center">
                        <h6 class="text-secondary text-uppercase">Active Subs</h6>
                        <h2 class="display-5 fw-bold text-orange"><?php echo number_format($activeSubs); ?></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-custom p-4 text-center">
                        <h6 class="text-secondary text-uppercase">Revenue (MTD)</h6>
                        <h2 class="display-5 fw-bold text-orange">$<?php echo number_format($revenue, 2); ?></h2>
                    </div>
                </div>
            </div>

            <div class="card-custom p-4">
                <h4 class="mb-4">Recent Subscriptions</h4>
                <div class="table-responsive">
                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Plan</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recentSubscriptions): ?>
                                <?php foreach ($recentSubscriptions as $subscription): ?>
                                    <tr>
                                        <td><?php echo sanitize($subscription['name']); ?></td>
                                        <td><?php echo sanitize($subscription['plan_name']); ?></td>
                                        <td>$<?php echo number_format((float) $subscription['amount'], 2); ?></td>
                                        <td><?php echo sanitize($subscription['start_date']); ?></td>
                                        <td><span class="badge bg-success"><?php echo sanitize(ucfirst($subscription['status'])); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-secondary">No subscriptions yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php';
