<?php
require_once __DIR__ . '/../includes/function.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok'=>false,'message'=>'Method not allowed']);
    exit;
}

$room_id   = (int)($_POST['room_id']   ?? 0);
$check_in  = clean($_POST['check_in']  ?? '');
$check_out = clean($_POST['check_out'] ?? '');
$coupon    = clean($_POST['coupon']    ?? '');

if (!$room_id || !$check_in || !$check_out) {
    echo json_encode(['ok'=>false,'message'=>'Please select a room and dates.']);
    exit;
}

$d1 = new DateTime($check_in);
$d2 = new DateTime($check_out);
if ($d2 <= $d1) {
    echo json_encode(['ok'=>false,'message'=>'Check-out must be after check-in.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$room_id]);
    $room = $stmt->fetch();

    if (!$room) {
        echo json_encode(['ok'=>false,'message'=>'Room not found.']);
        exit;
    }

    if (!room_is_available($room_id, $check_in, $check_out)) {
        echo json_encode(['ok'=>false,'message'=>'This room is not available for the selected dates. Please try different dates.']);
        exit;
    }

    $nights    = (int)$d1->diff($d2)->days;
    $price     = (float)($room['discount_price'] ?: $room['price']);
    $discount  = 0;
    $coupon_id = null;

    // Apply coupon
    if ($coupon) {
        $cs = $pdo->prepare("SELECT * FROM offers WHERE coupon_code = ? AND status='active' AND (valid_till IS NULL OR valid_till >= CURDATE()) LIMIT 1");
        $cs->execute([$coupon]);
        $offer = $cs->fetch();
        if ($offer) {
            $discount = $offer['discount_type'] === 'percent'
                ? (float)$offer['discount_value']
                : min(100, ($offer['discount_value'] / ($price * $nights)) * 100);
            $coupon_id = $offer['id'];
        }
    }

    $totals = calculate_total($price, $nights, $discount);

    echo json_encode([
        'ok'              => true,
        'nights'          => $nights,
        'price_per_night' => money($price),
        'subtotal'        => money($totals['subtotal']),
        'discount_amount' => money($totals['discount']),
        'tax_pct'         => TAX_PERCENT,
        'tax'             => money($totals['tax']),
        'total'           => money($totals['total']),
        'total_raw'       => (int)round($totals['total'] * 100), // paise for Razorpay
        'coupon_valid'    => $coupon ? (bool)($offer ?? false) : null,
    ]);
} catch (Throwable $e) {
    echo json_encode(['ok'=>false,'message'=>'Failed to calculate quote. Please try again.']);
}
