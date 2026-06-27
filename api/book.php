<?php
require_once __DIR__ . '/../includes/function.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok'=>false,'message'=>'Method not allowed']);
    exit;
}

if (!csrf_verify($_POST['csrf_token'] ?? '')) {
    echo json_encode(['ok'=>false,'message'=>'Invalid request. Please refresh and try again.']);
    exit;
}

$room_id        = (int)($_POST['room_id']        ?? 0);
$check_in       = clean($_POST['check_in']       ?? '');
$check_out      = clean($_POST['check_out']      ?? '');
$adults         = max(1,(int)($_POST['adults']   ?? 1));
$children       = max(0,(int)($_POST['children'] ?? 0));
$guest_name     = clean($_POST['guest_name']     ?? '');
$guest_email    = clean($_POST['guest_email']    ?? '');
$guest_phone    = clean($_POST['guest_phone']    ?? '');
$country        = clean($_POST['country']        ?? '');
$special_req    = clean($_POST['special_requests']?? '');
$coupon         = clean($_POST['coupon']         ?? '');
$payment_method = clean($_POST['payment_method'] ?? 'razorpay');

// Validate required
if (!$room_id || !$check_in || !$check_out || !$guest_name || !$guest_email || !$guest_phone) {
    echo json_encode(['ok'=>false,'message'=>'Please fill in all required fields.']);
    exit;
}
if (!filter_var($guest_email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok'=>false,'message'=>'Invalid email address.']);
    exit;
}

$d1 = new DateTime($check_in);
$d2 = new DateTime($check_out);
if ($d2 <= $d1) {
    echo json_encode(['ok'=>false,'message'=>'Invalid dates.']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM rooms WHERE id = ? AND status='active' LIMIT 1");
    $stmt->execute([$room_id]);
    $room = $stmt->fetch();
    if (!$room) {
        echo json_encode(['ok'=>false,'message'=>'Room not found.']);
        exit;
    }

    if (!room_is_available($room_id, $check_in, $check_out)) {
        echo json_encode(['ok'=>false,'message'=>'Room not available for selected dates.']);
        exit;
    }

    $nights   = (int)$d1->diff($d2)->days;
    $price    = (float)($room['discount_price'] ?: $room['price']);
    $discount = 0;
    $offer_id = null;

    if ($coupon) {
        $cs = $pdo->prepare("SELECT * FROM offers WHERE coupon_code=? AND status='active' AND (valid_till IS NULL OR valid_till >= CURDATE()) LIMIT 1");
        $cs->execute([$coupon]);
        $offer = $cs->fetch();
        if ($offer) {
            $discount = $offer['discount_type']==='percent'
                ? (float)$offer['discount_value']
                : min(100, ($offer['discount_value'] / ($price * $nights)) * 100);
            $offer_id = $offer['id'];
        }
    }

    $totals       = calculate_total($price, $nights, $discount);
    $booking_code = gen_booking_code();
    $user_id      = $_SESSION['user_id'] ?? null;

    // Create or find user
    if (!$user_id) {
        $eu = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
        $eu->execute([$guest_email]);
        $existing = $eu->fetch();
        $user_id = $existing ? $existing['id'] : null;
    }

    // Insert booking
    $ins = $pdo->prepare("INSERT INTO bookings
        (user_id, room_id, offer_id, booking_code, guest_name, guest_email,
         guest_phone, country, check_in, check_out, adults, children,
         nights, price_per_night, subtotal, discount, tax, total_amount,
         special_requests, payment_method, status)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'pending','pending')");
    $ins->execute([
        $user_id, $room_id, $offer_id, $booking_code,
        $guest_name, $guest_email, $guest_phone, $country,
        $check_in, $check_out, $adults, $children,
        $nights, $price, $totals['subtotal'], $totals['discount'],
        $totals['tax'], $totals['total'],
        $special_req, $payment_method,
    ]);
    $booking_id = $pdo->lastInsertId();

    // Razorpay order creation
    if ($payment_method === 'razorpay') {
        $amount_paise = (int)round($totals['total'] * 100);

        $rzp_payload = json_encode([
            'amount'          => $amount_paise,
            'currency'        => APP_CURRENCY,
            'receipt'         => $booking_code,
            'notes'           => ['booking_id' => $booking_id],
        ]);

        $ch = curl_init('https://api.razorpay.com/v1/orders');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $rzp_payload,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_USERPWD        => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
        ]);
        $rzp_res  = curl_exec($ch);
        $rzp_err  = curl_error($ch);
        curl_close($ch);

        if ($rzp_err || !$rzp_res) {
            // Fallback: allow pay-at-hotel if Razorpay unavailable
            $pdo->prepare("UPDATE bookings SET payment_method='hotel', status='confirmed' WHERE id=?")
                ->execute([$booking_id]);
            echo json_encode(['ok'=>true,'payment'=>'hotel','booking_code'=>$booking_code,'booking_id'=>$booking_id]);
            exit;
        }

        $order = json_decode($rzp_res, true);
        if (!empty($order['id'])) {
            $pdo->prepare("UPDATE bookings SET razorpay_order_id=? WHERE id=?")
                ->execute([$order['id'], $booking_id]);
            echo json_encode([
                'ok'           => true,
                'payment'      => 'razorpay',
                'order_id'     => $order['id'],
                'amount'       => $amount_paise,
                'currency'     => APP_CURRENCY,
                'key_id'       => RAZORPAY_KEY_ID,
                'booking_code' => $booking_code,
                'booking_id'   => $booking_id,
            ]);
        } else {
            echo json_encode(['ok'=>false,'message'=>'Could not create payment order. Please try pay-at-hotel.']);
        }
    } else {
        // Pay at hotel
        $pdo->prepare("UPDATE bookings SET status='confirmed' WHERE id=?")->execute([$booking_id]);
        echo json_encode(['ok'=>true,'payment'=>'hotel','booking_code'=>$booking_code,'booking_id'=>$booking_id]);
    }
} catch (Throwable $e) {
    echo json_encode(['ok'=>false,'message'=>'Booking failed. Please try again. Error: '.$e->getMessage()]);
}
