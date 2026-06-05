<?php
require_once __DIR__ . '/../includes/init.php';

$mPaymentId = $_GET['m_payment_id'] ?? '';

if ($mPaymentId) {
    $stmt = $mysqli->prepare("UPDATE orders SET status = 'cancelled' WHERE m_payment_id = ? AND status = 'pending'");
    $stmt->bind_param('s', $mPaymentId);
    $stmt->execute();
    $stmt->close();
}

setFlash('Payment was cancelled. Your cart has been preserved.', 'error');
redirectToView('cart');
exit;
