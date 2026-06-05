<?php
require_once __DIR__ . '/../includes/init.php';

requireAdmin($mysqli);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToView('admin');
    exit;
}

$listingId = (int) ($_POST['listing_id'] ?? 0);

if (!$listingId) {
    setFlash('Invalid listing.', 'error');
    redirectToView('admin');
    exit;
}

$stmt = $mysqli->prepare('DELETE FROM listings WHERE id = ?');
$stmt->bind_param('i', $listingId);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    setFlash('Listing deleted.');
} else {
    setFlash('Failed to delete listing.', 'error');
}

$stmt->close();
redirectToView('admin');
exit;
