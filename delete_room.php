<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $roomID = isset($_POST['roomID'])
        ? (int)$_POST['roomID']
        : 0;

    if ($roomID > 0) {

        $stmt = $conn->prepare(
            "DELETE FROM Rooms WHERE RoomID = ?"
        );

        $stmt->bind_param("i", $roomID);

        if ($stmt->execute()) {
            header("Location: Study%20Rooms.php");
            exit();
        } else {
            echo "Error deleting room.";
        }

    } else {
        echo "Invalid room ID.";
    }

} else {
    echo "Invalid request.";
}
?>
