<?php
session_start();

// Set default values
$name = isset($_COOKIE['name']) ? $_COOKIE['name'] : "";
$dob = isset($_SESSION['dob']) ? $_SESSION['dob'] : "";

// Store submitted values
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $dob = $_POST['dob'];

    // Store name in a cookie for 1 hour
    setcookie("name", $name, time() + 3600, "/");

    // Store date of birth in the session
    $_SESSION['dob'] = $dob;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dennis Franks Jr Wk 5 Performance Assessment</title>
</head>

<body>

    <h2>Store your name in a cookie and birthdate in the Session</h2>

    <form method="POST">
        <p>
            <strong>Name:</strong>
            <input type="text" name="name"
                   value="<?php echo htmlspecialchars($name); ?>">
        </p>

        <p>
            <strong>Date of Birth:</strong>
            <input type="text" name="dob"
                   value="<?php echo htmlspecialchars($dob); ?>">
        </p>

        <input type="submit" value="Submit">
    </form>

    <br>

    <a href="data_display.php">Show Data Display Page</a>

</body>
</html>