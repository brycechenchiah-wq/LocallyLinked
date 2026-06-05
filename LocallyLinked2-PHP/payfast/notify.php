<?php
// payfast server calls this in the background when payment goes through
require_once __DIR__ . '/../includes/init.php';
require_once __DIR__ . '/../includes/payfast.php';

$pfData = $_POST;

if (empty($pfData)) {
    header('HTTP/1.0 400 Bad Request');
    exit;
}

if (!payfastValidateItn($pfData)) {
    header('HTTP/1.0 400 Bad Request');
    exit;
}

$mPaymentId = $pfData['m_payment_id'] ?? '';
$paymentStatus = $pfData['payment_status'] ?? '';
$pfPaymentId = $pfData['pf_payment_id'] ?? '';

$stmt = $mysqli->prepare('SELECT id, user_id, amount, status FROM orders WHERE m_payment_id = ?');
$stmt->bind_param('s', $mPaymentId);
$stmt->execute();
$order = stmtFetchOne($stmt);
$stmt->close();

if (!$order) {
    header('HTTP/1.0 404 Not Found');
    exit;
}

if ((float) $order['amount'] !== (float) $pfData['amount_gross']) {
    header('HTTP/1.0 400 Bad Request');
    exit;
}

// payment worked - mark order done and clear the cart
if ($paymentStatus === 'COMPLETE' && $order['status'] !== 'complete') {
    $stmt = $mysqli->prepare(
        "UPDATE orders SET status = 'complete', payfast_payment_id = ? WHERE id = ?"
    );
    $stmt->bind_param('si', $pfPaymentId, $order['id']);
    $stmt->execute();
    $stmt->close();

    $userId = (int) $order['user_id'];
    $stmt = $mysqli->prepare('DELETE FROM cart WHERE user_id = ?');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $stmt->close();
} elseif (in_array($paymentStatus, ['FAILED', 'CANCELLED'], true)) {
    $newStatus = $paymentStatus === 'FAILED' ? 'failed' : 'cancelled';
    $stmt = $mysqli->prepare('UPDATE orders SET status = ? WHERE id = ?');
    $stmt->bind_param('si', $newStatus, $order['id']);
    $stmt->execute();
    $stmt->close();
}

header('HTTP/1.0 200 OK');
exit;
