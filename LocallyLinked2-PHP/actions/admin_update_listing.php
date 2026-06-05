<?php
require_once __DIR__ . '/../includes/init.php';

requireAdmin($mysqli);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToView('admin');
    exit;
}

$listingId = (int) ($_POST['listing_id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = (float) ($_POST['price'] ?? 0);
$contact = trim($_POST['contact'] ?? '');
$category = $_POST['category'] ?? '';
$imageUrl = trim($_POST['image_url'] ?? 'images/placeholder.jpg');
$allowedCategories = ['Cars', 'Electronics', 'Clothes', 'Jewellery'];

if (
    !$listingId
    || !$name
    || !$description
    || $price <= 0
    || !$contact
    || !in_array($category, $allowedCategories, true)
) {
    setFlash('Please provide valid listing details.', 'error');
    redirectToView('admin');
    exit;
}

$stmt = $mysqli->prepare(
    'UPDATE listings
     SET name = ?, description = ?, price = ?, contact = ?, category = ?, image_url = ?
     WHERE id = ?'
);
$stmt->bind_param('ssdsssi', $name, $description, $price, $contact, $category, $imageUrl, $listingId);

if ($stmt->execute()) {
    setFlash('Listing updated.');
} else {
    setFlash('Failed to update listing.', 'error');
}

$stmt->close();
redirectToView('admin');
exit;
