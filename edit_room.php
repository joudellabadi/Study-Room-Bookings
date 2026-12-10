<?php
require_once 'config.php';

$message = '';

$roomID = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Update room
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $roomID = (int)$_POST['roomID'];
    $roomName = trim($_POST['roomName']);
    $capacity = (int)$_POST['capacity'];
    $location = trim($_POST['location']);
    $equipment = trim($_POST['equipment']);
    $status = $_POST['status'];

    if ($roomID <= 0 || $roomName == '' || $capacity <= 0 || $location == '') {

        $message = "Please enter valid room information.";

    } else {

        $sql = "UPDATE Rooms
                SET RoomName = ?,
                    Capacity = ?,
                    Location = ?,
                    Equipment = ?,
                    Status = ?
                WHERE RoomID = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sisssi",
            $roomName,
            $capacity,
            $location,
            $equipment,
            $status,
            $roomID
        );

        if ($stmt->execute()) {
            header("Location: Study%20Rooms.php");
            exit();
        } else {
            $message = "Error updating room.";
        }
    }
}

// Get existing room information
$stmt = $conn->prepare(
    "SELECT * FROM Rooms WHERE RoomID = ?"
);

$stmt->bind_param("i", $roomID);
$stmt->execute();

$result = $stmt->get_result();
$room = $result->fetch_assoc();

require_once 'includes/header.php';
?>

<h2>Edit Study Room</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<?php if ($room) { ?>

<form method="POST">

    <input type="hidden" name="roomID"
           value="<?php echo $room['RoomID']; ?>">

    <label>Room Name:</label>
    <input type="text" name="roomName"
           value="<?php echo htmlspecialchars($room['RoomName']); ?>"
           required>

    <br><br>

    <label>Capacity:</label>
    <input type="number" name="capacity" min="1"
           value="<?php echo $room['Capacity']; ?>"
           required>

    <br><br>

    <label>Location:</label>
    <input type="text" name="location"
           value="<?php echo htmlspecialchars($room['Location']); ?>"
           required>

    <br><br>

    <label>Equipment:</label>
    <input type="text" name="equipment"
           value="<?php echo htmlspecialchars($room['Equipment']); ?>">

    <br><br>

    <label>Status:</label>
    <select name="status">
        <option value="Available"
            <?php if ($room['Status'] == 'Available') echo 'selected'; ?>>
            Available
        </option>

        <option value="Unavailable"
            <?php if ($room['Status'] == 'Unavailable') echo 'selected'; ?>>
            Unavailable
        </option>
    </select>

    <br><br>

    <button type="submit">Update Room</button>

</form>

<?php } else { ?>

    <p>Room not found.</p>

<?php } ?>

<?php
require_once 'includes/footer.php';
?>
