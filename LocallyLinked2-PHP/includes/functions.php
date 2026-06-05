<?php
// helper functions used all over the project
// mostly database stuff + rendering product cards

function stmtFetchAll(mysqli_stmt $stmt): array
{
    // mysqli on some setups doesnt have get_result so we need this workaround
    if (method_exists($stmt, 'get_result')) {
        $result = $stmt->get_result();
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    $meta = $stmt->result_metadata();
    if (!$meta) {
        return [];
    }

    $row = [];
    $bind = [];
    while ($field = $meta->fetch_field()) {
        $bind[] = &$row[$field->name];
    }
    call_user_func_array([$stmt, 'bind_result'], $bind);

    $rows = [];
    while ($stmt->fetch()) {
        $copy = [];
        foreach ($row as $key => $value) {
            $copy[$key] = $value;
        }
        $rows[] = $copy;
    }

    $meta->free();
    return $rows;
}

function stmtFetchOne(mysqli_stmt $stmt): ?array
{
    $rows = stmtFetchAll($stmt);
    return $rows[0] ?? null;
}

// gets whoever is logged in from the session
function getCurrentUser(mysqli $db): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $stmt = $db->prepare('SELECT id, username, email, phone, role FROM users WHERE id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $user = stmtFetchOne($stmt);
    $stmt->close();

    return $user ?: null;
}

// bounce user to profile if they not logged in
function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['flash'] = 'Please sign in to continue.';
        redirectToView('profile');
        exit;
    }
}

// quick check if user is admin
function isAdmin(?array $user): bool
{
    return $user !== null && $user['role'] === 'Admin';
}

function requireAdmin(mysqli $db): void
{
    requireLogin();

    $user = getCurrentUser($db);
    if (!isAdmin($user)) {
        setFlash('Admin access required.', 'error');
        redirectToView('home');
        exit;
    }
}

function getAllUsers(mysqli $db): array
{
    $stmt = $db->prepare('SELECT id, username, email, phone, role FROM users ORDER BY id ASC');
    $stmt->execute();
    $users = stmtFetchAll($stmt);
    $stmt->close();

    return $users;
}

function getAllOrders(mysqli $db): array
{
    $stmt = $db->prepare(
        'SELECT o.id, o.m_payment_id, o.amount, o.status, o.created_at, u.username
         FROM orders o
         JOIN users u ON o.user_id = u.id
         ORDER BY o.created_at DESC'
    );
    $stmt->execute();
    $orders = stmtFetchAll($stmt);
    $stmt->close();

    return $orders;
}

function getCategoryAnalytics(mysqli $db): array
{
    $result = $db->query(
        'SELECT category, COUNT(*) AS total_listings, COALESCE(SUM(price), 0) AS total_value
         FROM listings
         GROUP BY category
         ORDER BY category'
    );

    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// little success/error messages at top of page
function setFlash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = $message;
    $_SESSION['flash_type'] = $type;
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = [
        'message' => $_SESSION['flash'],
        'type' => $_SESSION['flash_type'] ?? 'success',
    ];

    unset($_SESSION['flash'], $_SESSION['flash_type']);

    return $flash;
}

function getListings(mysqli $db, ?string $category = null): array
{
    if ($category) {
        $stmt = $db->prepare(
            'SELECT l.*, u.username AS seller_name
             FROM listings l
             JOIN users u ON l.seller_id = u.id
             WHERE l.category = ?
             ORDER BY l.created_at DESC'
        );
        $stmt->bind_param('s', $category);
    } else {
        $stmt = $db->prepare(
            'SELECT l.*, u.username AS seller_name
             FROM listings l
             JOIN users u ON l.seller_id = u.id
             ORDER BY l.created_at DESC'
        );
    }

    $stmt->execute();
    $listings = stmtFetchAll($stmt);
    $stmt->close();

    return $listings;
}

function getListingById(mysqli $db, int $id): ?array
{
    $stmt = $db->prepare(
        'SELECT l.*, u.username AS seller_name
         FROM listings l
         JOIN users u ON l.seller_id = u.id
         WHERE l.id = ?'
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $listing = stmtFetchOne($stmt);
    $stmt->close();

    return $listing ?: null;
}

// one random product per category for the home page
function getFeaturedByCategory(mysqli $db): array
{
    $categories = ['Cars', 'Electronics', 'Clothes', 'Jewellery'];
    $featured = [];

    foreach ($categories as $category) {
        $stmt = $db->prepare(
            'SELECT l.*, u.username AS seller_name
             FROM listings l
             JOIN users u ON l.seller_id = u.id
             WHERE l.category = ?
             ORDER BY RAND()
             LIMIT 1'
        );
        $stmt->bind_param('s', $category);
        $stmt->execute();
        $row = stmtFetchOne($stmt);
        $stmt->close();

        if ($row) {
            $featured[] = $row;
        }
    }

    return $featured;
}

function getCartItems(mysqli $db, int $userId): array
{
    $stmt = $db->prepare(
        'SELECT c.id AS cart_id, c.quantity, l.*
         FROM cart c
         JOIN listings l ON c.listing_id = l.id
         WHERE c.user_id = ?'
    );
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $items = stmtFetchAll($stmt);
    $stmt->close();

    return $items;
}

function getCartTotal(array $items): float
{
    $total = 0;
    // add up price x qty for each item
    foreach ($items as $item) {
        $total += (float) $item['price'] * (int) $item['quantity'];
    }

    return $total;
}

function getSellerListings(mysqli $db, int $sellerId): array
{
    $stmt = $db->prepare('SELECT * FROM listings WHERE seller_id = ? ORDER BY created_at DESC');
    $stmt->bind_param('i', $sellerId);
    $stmt->execute();
    $listings = stmtFetchAll($stmt);
    $stmt->close();

    return $listings;
}

function baseUrl(): string
{
    return appUrl();
}

function imageUrl(?string $path): string
{
    $image = $path ?: 'images/placeholder.jpg';
    if (strpos($image, 'http') === 0) {
        return $image;
    }

    return appRoot() . '/' . ltrim($image, '/');
}

// builds the html for a product card (used on home + categories)
function renderListingCard(array $item, bool $showContact = false): string
{
    $image = htmlspecialchars(imageUrl($item['image_url'] ?? null));
    $name = htmlspecialchars($item['name']);
    $description = htmlspecialchars($item['description'] ?? '');
    $price = number_format((float) $item['price'], 2);
    $seller = htmlspecialchars($item['seller_name'] ?? 'Unknown');
    $id = (int) $item['id'];

    $html = '<div class="product-card">';
    $html .= '<a href="' . htmlspecialchars(pageUrl('product', ['id' => $id])) . '">';
    $html .= '<img src="' . $image . '" alt="' . $name . '" class="product-img">';
    $html .= '<h3>' . $name . '</h3></a>';
    $html .= '<p>' . $description . '</p>';
    $html .= '<p>Price: R' . $price . '</p>';
    $html .= '<p>Seller: ' . $seller . '</p>';

    if ($showContact && !empty($item['contact'])) {
        $html .= '<p>Contact: ' . htmlspecialchars($item['contact']) . '</p>';
    }

    $html .= '<form method="post" action="' . htmlspecialchars(appRoot()) . '/actions/add_to_cart.php" style="display:inline;">';
    $html .= '<input type="hidden" name="listing_id" value="' . $id . '">';
    $html .= '<button type="submit">Add to Cart</button>';
    $html .= '</form>';
    $html .= '</div>';

    return $html;
}

// puts demo products in db if its empty (for presentation)
function seedSampleData(mysqli $db): void
{
    $result = $db->query('SELECT COUNT(*) AS total FROM listings');
    if (!$result) {
        return;
    }

    $row = $result->fetch_assoc();
    // dont add duplicates if listings already exist
    if ((int) ($row['total'] ?? 0) > 0) {
        return;
    }

    $email = 'seller@locallylinked.test';
    $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $existing = stmtFetchOne($stmt);
    $stmt->close();

    if ($existing) {
        $sellerId = (int) $existing['id'];
    } else {
        $password = password_hash('seller123', PASSWORD_DEFAULT);
        $stmt = $db->prepare(
            'INSERT INTO users (username, email, phone, password, role) VALUES (?, ?, ?, ?, ?)'
        );
        $username = 'DemoSeller';
        $phone = '0820000000';
        $role = 'Seller';
        $stmt->bind_param('sssss', $username, $email, $phone, $password, $role);
        $stmt->execute();
        $sellerId = (int) $stmt->insert_id;
        $stmt->close();
    }

    // our 4 featured products - one per category
    $samples = [
        ['BMW E30', 'Every collectors dream', 350000, '0821111111', 'Cars', 'images/cars.jpg'],
        ['iPhone 17 pro max', 'Latest in the market', 50000, '0822222222', 'Electronics', 'images/electronics.jpg'],
        ['Fabiani puffer jacket', 'A wearable piece of art', 3500, '0823333333', 'Clothes', 'images/clothing.jpg'],
        ['Diamond tennis chain', 'A chain that shines even in the dark', 120000, '0824444444', 'Jewellery', 'images/jewellery.jpg'],
    ];

    $stmt = $db->prepare(
        'INSERT INTO listings (seller_id, name, description, price, contact, category, image_url)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );

    foreach ($samples as $sample) {
        $stmt->bind_param(
            'issdsss',
            $sellerId,
            $sample[0],
            $sample[1],
            $sample[2],
            $sample[3],
            $sample[4],
            $sample[5]
        );
        $stmt->execute();
    }

    $stmt->close();
}
