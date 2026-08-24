<?php

session_start();

include "db.php";

// Check if doctor is logged in
if (!isset($_SESSION["doctor_id"])) {

    header("Location: doctor_login.php");
    exit();

}

$doctor_id = $_SESSION["doctor_id"];

// Get patients who have appointments with this doctor
$sql = "SELECT DISTINCT patients.*
        FROM patients
        JOIN appointments
        ON patients.id = appointments.patient_id
        WHERE appointments.doctor_id = '$doctor_id'";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Patient Details</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Patient Details</h1>

    <?php

    if (mysqli_num_rows($result) > 0) {

    ?>

        <table>

            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
            </tr>

            <?php

            while ($patient = mysqli_fetch_assoc($result)) {

            ?>

                <tr>

                    <td>
                        <?php echo $patient["name"]; ?>
                    </td>

                    <td>
                        <?php echo $patient["email"]; ?>
                    </td>

                    <td>
                        <?php echo $patient["phone"]; ?>
                    </td>

                </tr>

            <?php

            }

            ?>

        </table>

    <?php

    } else {

        echo "<p>No patients found.</p>";

    }

    ?>

    <p>

        <a href="doctor_dashboard.php">
            Back to Dashboard
        </a>

    </p>

</div>

</body>

</html>