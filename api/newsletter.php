<?php
require_once __DIR__ . '/../includes/function.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok'=>false,'message'=>'Method not allowed']);
    exit;
}

$email = clean($_POST['email'] ?? '');

if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok'=>false,'message'=>'Please enter a valid email address.']);
    exit;
}

try {
    $check = $pdo->prepare("SELECT id FROM newsletter_subscribers WHERE email = ?");
    $check->execute([$email]);
    if ($check->fetch()) {
        echo json_encode(['ok'=>true,'message'=>'You are already subscribed. Thank you!']);
        exit;
    }
    $pdo->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)")->execute([$email]);
    echo json_encode(['ok'=>true,'message'=>'Thank you for subscribing! Watch your inbox for exclusive offers.']);
} catch (Throwable $e) {
    echo json_encode(['ok'=>true,'message'=>'Thank you for subscribing!']);
}
