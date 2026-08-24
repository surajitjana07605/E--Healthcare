<?php

session_start();

include "db.php";

if (!isset($_SESSION["patient_id"])) {

    header("Location: patient_login.php");
    exit();

}

$message = "";

// Get all doctors from database
$doctor_sql = "SELECT * FROM doctors";
$doctors = mysqli_query($conn, $doctor_sql);


// When appointment form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $patient_id = $_SESSION["patient_id"];
    $doctor_id = $_POST["doctor_id"];
    $appointment_date = $_POST["appointment_date"];

    $sql = "INSERT INTO appointments 
            (patient_id, doctor_id, appointment_date, status)
            VALUES 
            ('$patient_id', '$doctor_id', '$appointment_date', 'Pending')";

    if (mysqli_query($conn, $sql)) {

        $message = "Appointment booked successfully!";

    } else {

        $message = "Appointment booking failed.";

    }

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Book Appointment</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Book Appointment</h1>

    <form method="POST">

        <label>Select Doctor</label>

        <select name="doctor_id" required>

            <option value="">
                Select a Doctor
            </option>

            <?php

            while ($doctor = mysqli_fetch_assoc($doctors)) {

                echo "<option value='" . $doctor["id"] . "'>";

                echo $doctor["name"] . " - " . $doctor["specialization"];

                echo "</option>";

            }

            ?>

        </select>


        <label>Appointment Date</label>

        <input 
            type="date" 
            name="appointment_date" 
            required
        >


        <button type="submit">
            Book Appointment
        </button>

    </form>


    <p><?php echo $message; ?></p>


    <p>

        <a href="patient_dashboard.php">
            Back to Dashboard
        </a>

    </p>

</div>

</body>

</html>