<?php

// Start the session 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if a user is logged in
function isLoggedIn() {
    return isset($_SESSION['UserID']);
}

// Save a message in the session
function setMessage($message) {
    $_SESSION['message'] = $message;
}

// Display the saved message
function displayMessage() {

    if (isset($_SESSION['message'])) {

        echo '<p class="message">'
            . htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8')
            . '</p>';

        // Remove message after displaying it
        unset($_SESSION['message']);
    }
}

// Log out the user
function logoutUser() {

    $_SESSION = [];

    session_destroy();
}

?>
