<?php

session_start();

include "db.php";

// Check if doctor is logged in
if (!isset($_SESSION["doctor_id"])) {

    header("Location: doctor_login.php");
    exit();

}

$doctor_id = $_SESSION["doctor_id"];

$message = "";

// Get patients who have appointments with this doctor
$sql = "SELECT DISTINCT patients.id, patients.name
        FROM patients
        JOIN appointments
        ON patients.id = appointments.patient_id
        WHERE appointments.doctor_id = '$doctor_id'";

$patients = mysqli_query($conn, $sql);


// Save medical record
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $patient_id = $_POST["patient_id"];
    $diagnosis = $_POST["diagnosis"];
    $medicines = $_POST["medicines"];

    $record_date = date("Y-m-d");

    $sql = "INSERT INTO medical_records
            (patient_id, doctor_id, diagnosis, medicines, record_date)
            VALUES
            ('$patient_id', '$doctor_id', '$diagnosis',
            '$medicines', '$record_date')";

    if (mysqli_query($conn, $sql)) {

        $message = "Medical record added successfully.";

    } else {

        $message = "Failed to add medical record.";

    }

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Medical Record</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Add Medical Record</h1>

    <form method="POST">

        <label>Select Patient</label>

        <select name="patient_id" required>

            <option value="">
                Select Patient
            </option>

            <?php

            while ($patient = mysqli_fetch_assoc($patients)) {

            ?>

                <option value="<?php echo $patient["id"]; ?>">

                    <?php echo $patient["name"]; ?>

                </option>

            <?php

            }

            ?>

        </select>


        <label>Diagnosis</label>

        <textarea
            name="diagnosis"
            rows="4"
            required
        ></textarea>


        <label>Prescription / Medicines</label>

        <textarea
            name="medicines"
            rows="6"
            placeholder="Type medicines and instructions here..."
            required
        ></textarea>


        <button type="submit">

            Save Medical Record

        </button>

    </form>

    <p>

        <?php echo $message; ?>

    </p>

    <p>

        <a href="doctor_dashboard.php">
            Back to Dashboard
        </a>

    </p>

</div>

</body>

</html>