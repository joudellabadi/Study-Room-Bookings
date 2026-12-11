<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/session.php';


if (!isLoggedIn()) {
    setMessage('Please log in first.');
    header('Location: login.php');
    exit;
}

// Get logged-in user ID
$userID = (int) $_SESSION['UserID'];

// Get status filter
$statusFilter = $_GET['status'] ?? 'all';

$allowedStatuses = ['all', 'Confirmed', 'Pending', 'Cancelled'];

if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = 'all';
}

// Get bookings from database
if ($statusFilter === 'all') {

    $sql = "SELECT b.BookingID, r.RoomName,
                   b.BookingDate, b.StartTime, b.EndTime,
                   b.NumberOfStudents, b.Status
            FROM Bookings b
            INNER JOIN Rooms r ON b.RoomID = r.RoomID
            WHERE b.UserID = ?
            ORDER BY b.BookingDate DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userID);

} else {

    $sql = "SELECT b.BookingID, r.RoomName,
                   b.BookingDate, b.StartTime, b.EndTime,
                   b.NumberOfStudents, b.Status
            FROM Bookings b
            INNER JOIN Rooms r ON b.RoomID = r.RoomID
            WHERE b.UserID = ? AND b.Status = ?
            ORDER BY b.BookingDate DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $userID, $statusFilter);
}

$stmt->execute();
$result = $stmt->get_result();

// Include the shared header
require_once __DIR__ . "/includes/header.php";
?>

<section class="table-section">

<h2>My Bookings</h2>

<form method="GET" action="mybookings.php" class="filter-form">

    <label for="status">Filter by Status:</label>

    <select name="status" id="status">

        <option value="all"
            <?php if ($statusFilter === 'all') echo 'selected'; ?>>
            All Bookings
        </option>

        <option value="Confirmed"
            <?php if ($statusFilter === 'Confirmed') echo 'selected'; ?>>
            Confirmed
        </option>

        <option value="Pending"
            <?php if ($statusFilter === 'Pending') echo 'selected'; ?>>
            Pending
        </option>

        <option value="Cancelled"
            <?php if ($statusFilter === 'Cancelled') echo 'selected'; ?>>
            Cancelled
        </option>

    </select>

    <button type="submit">Filter</button>

</form>

<table>

    <tr>
        <th>Booking ID</th>
        <th>Study Room</th>
        <th>Date</th>
        <th>Start Time</th>
        <th>End Time</th>
        <th>Students</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>

        <?php while ($booking = $result->fetch_assoc()): ?>

            <tr>

                <td>
                    <?php echo (int) $booking['BookingID']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($booking['RoomName']); ?>
                </td>

                <td>
                    <?php echo date('d/m/Y', strtotime($booking['BookingDate'])); ?>
                </td>

                <td>
                    <?php echo date('h:i A', strtotime($booking['StartTime'])); ?>
                </td>

                <td>
                    <?php echo date('h:i A', strtotime($booking['EndTime'])); ?>
                </td>

                <td>
                    <?php echo (int) $booking['NumberOfStudents']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($booking['Status']); ?>
                </td>

                <td>

                    <?php if ($booking['Status'] !== 'Cancelled'): ?>

                        <a href="edit_booking.php?id=<?php echo (int) $booking['BookingID']; ?>">
                            Edit
                        </a>

                        <form method="POST" action="delete_booking.php"
                              onsubmit="return confirm('Cancel this booking?');">

                            <input type="hidden" name="booking_id"
                                   value="<?php echo (int) $booking['BookingID']; ?>">

                            <button type="submit">Cancel</button>

                        </form>

                    <?php endif; ?>

                </td>

            </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="8">No bookings found.</td>
        </tr>

    <?php endif; ?>

</table>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
