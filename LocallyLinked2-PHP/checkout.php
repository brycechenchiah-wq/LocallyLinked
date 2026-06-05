<?php
// checkout page - saves order then sends user to payfast
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/payfast.php';
require_once __DIR__ . '/config/payfast.php';

requireLogin(); // need to be signed in to pay

$user = getCurrentUser($mysqli);
$userId = (int) $_SESSION['user_id'];
$cartItems = getCartItems($mysqli, $userId);
$total = getCartTotal($cartItems);

if (empty($cartItems)) {
    setFlash('Your cart is empty.', 'error');
    redirectToView('cart');
    exit;
}

if ($total <= 0) {
    setFlash('Invalid cart total.', 'error');
    redirectToView('cart');
    exit;
}

$mPaymentId = 'LL-' . $userId . '-' . time(); // unique ref for this order
$itemNames = array_map(fn($item) => $item['name'], $cartItems);
$itemName = 'LocallyLinked: ' . implode(', ', array_slice($itemNames, 0, 3));
if (count($itemNames) > 3) {
    $itemName .= '...';
}

$stmt = $mysqli->prepare(
    'INSERT INTO orders (user_id, m_payment_id, amount, status) VALUES (?, ?, ?, ?)'
);
$status = 'pending';
$amount = number_format($total, 2, '.', '');
$stmt->bind_param('isss', $userId, $mPaymentId, $amount, $status);
$stmt->execute();
$orderId = $stmt->insert_id;
$stmt->close();

// save each cart item against the order
foreach ($cartItems as $item) {
    $stmt = $mysqli->prepare(
        'INSERT INTO order_items (order_id, listing_id, quantity, price) VALUES (?, ?, ?, ?)'
    );
    $listingId = (int) $item['id'];
    $qty = (int) $item['quantity'];
    $price = (float) $item['price'];
    $stmt->bind_param('iiid', $orderId, $listingId, $qty, $price);
    $stmt->execute();
    $stmt->close();
}

$order = [
    'm_payment_id' => $mPaymentId,
    'amount' => $total,
];

$paymentData = payfastBuildPaymentData($order, $user, $itemName);

$pageTitle = 'Redirecting to PayFast';
require_once __DIR__ . '/includes/header.php';
?>

<div class="product-card">
  <h3>Redirecting to PayFast Sandbox...</h3>
  <p>Total: R<?= number_format($total, 2) ?></p>
  <p>If you are not redirected automatically, click the button below.</p>
</div>

<form id="payfastForm" action="<?= htmlspecialchars(PAYFAST_PROCESS_URL) ?>" method="post">
  <?php foreach ($paymentData as $key => $value): ?>
    <input type="hidden" name="<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($value) ?>">
  <?php endforeach; ?>
  <button type="submit">Continue to PayFast</button>
</form>

<script>
  // auto submit so user doesnt have to click again
  document.getElementById('payfastForm').submit();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
