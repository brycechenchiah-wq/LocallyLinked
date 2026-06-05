<?php
require_once __DIR__ . '/../includes/init.php';

requireLogin();

$user = getCurrentUser($mysqli);
if (!$user || $user['role'] !== 'Seller') {
    setFlash('Only sellers can remove listings.', 'error');
    redirectToView('listings');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToView('listings');
    exit;
}

$listingId = (int) ($_POST['listing_id'] ?? 0);
$sellerId = (int) $_SESSION['user_id'];

$stmt = $mysqli->prepare('DELETE FROM listings WHERE id = ? AND seller_id = ?');
$stmt->bind_param('ii', $listingId, $sellerId);
$stmt->execute();
$stmt->close();

setFlash('Listing removed.');
redirectToView('listings');
exit;
