<?php

session_start();

include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM doctors 
            WHERE email='$email' 
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $doctor = mysqli_fetch_assoc($result);

        $_SESSION["doctor_id"] = $doctor["id"];
        $_SESSION["doctor_name"] = $doctor["name"];

        header("Location: doctor_dashboard.php");
        exit();

    } else {

        $message = "Invalid email or password.";

    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Doctor Login</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Doctor Login</h1>

    <form method="POST">

        <label>Email</label>

        <input type="email" name="email" required>


        <label>Password</label>

        <input type="password" name="password" required>


        <button type="submit">
            Login
        </button>

    </form>

    <p>
        <?php echo $message; ?>
    </p>

    <p>
        <a href="index.php">
            Back to Home
        </a>
    </p>

</div>

</body>

</html>