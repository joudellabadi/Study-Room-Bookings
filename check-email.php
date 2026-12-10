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

try {
    $stmt = $pdo->prepare('SELECT UserID FROM Users WHERE Email = :Email LIMIT 1');
    $stmt->execute([':Email' => $email]);
    $exists = (bool) $stmt->fetchColumn();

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
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'available' => false,
        'message' => 'Unable to verify email right now.'
    ]);
}
