<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUDENT BIODATA</title>
</head>
<body>
     <h2>STUDENT BIODATA FORM</h2>

    <form action="proses.php" method="POST">

        Full Name:<br>
        <input type="text" name="Name" required>
        <br><br>

        Student ID:<br>
        <input type="text" name="Student_ID" required>
        <br><br>

        Class / Course:<br>
        <input type="text" name="Class" required>
        <br><br>

        Email:<br>
        <input type="email" name="Email" required>
        <br><br>

        Phone Number:<br>
        <input type="text" name="Phone Number" required>
        <br><br>

        Gender:<br>
        <select name="Gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <br><br>

        Address:<br>
        <textarea name="Address" rows="4" cols="30" required></textarea>
        <br><br>

        <input type="submit" value="Submit">
        <input type="reset" value="Reset">

    </form>
</body>
</html>