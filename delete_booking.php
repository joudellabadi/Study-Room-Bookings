<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/session.php';

// Check if user is logged in
if (!isLoggedIn()) {
    setMessage('Please log in first.');
    header('Location: login.php');
    exit;
}

// Allow POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mybookings.php');
    exit;
}

// Get booking ID
$bookingID = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);

if (!$bookingID) {
    setMessage('Invalid booking ID.');
    header('Location: mybookings.php');
    exit;
}

// Get logged-in user ID
$userID = (int) $_SESSION['UserID'];

// Cancel booking
$sql = "UPDATE Bookings
        SET Status = 'Cancelled'
        WHERE BookingID = ? AND UserID = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $bookingID, $userID);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    setMessage('Booking cancelled successfully.');
} else {
    setMessage('Booking could not be cancelled.');
}

$stmt->close();

header('Location: mybookings.php');
exit;
?>
