<?php
// user lands here after paying on payfast (success or pending)
require_once __DIR__ . '/../includes/init.php';

$mPaymentId = $_GET['m_payment_id'] ?? '';

if ($mPaymentId) {
    $stmt = $mysqli->prepare('SELECT status FROM orders WHERE m_payment_id = ?');
    $stmt->bind_param('s', $mPaymentId);
    $stmt->execute();
    $order = stmtFetchOne($stmt);
    $stmt->close();

    if ($order && $order['status'] === 'complete') {
        setFlash('Payment successful! Your order has been confirmed.');
    } else {
        setFlash('Payment received. Your order is being processed.');
    }
} else {
    setFlash('Returned from PayFast.');
}

redirectToView('cart');
exit;
