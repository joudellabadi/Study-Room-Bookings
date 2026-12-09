<?php
// Connect to the database
require_once __DIR__ . "/config.php";

// Get total number of rooms
$totalResult = $conn->query(
    "SELECT COUNT(*) AS total FROM Rooms"
);

$totalRooms = 0;

if ($totalResult) {
    $totalRooms = $totalResult->fetch_assoc()['total'];
}

// Get number of available rooms
$availableResult = $conn->query(
    "SELECT COUNT(*) AS available
     FROM Rooms
     WHERE Status = 'Available'"
);

$availableRooms = 0;

if ($availableResult) {
    $availableRooms = $availableResult->fetch_assoc()['available'];
}

// Get the number of different locations
$locationResult = $conn->query(
    "SELECT COUNT(DISTINCT Location) AS locations
     FROM Rooms"
);

$totalLocations = 0;

if ($locationResult) {
    $totalLocations = $locationResult->fetch_assoc()['locations'];
}

// Get minimum and maximum room capacities
$capacityResult = $conn->query(
    "SELECT MIN(Capacity) AS min_capacity,
            MAX(Capacity) AS max_capacity
     FROM Rooms"
);

$minCapacity = 0;
$maxCapacity = 0;

if ($capacityResult) {
    $capacityData = $capacityResult->fetch_assoc();
    $minCapacity = $capacityData['min_capacity'] ?? 0;
    $maxCapacity = $capacityData['max_capacity'] ?? 0;
}

// Include shared header
require_once __DIR__ . "/includes/header.php";
?>

<!-- Hero Section -->
<section class="hero">

    <h2>Find Your Perfect Study Space</h2>

    <p>
        Find and reserve study rooms easily and efficiently.
        Choose a room that suits your study needs and schedule.
    </p>

    <a href="booking.php">Book a Room</a>

</section>


<!-- How It Works Section -->
<section class="how-it-works">

    <h2>How It Works</h2>

    <div class="step">

        <h3>1. Find a Room</h3>

        <p>
            Browse the available study rooms and find one that suits your needs.
        </p>

        <button class="info-button" onclick="showInfo(1)">
            More Information
        </button>

        <p id="info1" class="extra-info">
            You can explore different study rooms and compare
            their capacities, locations, and facilities before
            choosing a suitable room.
        </p>

    </div>

    <div class="step">

        <h3>2. Choose a Time</h3>

        <p>
            Select a suitable date and time for your study session.
        </p>

        <button class="info-button" onclick="showInfo(2)">
            More Information
        </button>

        <p id="info2" class="extra-info">
            Select your preferred booking date, starting time,
            and ending time to organize your study session.
        </p>

    </div>

    <div class="step">

        <h3>3. Confirm Your Booking</h3>

        <p>
            Confirm your reservation and your study room is ready for you.
        </p>

        <button class="info-button" onclick="showInfo(3)">
            More Information
        </button>

        <p id="info3" class="extra-info">
            Review your booking details and submit your
            reservation to complete the booking process.
        </p>

    </div>

</section>


<!-- Quick Room Information Section -->
<section class="room-info">

    <h2>Quick Room Information</h2>

    <div class="info-box">

        <h3>Total Study Rooms</h3>

        <p>
            <?php echo htmlspecialchars((string)$totalRooms); ?>
            rooms registered in the system.
        </p>

    </div>

    <div class="info-box">

        <h3>Available Rooms</h3>

        <p>
            <?php echo htmlspecialchars((string)$availableRooms); ?>
            rooms currently marked as available.
        </p>

    </div>

    <div class="info-box">

        <h3>Room Capacities</h3>

        <p>
            Room capacities range from
            <?php echo htmlspecialchars((string)$minCapacity); ?>
            to
            <?php echo htmlspecialchars((string)$maxCapacity); ?>
            students.
        </p>

    </div>

    <div class="info-box">

        <h3>Buildings & Locations</h3>

        <p>
            Study rooms are located in
            <?php echo htmlspecialchars((string)$totalLocations); ?>
            different locations.
        </p>

    </div>

</section>


<!-- Why Use Our System Section -->
<section class="benefits">

    <h2>Why Use Our System?</h2>

    <div class="benefit-box">

        <h3>Easy Booking</h3>

        <p>
            Reserve a study room quickly through a simple booking process.
        </p>

    </div>

    <div class="benefit-box">

        <h3>Real-Time Availability</h3>

        <p>
            Check room availability to help you find a suitable study space.
        </p>

    </div>

    <div class="benefit-box">

        <h3>Convenient Scheduling</h3>

        <p>
            Choose a date and time that fits your study schedule.
        </p>

    </div>

</section>


<!-- Home Page JavaScript -->
<script src="home.js"></script>

<?php
// Include shared footer
require_once __DIR__ . "/includes/footer.php";
?>
