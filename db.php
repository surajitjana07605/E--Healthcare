<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "ehealthcare"
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>