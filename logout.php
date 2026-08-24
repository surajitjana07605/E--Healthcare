<?php

session_start();

// Remove all session variables
session_unset();

// Destroy the session
session_destroy();

// Go back to homepage
header("Location: index.php");

exit();

?>