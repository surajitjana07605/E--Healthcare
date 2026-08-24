<?php

session_start();

if (!isset($_SESSION["admin_id"])) {

    header("Location: admin_login.php");
    exit();

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Admin Dashboard</h1>

    <h3>
        Welcome, <?php echo $_SESSION["admin_name"]; ?>
    </h3>

    <div class="menu">

        <a href="manage_doctors.php">
            Add and View Doctors
        </a>

        <a href="manage_appointments.php">
            View Appointments
        </a>

        <a href="logout.php">
            Logout
        </a>

    </div>

</div>

</body>

</html>