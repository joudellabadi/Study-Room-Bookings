<?php
require_once "config.php";
require_once "includes/session.php";

date_default_timezone_set("Asia/Riyadh");

function checkAvailability($conn, $room, $date, $start, $end, $students) {

    // Validate room
    if ($room === false || $room < 1) {
        return "Please select a valid room.";
    }

    // Validate date
    $validDate = DateTime::createFromFormat("!Y-m-d", $date);

    if (!$validDate || $validDate->format("Y-m-d") != $date
        || $date < date("Y-m-d")) {

        return "Please select a valid date.";
    }

    // Validate time
    if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $start)
        || !preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/', $end)) {

        return "Please enter valid start and end times.";
    }

    if ($end <= $start) {
        return "End time must be after start time.";
    }

    // Validate number of students
    if ($students === false || $students < 1 || $students > 10) {

        return "Number of students must be between 1 and 10.";
    }

    // Capacity check
    $stmt = $conn->prepare("SELECT Capacity FROM Rooms
                            WHERE RoomID = ?
                            AND Status = 'Available'");

    $stmt->bind_param("i", $room);
    $stmt->execute();

    $roomData = $stmt->get_result()->fetch_assoc();

    if (!$roomData) {
        return "Room is not available.";
    }

    if ($students > $roomData['Capacity']) {

        return "Number of students exceeds room capacity.";
    }

    // Overlap check
    $stmt = $conn->prepare("SELECT BookingID FROM Bookings
                            WHERE RoomID = ?
                            AND BookingDate = ?
                            AND Status != 'Cancelled'
                            AND StartTime < ?
                            AND EndTime > ?");

    $stmt->bind_param("isss", $room, $date, $end, $start);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        return "Room is already booked at this time.";
    }

    return "Available";
}

// Receive GET request from JavaScript
if (basename($_SERVER['SCRIPT_FILENAME']) == "check_availability.php") {

    header("Content-Type: text/plain; charset=UTF-8");

    if (!isLoggedIn()) {
        echo "Please log in first.";
        exit();
    }

    $room = filter_var($_GET['room'] ?? "", FILTER_VALIDATE_INT);
    $date = trim($_GET['date'] ?? "");
    $start = trim($_GET['start'] ?? "");
    $end = trim($_GET['end'] ?? "");
    $students = filter_var($_GET['students'] ?? "", FILTER_VALIDATE_INT);

    echo checkAvailability($conn, $room, $date, $start, $end, $students);

    exit();
}
?>
