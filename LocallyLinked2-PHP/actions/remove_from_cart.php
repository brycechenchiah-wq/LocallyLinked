<?php
require_once __DIR__ . '/../includes/init.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToView('cart');
    exit;
}

$cartId = (int) ($_POST['cart_id'] ?? 0);
$userId = (int) $_SESSION['user_id'];

$stmt = $mysqli->prepare('DELETE FROM cart WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $cartId, $userId);
$stmt->execute();
$stmt->close();

setFlash('Item removed from cart.');
redirectToView('cart');
exit;
