<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

$email = 'admin@fitzone.com';
$name = 'Admin User';

$stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role, subscription_status) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$name, $email, password_hash('admin123', PASSWORD_DEFAULT), 'admin', 'active']);
    $user = [
        'id' => (int) $pdo->lastInsertId(),
        'name' => $name,
        'email' => $email,
        'role' => 'admin',
    ];
}

$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['name'] = $user['name'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];

redirect('index.php');
