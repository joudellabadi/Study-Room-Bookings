<?php

require_once "includes/session.php";

setMessage("Session is working!");

echo "Logged in: ";

echo isLoggedIn() ? "Yes" : "No";

echo "<br>";

displayMessage();

?>
