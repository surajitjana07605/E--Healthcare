<?php

session_start();

include "db.php";

// Check if patient is logged in
if (!isset($_SESSION["patient_id"])) {

    header("Location: patient_login.php");
    exit();

}

$patient_id = $_SESSION["patient_id"];

// Get appointments of the logged-in patient
$sql = "SELECT appointments.*, doctors.name AS doctor_name, doctors.specialization
        FROM appointments
        JOIN doctors ON appointments.doctor_id = doctors.id
        WHERE appointments.patient_id = '$patient_id'
        ORDER BY appointments.appointment_date DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>My Appointments</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>My Appointments</h1>

    <?php

    if (mysqli_num_rows($result) > 0) {

    ?>

        <table>

            <tr>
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

        <a href="patient_dashboard.php">
            Back to Dashboard
        </a>

    </p>

</div>

</body>

</html>