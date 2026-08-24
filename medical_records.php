<?php

session_start();

include "db.php";

// Check if patient is logged in
if (!isset($_SESSION["patient_id"])) {

    header("Location: patient_login.php");
    exit();

}

$patient_id = $_SESSION["patient_id"];

// Get medical records of the logged-in patient
$sql = "SELECT medical_records.*, doctors.name AS doctor_name
        FROM medical_records
        JOIN doctors ON medical_records.doctor_id = doctors.id
        WHERE medical_records.patient_id = '$patient_id'
        ORDER BY medical_records.record_date DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Medical Records</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>My Medical Records</h1>

    <?php

    if (mysqli_num_rows($result) > 0) {

    ?>

        <table>

            <tr>
                <th>Doctor</th>
                <th>Diagnosis</th>
                <th>Medicines</th>
                <th>Date</th>
            </tr>

            <?php

            while ($record = mysqli_fetch_assoc($result)) {

            ?>

                <tr>

                    <td>
                        <?php echo $record["doctor_name"]; ?>
                    </td>

                    <td>
                        <?php echo $record["diagnosis"]; ?>
                    </td>

                    <td>
                        <?php echo $record["medicines"]; ?>
                    </td>

                    <td>
                        <?php echo $record["record_date"]; ?>
                    </td>

                </tr>

            <?php

            }

            ?>

        </table>

    <?php

    } else {

        echo "<p>No medical records found.</p>";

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