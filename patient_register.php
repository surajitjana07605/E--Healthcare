<?php

include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $phone = $_POST["phone"];

    // Check if email already exists
    $check = mysqli_query(
        $conn,
        "SELECT * FROM patients WHERE email='$email'"
    );

    if (mysqli_num_rows($check) > 0) {

        $message = "Email already registered.";

    } else {

        $sql = "INSERT INTO patients (name, email, password, phone)
                VALUES ('$name', '$email', '$password', '$phone')";

        if (mysqli_query($conn, $sql)) {

            $message = "Registration successful! You can now login.";

        } else {

            $message = "Registration failed.";

        }
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Patient Registration</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Patient Registration</h1>

    <form method="POST">

        <label>Name</label>

        <input type="text" name="name" required>


        <label>Email</label>

        <input type="email" name="email" required>


        <label>Password</label>

        <input type="password" name="password" required>


        <label>Phone Number</label>

        <input type="text" name="phone" required>


        <button type="submit">
            Register
        </button>

    </form>

    <p><?php echo $message; ?></p>

    <p>
        Already registered?
        <a href="patient_login.php">Login here</a>
    </p>

    <p>
        <a href="index.php">Back to Home</a>
    </p>

</div>

</body>

</html>