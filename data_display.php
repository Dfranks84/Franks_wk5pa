<?php
session_start();

// Get the stored name from the cookie
$name = isset($_COOKIE['name']) ? $_COOKIE['name'] : "No name stored";

// Get the stored date of birth from the session
$dob = isset($_SESSION['dob']) ? $_SESSION['dob'] : "No birthdate stored";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dennis Franks Jr Wk 5 Performance Assessment</title>
</head>

<body>

    <h2>
        The Name in the Cookie is:
        <?php echo htmlspecialchars($name); ?>
    </h2>

    <h2>
        The Birthdate in the Session is:
        <?php echo htmlspecialchars($dob); ?>
    </h2>

    <br>

    <a href="data_entry.php">Back to Data Entry Page</a>

</body>
</html>