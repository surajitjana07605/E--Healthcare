<?php

session_start();

include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM admins
            WHERE username='$username'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $admin = mysqli_fetch_assoc($result);

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_name"] = $admin["username"];

        header("Location: admin_dashboard.php");
        exit();

    } else {

        $message = "Invalid username or password.";

    }

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Login</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

    <h1>Admin Login</h1>

    <form method="POST">

        <label>Username</label>

        <input type="text" name="username" required>


        <label>Password</label>

        <input type="password" name="password" required>


        <button type="submit">
            Login
        </button>

    </form>

    <p><?php echo $message; ?></p>

    <p>
        <a href="index.php">Back to Home</a>
    </p>

</div>

</body>

</html>