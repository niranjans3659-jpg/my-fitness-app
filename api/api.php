<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

$action = $_GET['action'] ?? '';
$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    $data = $_POST;
}

function json_response($success, $message, $extra = []) {
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra));
    exit();
}

switch ($action) {
    case 'login':
        $email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = (string) ($data['password'] ?? '');

        if (!$email || $password === '') {
            json_response(false, 'Email and password are required.');
        }

        $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || empty($user['password']) || !password_verify($password, $user['password'])) {
            json_response(false, 'Invalid email or password.');
        }

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        json_response(true, 'Login successful.', ['redirect' => url('index.php')]);

    case 'register':
        $name = sanitize($data['name'] ?? '');
        $email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = (string) ($data['password'] ?? '');

        if ($name === '' || !$email || strlen($password) < 6) {
            json_response(false, 'Enter a name, valid email, and 6+ character password.');
        }

        try {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'user']);
            $_SESSION['user_id'] = (int) $pdo->lastInsertId();
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'user';

            json_response(true, 'Account created.', ['redirect' => url('index.php')]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                json_response(false, 'That email is already registered.');
            }
            json_response(false, 'Registration failed.');
        }

    case 'get_diet':
        if (!isLoggedIn()) {
            json_response(false, 'Unauthorized.');
        }

        json_response(true, 'Diet plan loaded.', [
            'plan' => [
                'goal' => 'Lean Muscle Mass',
                'macros' => ['protein' => 180, 'carbs' => 250, 'fats' => 60],
                'meals' => [
                    ['time' => '08:00', 'title' => 'Power Breakfast', 'desc' => 'Oatmeal with whey protein, blueberries, and almonds.', 'kcal' => 650],
                    ['time' => '13:00', 'title' => 'Elite Lunch', 'desc' => 'Grilled salmon, sweet potato mash, and asparagus.', 'kcal' => 720],
                    ['time' => '17:00', 'title' => 'Pre-Workout Fuel', 'desc' => 'Greek yogurt with honey and banana.', 'kcal' => 310],
                    ['time' => '20:30', 'title' => 'Recovery Dinner', 'desc' => 'Lean beef steak, quinoa, and roasted vegetables.', 'kcal' => 580],
                ],
            ],
        ]);

    case 'payment':
        if (!isLoggedIn()) {
            json_response(false, 'Please login first.');
        }

        $plan = sanitize($data['plan'] ?? 'Warrior');
        $amount = (float) ($data['amount'] ?? 99.00);

        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('INSERT INTO payments (user_id, amount, transaction_id, payment_method) VALUES (?, ?, ?, ?)');
            $stmt->execute([$_SESSION['user_id'], $amount, 'TXN' . time(), 'Demo Card']);

            $stmt = $pdo->prepare("UPDATE users SET subscription_status = 'active' WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);

            $stmt = $pdo->prepare('INSERT INTO subscriptions (user_id, plan_name, amount, start_date, end_date) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$_SESSION['user_id'], $plan, $amount, date('Y-m-d'), date('Y-m-d', strtotime('+1 month'))]);
            $pdo->commit();

            json_response(true, 'Subscription activated.');
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            json_response(false, 'Payment failed.');
        }

    default:
        json_response(false, 'Invalid action.');
}
