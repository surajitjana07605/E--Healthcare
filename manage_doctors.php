<?php

session_start();

include "db.php";

// Check if admin is logged in
if (!isset($_SESSION["admin_id"])) {

    header("Location: admin_login.php");
    exit();

}

$message = "";

// Add doctor
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $specialization = $_POST["specialization"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Check if email already exists
    $check = mysqli_query(
        $conn,
        "SELECT * FROM doctors WHERE email='$email'"
    );

    if (mysqli_num_rows($check) > 0) {

        $message = "Doctor email already exists.";

    } else {

        $sql = "INSERT INTO doctors
                (name, specialization, email, password)
                VALUES
                ('$name', '$specialization', '$email', '$password')";

        if (mysqli_query($conn, $sql)) {

            $message = "Doctor added successfully.";

        } else {

            $message = "Failed to add doctor.";

        }

    }

}

// Get all doctors
$sql = "SELECT * FROM doctors";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Doctors</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Add Doctor</h1>

    <form method="POST">

        <label>Doctor Name</label>

        <input
            type="text"
            name="name"
            required
        >


        <label>Specialization</label>

        <input
            type="text"
            name="specialization"
            placeholder="Example: Cardiologist"
            required
        >


        <label>Email</label>

        <input
            type="email"
            name="email"
            required
        >


        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >


        <button type="submit">
            Add Doctor
        </button>

    </form>

    <p>
        <?php echo $message; ?>
    </p>


    <h2>Available Doctors</h2>

    <?php

    if (mysqli_num_rows($result) > 0) {

    ?>

        <table>

            <tr>

                <th>Name</th>
                <th>Specialization</th>
                <th>Email</th>

            </tr>

            <?php

            while ($doctor = mysqli_fetch_assoc($result)) {

            ?>

                <tr>

                    <td>
                        <?php echo $doctor["name"]; ?>
                    </td>

                    <td>
                        <?php echo $doctor["specialization"]; ?>
                    </td>

                    <td>
                        <?php echo $doctor["email"]; ?>
                    </td>

                </tr>

            <?php

            }

            ?>

        </table>

    <?php

    } else {

        echo "<p>No doctors added yet.</p>";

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