<?php
// admin only - delete a user
require_once __DIR__ . '/../includes/init.php';

requireAdmin($mysqli);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToView('admin');
    exit;
}

$userId = (int) ($_POST['user_id'] ?? 0);
$currentId = (int) $_SESSION['user_id'];

// dont let admin delete themselves lol
if (!$userId || $userId === $currentId) {
    setFlash('You cannot delete your own admin account.', 'error');
    redirectToView('admin');
    exit;
}

$stmt = $mysqli->prepare('DELETE FROM users WHERE id = ?');
$stmt->bind_param('i', $userId);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    setFlash('User deleted.');
} else {
    setFlash('Failed to delete user.', 'error');
}

$stmt->close();
redirectToView('admin');
exit;
