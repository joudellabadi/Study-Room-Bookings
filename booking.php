<?php
require_once "config.php";
require_once "includes/session.php";
require_once "check_availability.php";

if (!isLoggedIn()) {
    setMessage("Please log in first.");
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['UserID'];

$stmt = $conn->prepare("SELECT FullName, StudentID FROM Users WHERE UserID = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    logoutUser();
    header("Location: login.php");
    exit();
}

$message = "";

// Save booking
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $user['FullName'];
    $studentId = $user['StudentID'];

    $room = filter_var($_POST['room'] ?? "", FILTER_VALIDATE_INT);
    $date = trim($_POST['date'] ?? "");
    $start = trim($_POST['start-time'] ?? "");
    $end = trim($_POST['end-time'] ?? "");
    $students = filter_var($_POST['students'] ?? "", FILTER_VALIDATE_INT);

    $result = checkAvailability($conn, $room, $date, $start, $end, $students);

    if ($result != "Available") {

        $message = $result;

    } else {

        $stmt = $conn->prepare("INSERT INTO Bookings
        (UserID, StudentName, StudentID, RoomID, BookingDate,
        StartTime, EndTime, NumberOfStudents, Status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Confirmed')");

        $stmt->bind_param("ississsi", $userId, $name,
        $studentId, $room, $date, $start, $end, $students);

        if ($stmt->execute()) {

            setMessage("Booking successful!");
            header("Location: mybookings.php");
            exit();

        } else {

            $message = "Booking failed.";
        }
    }
}

// Get rooms from database
$rooms = $conn->query("SELECT RoomID, RoomName, Capacity
                      FROM Rooms
                      WHERE Status = 'Available'");

require_once "includes/header.php";
?>

<section class="booking">

    <h2>Book a Study Room</h2>

    <form id="bookingForm" action="booking.php"
          method="POST" novalidate>

        <label for="name">Student Name:</label>

        <input type="text" id="name" name="name"
        value="<?php echo htmlspecialchars($user['FullName']); ?>"
        readonly><br>

        <label for="student-id">Student ID:</label>

        <input type="text" id="student-id" name="student-id"
        value="<?php echo htmlspecialchars($user['StudentID']); ?>"
        readonly><br>

        <label for="room">Select Room:</label>

        <select id="room" name="room" required>

            <option value="">Select a Room</option>

            <?php while ($row = $rooms->fetch_assoc()) { ?>

                <option value="<?php echo $row['RoomID']; ?>">

                    <?php echo htmlspecialchars($row['RoomName']); ?>
                    (Capacity: <?php echo $row['Capacity']; ?>)

                </option>

            <?php } ?>

        </select><br>

        <label for="date">Booking Date:</label>

        <input type="date" id="date" name="date" required><br>

        <label for="start-time">Start Time:</label>

        <input type="time" id="start-time"
               name="start-time" required><br>

        <label for="end-time">End Time:</label>

        <input type="time" id="end-time"
               name="end-time" required><br>

        <label for="students">Number of Students:</label>

        <input type="number" id="students" name="students"
               min="1" max="10" required><br>

        <p id="form-message" style="color:red;">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <button type="submit">Book Room</button>
        <button type="reset">Reset</button>

    </form>

</section>

<script src="booking.js"></script>

<?php
require_once "includes/footer.php";
?>
