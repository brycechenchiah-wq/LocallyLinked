<?php
// register new buyer or seller account
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToView('profile');
    exit;
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'Buyer';

if (!$username || !$email || !$phone || !$password || !in_array($role, ['Buyer', 'Seller'], true)) {
    setFlash('Please fill in all fields.', 'error');
    redirectToView('profile');
    exit;
}

$stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$existing = stmtFetchOne($stmt);
$stmt->close();

if ($existing) {
    setFlash('Email already registered.', 'error');
    redirectToView('profile');
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT); // never store plain passwords

$stmt = $mysqli->prepare(
    'INSERT INTO users (username, email, phone, password, role) VALUES (?, ?, ?, ?, ?)'
);
$stmt->bind_param('sssss', $username, $email, $phone, $hashedPassword, $role);

if ($stmt->execute()) {
    $_SESSION['user_id'] = (int) $stmt->insert_id; // log them in straight away
    setFlash('Profile created successfully as ' . $role);
} else {
    setFlash('Registration failed. Please try again.', 'error');
}

$stmt->close();
redirectToView('profile');
exit;
