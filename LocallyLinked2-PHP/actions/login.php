<?php
// handles sign in form from profile page
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToView('profile');
    exit;
}

$identifier = trim($_POST['identifier'] ?? '');
$password = $_POST['password'] ?? '';

if (!$identifier || !$password) {
    setFlash('Please enter your email/phone and password.', 'error');
    redirectToView('profile');
    exit;
}

$stmt = $mysqli->prepare('SELECT * FROM users WHERE email = ? OR phone = ?');
$stmt->bind_param('ss', $identifier, $identifier);
$stmt->execute();
$user = stmtFetchOne($stmt);
$stmt->close();

// password_verify checks the hashed password from db
if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = (int) $user['id'];
    setFlash('Signed in successfully!');
    redirectToView('profile');
    exit;
}

setFlash('Invalid credentials.', 'error');
redirectToView('profile');
exit;
