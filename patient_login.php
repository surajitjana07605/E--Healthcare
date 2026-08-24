<?php

session_start();

include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM patients 
            WHERE email='$email' 
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $patient = mysqli_fetch_assoc($result);

        $_SESSION["patient_id"] = $patient["id"];
        $_SESSION["patient_name"] = $patient["name"];

        header("Location: patient_dashboard.php");
        exit();

    } else {

        $message = "Invalid email or password.";

    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Patient Login</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Patient Login</h1>

    <form method="POST">

        <label>Email</label>

        <input type="email" name="email" required>


        <label>Password</label>

        <input type="password" name="password" required>


        <button type="submit">
            Login
        </button>

    </form>

    <p><?php echo $message; ?></p>

    <p>
        New patient?
        <a href="patient_register.php">Register here</a>
    </p>

    <p>
        <a href="index.php">Back to Home</a>
    </p>

</div>

</body>

</html>