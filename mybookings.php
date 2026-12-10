<h2>My Bookings</h2>

<!-- Filter bookings by status -->
<form method="GET" action="mybookings.php">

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
                              onsubmit="return confirm('Are you sure you want to cancel this booking?');">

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

<h2>My Bookings</h2>

<!-- Filter bookings by status -->
<form method="GET" action="mybookings.php">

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
                              onsubmit="return confirm('Are you sure you want to cancel this booking?');">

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
