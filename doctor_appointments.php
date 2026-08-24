<?php

session_start();

include "db.php";

// Check if doctor is logged in
if (!isset($_SESSION["doctor_id"])) {

    header("Location: doctor_login.php");
    exit();

}

$doctor_id = $_SESSION["doctor_id"];


// Update appointment status
if (isset($_POST["appointment_id"])) {

    $appointment_id = $_POST["appointment_id"];
    $status = $_POST["status"];

    $update_sql = "UPDATE appointments 
                   SET status='$status'
                   WHERE id='$appointment_id'
                   AND doctor_id='$doctor_id'";

    mysqli_query($conn, $update_sql);

}


// Get appointments of the logged-in doctor
$sql = "SELECT appointments.*, 
        patients.name AS patient_name,
        patients.email,
        patients.phone

        FROM appointments

        JOIN patients 
        ON appointments.patient_id = patients.id

        WHERE appointments.doctor_id = '$doctor_id'

        ORDER BY appointments.appointment_date DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Doctor Appointments</title>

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
                <th>Patient Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Status</th>
                <th>Update</th>
            </tr>

            <?php

            while ($appointment = mysqli_fetch_assoc($result)) {

            ?>

                <tr>

                    <td>
                        <?php echo $appointment["patient_name"]; ?>
                    </td>

                    <td>
                        <?php echo $appointment["email"]; ?>
                    </td>

                    <td>
                        <?php echo $appointment["phone"]; ?>
                    </td>

                    <td>
                        <?php echo $appointment["appointment_date"]; ?>
                    </td>

                    <td>
                        <?php echo $appointment["status"]; ?>
                    </td>

                    <td>

                        <form method="POST">

                            <input
                                type="hidden"
                                name="appointment_id"
                                value="<?php echo $appointment["id"]; ?>"
                            >

                            <select name="status">

                                <option value="Pending"
                                    <?php
                                    if ($appointment["status"] == "Pending") {
                                        echo "selected";
                                    }
                                    ?>
                                >
                                    Pending
                                </option>

                                <option value="Finished"
                                    <?php
                                    if ($appointment["status"] == "Finished") {
                                        echo "selected";
                                    }
                                    ?>
                                >
                                    Finished
                                </option>

                            </select>

                            <button type="submit">
                                Update
                            </button>

                        </form>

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
        <a href="doctor_dashboard.php">
            Back to Dashboard
        </a>
    </p>

</div>

</body>

</html>