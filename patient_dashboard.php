<?php

session_start();

if (!isset($_SESSION["patient_id"])) {

    header("Location: patient_login.php");
    exit();

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Patient Dashboard</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Patient Dashboard</h1>

    <h3>
        Welcome, <?php echo $_SESSION["patient_name"]; ?>
    </h3>

    <div class="menu">

        <a href="book_appointment.php">
            Book Appointment
        </a>

        <a href="my_appointments.php">
            My Appointments
        </a>

        <a href="medical_records.php">
            View Medical Records
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>

</body>

</html>