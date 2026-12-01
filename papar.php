<?php

session_start();

?>

<!DOCTYPE html>
<html>
<head>
    <title>STUDENT BIODATA</title>
</head>

<body>

    <h2>STUDENT BIODATA DETAILS</h2>

    <?php

    if (isset($_SESSION['nama'])) {

    ?>

        Full Name:
        <?php echo htmlspecialchars($_SESSION['Name']); ?>
        <br><br>

        Student ID:
        <?php echo htmlspecialchars($_SESSION['Student_ID']); ?>
        <br><br>

        Class / Course:
        <?php echo htmlspecialchars($_SESSION['Class']); ?>
        <br><br>

        Email:
        <?php echo htmlspecialchars($_SESSION['Email']); ?>
        <br><br>

        Phone Number:
        <?php echo htmlspecialchars($_SESSION['Phone Number']); ?>
        <br><br>

        Gender:
        <?php echo htmlspecialchars($_SESSION['Gender']); ?>
        <br><br>

        Address:
        <?php echo htmlspecialchars($_SESSION['Address']); ?>
        <br><br>

    <?php

    } else {

        echo "No student information found.";

    }

    ?>

    <a href="index.php">Back to Form</a>

</body>
</html>
