<?php
require_once __DIR__ . '/config.php';
require_once __DIR__. '/includes/session.php';

if (!isLoggedIn()) {
    setMessage('Please log in first.');
    header('Location: login.php');
    exit;
}

$userID = (int) $_SESSION['UserID'];

$bookingID = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$bookingID) {
    setMessage('Invalid booking ID.');
    header('Location: mybookings.php');
    exit;
}

$sql = "SELECT b.*, r.RoomName
        FROM Bookings b
        INNER JOIN Rooms r ON b.RoomID = r.RoomID
        WHERE b.BookingID = ? AND b.UserID = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $bookingID, $userID);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    setMessage('Booking not found.');
    header('Location: mybookings.php');
    exit;
}

$booking = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bookingDate = $_POST['booking_date'] ?? '';
    $startTime = $_POST['start_time'] ?? '';
    $endTime = $_POST['end_time'] ?? '';
    $students = filter_input(INPUT_POST, 'students', FILTER_VALIDATE_INT);

 if (empty($bookingDate) || empty($startTime) || empty($endTime) || $students === null || $students < 1)  {

        setMessage('Please enter valid booking details.');
    } elseif ($endTime <= $startTime) {
        setMessage('End time must be after start time.');
    } else {

        $sql = "UPDATE Bookings
                SET BookingDate = ?, StartTime = ?,
                    EndTime = ?, NumberOfStudents = ?
                WHERE BookingID = ? AND UserID = ?
                AND Status != 'Cancelled'";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssiii",
            $bookingDate,
            $startTime,
            $endTime,
            $students,
            $bookingID,
            $userID
        );

        if ($stmt->execute()) {
            setMessage('Booking updated successfully.');
            header('Location: mybookings.php');
            exit;
        } else {
            setMessage('Could not update booking.');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="form-section">
<h2>Edit Booking</h2>

<form method="POST">

    <label>Booking Date:</label>
    <input type="date" name="booking_date"
           value="<?php echo htmlspecialchars($booking['BookingDate']); ?>"
           required>

    <label>Start Time:</label>
    <input type="time" name="start_time"
           value="<?php echo htmlspecialchars($booking['StartTime']); ?>"
           required>

    <label>End Time:</label>
    <input type="time" name="end_time"
           value="<?php echo htmlspecialchars($booking['EndTime']); ?>"
           required>

    <label>Number of Students:</label>
    <input type="number" name="students"
           min="1"
           value="<?php echo (int) $booking['NumberOfStudents']; ?>"
           required>

    <button type="submit">Update Booking</button>

</form>
</section>
<a href="mybookings.php">Back to My Bookings</a>
<?php require_once __DIR__ . '/includes/footer.php'; ?>


