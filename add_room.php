<?php
require_once 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $roomName = trim($_POST['roomName']);
    $capacity = (int) $_POST['capacity'];
    $location = trim($_POST['location']);
    $equipment = trim($_POST['equipment']);
    $status = $_POST['status'];

    if ($roomName == '' || $capacity <= 0 || $location == '') {

        $message = "Please enter valid room information.";

    } else {

        $sql = "INSERT INTO Rooms
                (RoomName, Capacity, Location, Equipment, Status)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sisss",
            $roomName,
            $capacity,
            $location,
            $equipment,
            $status
        );

        if ($stmt->execute()) {
            header("Location: Study%20Rooms.php");
            exit();
        } else {
            $message = "Error adding room.";
        }
    }
}

require_once 'includes/header.php';
?>

<h2>Add New Study Room</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Room Name:</label>
    <input type="text" name="roomName" required>

    <br><br>

    <label>Capacity:</label>
    <input type="number" name="capacity" min="1" required>

    <br><br>

    <label>Location:</label>
    <input type="text" name="location" required>

    <br><br>

    <label>Equipment:</label>
    <input type="text" name="equipment">

    <br><br>

    <label>Status:</label>
    <select name="status">
        <option value="Available">Available</option>
        <option value="Unavailable">Unavailable</option>
    </select>

    <br><br>

    <button type="submit">Add Room</button>

</form>

<?php
require_once 'includes/footer.php';
?>
