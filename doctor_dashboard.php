<?php

session_start();

// Check if doctor is logged in
if (!isset($_SESSION["doctor_id"])) {

    header("Location: doctor_login.php");
    exit();

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Doctor Dashboard</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Doctor Dashboard</h1>

    <h3>
        Welcome, <?php echo $_SESSION["doctor_name"]; ?>
    </h3>

    <div class="menu">

        <a href="doctor_appointments.php">
            View Appointments
        </a>

        <a href="doctor_patients.php">
            View Patient Details
        </a>

        <a href="add_medical_record.php">
            Add Diagnosis and Prescription
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>

</body>

</html>