<?php
// add item to cart (or increase qty if already there)
require_once __DIR__ . '/../includes/init.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToView('home');
    exit;
}

$listingId = (int) ($_POST['listing_id'] ?? 0);
$userId = (int) $_SESSION['user_id'];

if (!$listingId) {
    setFlash('Invalid item.', 'error');
    redirectToView('home');
    exit;
}

$stmt = $mysqli->prepare(
    'INSERT INTO cart (user_id, listing_id, quantity) VALUES (?, ?, 1)
     ON DUPLICATE KEY UPDATE quantity = quantity + 1'
);
$stmt->bind_param('ii', $userId, $listingId);

if ($stmt->execute()) {
    setFlash('Item added to cart!');
} else {
    setFlash('Failed to add to cart.', 'error');
}

$stmt->close();
redirectToView('cart');
exit;
