<?php
require_once 'config.php';

// Get search and filter values
$search = $_GET['search'] ?? '';
$capacity = $_GET['capacity'] ?? '';

// Get rooms from database
$sql = "SELECT * FROM Rooms WHERE 1=1";

if ($search != '') {
    $sql .= " AND (RoomName LIKE ? OR Location LIKE ?)";
}

if ($capacity != '') {
    $sql .= " AND Capacity = ?";
}

$stmt = $conn->prepare($sql);

if ($search != '' && $capacity != '') {
    $keyword = "%$search%";
    $stmt->bind_param("ssi", $keyword, $keyword, $capacity);
} elseif ($search != '') {
    $keyword = "%$search%";
    $stmt->bind_param("ss", $keyword, $keyword);
} elseif ($capacity != '') {
    $stmt->bind_param("i", $capacity);
}

$stmt->execute();
$result = $stmt->get_result();

require_once 'includes/header.php';
?>

<section class="rooms-section">

    <h2>Study Rooms</h2>

    <p>Explore all available study rooms.</p>

    <!-- Search and Filter -->
    <form method="GET" action="Study%20Rooms.php">

        <input
            type="text"
            name="search"
            placeholder="Search by room name or location"
            value="<?php echo htmlspecialchars($search); ?>"
        >

        <select name="capacity">
            <option value="">All Capacities</option>
            <option value="2">2 Students</option>
            <option value="4">4 Students</option>
            <option value="6">6 Students</option>
            <option value="8">8 Students</option>
            <option value="10">10 Students</option>
        </select>

        <button type="submit">Search</button>

    </form>

    <!-- Rooms Table -->
    <table class="rooms-table">

        <thead>
            <tr>
                <th>Room Name</th>
                <th>Location</th>
                <th>Capacity</th>
                <th>Equipment</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            <?php while ($room = $result->fetch_assoc()) { ?>

                <tr>
                    <td>
                        <?php echo htmlspecialchars($room['RoomName']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($room['Location']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($room['Capacity']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($room['Equipment']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($room['Status']); ?>
                    </td>
                </tr>

            <?php } ?>

            <?php if ($result->num_rows == 0) { ?>
                <tr>
                    <td colspan="5">No rooms found.</td>
                </tr>
            <?php } ?>

        </tbody>

    </table>

</section>

<?php
require_once 'includes/footer.php';
?>
