<?php
require_once __DIR__ . '/../includes/init.php';

requireLogin();

$user = getCurrentUser($mysqli);
if (!$user || $user['role'] !== 'Seller') {
    setFlash('Only sellers can create listings.', 'error');
    redirectToView('listings');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectToView('listings');
    exit;
}

$name = trim($_POST['name'] ?? '');
$price = (float) ($_POST['price'] ?? 0);
$contact = trim($_POST['contact'] ?? '');
$description = trim($_POST['description'] ?? '');
$category = $_POST['category'] ?? '';

if (!$name || $price <= 0 || !$contact || !$description || !$category) {
    setFlash('Please fill in all listing fields.', 'error');
    redirectToView('listings');
    exit;
}

$imageUrl = 'images/placeholder.jpg';

if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($ext, $allowed, true)) {
        $filename = 'listing_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destination = __DIR__ . '/../images/' . $filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            $imageUrl = 'images/' . $filename;
        }
    }
}

$sellerId = (int) $_SESSION['user_id'];

$stmt = $mysqli->prepare(
    'INSERT INTO listings (seller_id, name, description, price, contact, category, image_url)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$stmt->bind_param('issdsss', $sellerId, $name, $description, $price, $contact, $category, $imageUrl);

if ($stmt->execute()) {
    setFlash('Listing added successfully!');
} else {
    setFlash('Failed to add listing.', 'error');
}

$stmt->close();
redirectToView('listings');
exit;
