<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

$email = trim($_POST['Email'] ?? $_POST['email'] ?? $_GET['Email'] ?? $_GET['email'] ?? '');

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'available' => false,
        'message' => 'Please enter a valid email address.'
    ]);
    exit;
}

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        'available' => false,
        'message' => 'Database connection failed.'
    ]);
    exit;
}

$stmt = $conn->prepare('SELECT UserID FROM Users WHERE Email = ? LIMIT 1');
if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        'available' => false,
        'message' => 'Unable to verify email right now.'
    ]);
    exit;
}

$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
$exists = $stmt->num_rows > 0;
$stmt->close();

if ($exists) {
    echo json_encode([
        'available' => false,
        'message' => 'This email is already registered.'
    ]);
} else {
    echo json_encode([
        'available' => true,
        'message' => 'Email is available.'
    ]);
}
