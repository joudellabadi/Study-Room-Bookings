<?php
// Start the session and load session functions
require_once __DIR__ . '/session.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Study Room Booking System</title>

    <link rel="stylesheet" href="Style.css">
</head>

<body>

    <!-- Website Header -->
    <header>
        <img src="KFU Logo.png" alt="University Logo">

        <h1>Study Room Booking System</h1>
    </header>

    <!-- Navigation Bar -->
    <nav>
        <a href="index.php">Home</a>
        <a href="Study%20Rooms.php">Study Rooms</a>
        <a href="booking.php">Book a Room</a>
        <a href="mybookings.php">My Bookings</a>
        <a href="login.php">Login</a>
        <a href="signup.php">Sign Up</a>
        <a href="logout.php">Logout</a>
    </nav>

    <main>

        <?php displayMessage(); ?>
