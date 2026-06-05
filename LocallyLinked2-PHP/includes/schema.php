<?php
// database setup / fixes
// runs automatically so the tables match what the code expects

function tableHasColumn(mysqli $db, string $table, string $column): bool
{
    $stmt = $db->prepare(
        'SELECT COUNT(*) AS total
         FROM information_schema.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = ?
           AND COLUMN_NAME = ?'
    );
    $stmt->bind_param('ss', $table, $column);
    $stmt->execute();
    $row = stmtFetchOne($stmt);
    $stmt->close();

    return ((int) ($row['total'] ?? 0)) > 0;
}

function tableExists(mysqli $db, string $table): bool
{
    $stmt = $db->prepare(
        'SELECT COUNT(*) AS total
         FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE()
           AND TABLE_NAME = ?'
    );
    $stmt->bind_param('s', $table);
    $stmt->execute();
    $row = stmtFetchOne($stmt);
    $stmt->close();

    return ((int) ($row['total'] ?? 0)) > 0;
}

function ensureDatabaseSchema(mysqli $db): void
{
    if (!tableExists($db, 'listings')) {
        return;
    }

    // my old db was missing this column and categories page crashed
    if (!tableHasColumn($db, 'listings', 'created_at')) {
        $db->query(
            'ALTER TABLE listings
             ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP'
        );
    }

    if (!tableExists($db, 'orders')) {
        $db->query(
            'CREATE TABLE IF NOT EXISTS orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                m_payment_id VARCHAR(100) NOT NULL UNIQUE,
                amount DECIMAL(10, 2) NOT NULL,
                status ENUM(\'pending\', \'complete\', \'cancelled\', \'failed\') DEFAULT \'pending\',
                payfast_payment_id VARCHAR(100),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )'
        );
    }

    if (!tableExists($db, 'order_items')) {
        $db->query(
            'CREATE TABLE IF NOT EXISTS order_items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_id INT NOT NULL,
                listing_id INT NOT NULL,
                quantity INT NOT NULL DEFAULT 1,
                price DECIMAL(10, 2) NOT NULL,
                FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
                FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
            )'
        );
    }
}

// keeps the demo product names/prices updated
function ensureFeaturedListings(mysqli $db): void
{
    if (!tableExists($db, 'listings')) {
        return;
    }

    $featured = [
        'Cars' => ['BMW E30', 'Every collectors dream', 350000],
        'Electronics' => ['iPhone 17 pro max', 'Latest in the market', 50000],
        'Clothes' => ['Fabiani puffer jacket', 'A wearable piece of art', 3500],
        'Jewellery' => ['Diamond tennis chain', 'A chain that shines even in the dark', 120000],
    ];

    foreach ($featured as $category => $details) {
        [$name, $description, $price] = $details;

        $stmt = $db->prepare('SELECT id FROM listings WHERE category = ? ORDER BY id ASC LIMIT 1');
        $stmt->bind_param('s', $category);
        $stmt->execute();
        $listing = stmtFetchOne($stmt);
        $stmt->close();

        if (!$listing) {
            continue;
        }

        $listingId = (int) $listing['id'];
        $stmt = $db->prepare(
            'UPDATE listings SET name = ?, description = ?, price = ? WHERE id = ?'
        );
        $stmt->bind_param('ssdi', $name, $description, $price, $listingId);
        $stmt->execute();
        $stmt->close();
    }
}

// creates default admin account for testing the dashboard
function ensureDefaultAdmin(mysqli $db): void
{
    if (!tableExists($db, 'users')) {
        return;
    }

    $email = 'admin@locallylinked.test';
    $stmt = $db->prepare('SELECT id, role FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $existing = stmtFetchOne($stmt);
    $stmt->close();

    if ($existing) {
        if ($existing['role'] !== 'Admin') {
            $stmt = $db->prepare("UPDATE users SET role = 'Admin' WHERE id = ?");
            $adminId = (int) $existing['id'];
            $stmt->bind_param('i', $adminId);
            $stmt->execute();
            $stmt->close();
        }

        return;
    }

    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $db->prepare(
        'INSERT INTO users (username, email, phone, password, role) VALUES (?, ?, ?, ?, ?)'
    );
    $username = 'SiteAdmin';
    $phone = '0820000001';
    $role = 'Admin';
    $stmt->bind_param('sssss', $username, $email, $phone, $password, $role);
    $stmt->execute();
    $stmt->close();
}
