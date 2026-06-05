<?php
// admin only - change someones role
require_once __DIR__ . '/../includes/init.php';

requireAdmin($mysqli);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToView('admin');
    exit;
}

$userId = (int) ($_POST['user_id'] ?? 0);
$role = $_POST['role'] ?? '';

if (!$userId || !in_array($role, ['Buyer', 'Seller', 'Admin'], true)) {
    setFlash('Invalid user update request.', 'error');
    redirectToView('admin');
    exit;
}

$stmt = $mysqli->prepare('UPDATE users SET role = ? WHERE id = ?');
$stmt->bind_param('si', $role, $userId);

if ($stmt->execute()) {
    setFlash('User role updated.');
} else {
    setFlash('Failed to update user role.', 'error');
}

$stmt->close();
redirectToView('admin');
exit;
