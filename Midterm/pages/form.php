<?php
    include('../includes/db_con.php');

    if($_SERVER["REQUEST_METHOD"] =="POST"){
        $fname = mysqli_real_escape_string($connection, $_POST['first_name']);
        $mname = mysqli_real_escape_string($connection, $_POST['middle_name']);
        $lname = mysqli_real_escape_string($connection, $_POST['last_name']);
        $age = mysqli_real_escape_string($connection, $_POST['age']);

        $query = "INSERT INTO student_data (first_name, middle_name, last_name, age)
                    VALUES ('$fname', '$mname', '$lname', $age)";
        mysqli_query($connection, $query);
        header("Location: ../index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>
<body>
    <div class="form-container">
        <div class="form-title">Registration</div>
        <form action="" method="post">
            <label for="first_name">First Name</label>
            <input type="text" name="first_name"><br>

            <label for="middle_name">Middle Name</label>
            <input type="text" name="middle_name"><br>

            <label for="last_name">Last Name</label>
            <input type="text" name="last_name"><br>

            <label for="age">Age</label>
            <input type="text" name="age"><br>
            
            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>