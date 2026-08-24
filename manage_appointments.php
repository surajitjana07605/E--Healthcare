<?php

session_start();

include "db.php";

// Check if admin is logged in
if (!isset($_SESSION["admin_id"])) {

    header("Location: admin_login.php");
    exit();

}

// Get all appointments with patient and doctor details
$sql = "SELECT appointments.*, 
        patients.name AS patient_name,
        doctors.name AS doctor_name,
        doctors.specialization
        FROM appointments

        JOIN patients 
        ON appointments.patient_id = patients.id

        JOIN doctors 
        ON appointments.doctor_id = doctors.id

        ORDER BY appointments.appointment_date DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Appointments</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>All Appointments</h1>

    <?php

    if (mysqli_num_rows($result) > 0) {

    ?>

        <table>

            <tr>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Date</th>
                <th>Status</th>
            </tr>

            <?php

            while ($appointment = mysqli_fetch_assoc($result)) {

            ?>

                <tr>

                    <td>
                        <?php echo $appointment["patient_name"]; ?>
                    </td>

                    <td>
                        <?php echo $appointment["doctor_name"]; ?>
                    </td>

                    <td>
                        <?php echo $appointment["specialization"]; ?>
                    </td>

                    <td>
                        <?php echo $appointment["appointment_date"]; ?>
                    </td>

                    <td>
                        <?php echo $appointment["status"]; ?>
                    </td>

                </tr>

            <?php

            }

            ?>

        </table>

    <?php

    } else {

        echo "<p>No appointments found.</p>";

    }

    ?>

    <p>

        <a href="admin_dashboard.php">
            Back to Dashboard
        </a>

    </p>

</div>

</body>

</html>