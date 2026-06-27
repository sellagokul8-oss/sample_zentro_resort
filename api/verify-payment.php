<?php
require_once __DIR__ . '/../includes/function.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok'=>false,'message'=>'Method not allowed']);
    exit;
}

$payment_id = clean($_POST['razorpay_payment_id'] ?? '');
$order_id   = clean($_POST['razorpay_order_id']   ?? '');
$signature  = clean($_POST['razorpay_signature']  ?? '');
$booking_id = (int)($_POST['booking_id']          ?? 0);

if (!$payment_id || !$order_id || !$signature || !$booking_id) {
    echo json_encode(['ok'=>false,'message'=>'Missing payment data.']);
    exit;
}

// Verify signature
$expected = hash_hmac('sha256', $order_id . '|' . $payment_id, RAZORPAY_KEY_SECRET);
if (!hash_equals($expected, $signature)) {
    echo json_encode(['ok'=>false,'message'=>'Payment verification failed. Signature mismatch.']);
    exit;
}

try {
    $pdo->prepare("UPDATE bookings SET
        razorpay_payment_id = ?,
        razorpay_signature  = ?,
        payment_method      = 'razorpay',
        status              = 'confirmed',
        payment_status      = 'paid',
        updated_at          = NOW()
        WHERE id = ?")
        ->execute([$payment_id, $signature, $booking_id]);

    echo json_encode(['ok'=>true,'message'=>'Payment verified successfully.']);
} catch (Throwable $e) {
    echo json_encode(['ok'=>false,'message'=>'Database update failed.']);
}
