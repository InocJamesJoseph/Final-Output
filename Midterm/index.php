<?php include('includes/db_con.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <div class="main-contianer">
        <div class="title">Student Dashboard</div>
        <button onclick="window.location.href='pages/form.php'">Submit</button>
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>First Name</th>
                    <th>Middle Name</th>
                    <th>Last Name</th>
                    <th>Age</th>
                    <th>Update</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $query = "select * from `student_data`";
                    $result = mysqli_query($connection, $query);

                    if(!$result){
                        die("Query Failed".mysqli_error());
                    }
                    while($row = mysqli_fetch_assoc($result)){
                ?>
                    <tr>
                        <td> <?php echo htmlspecialchars($row ['id']); ?> </td>
                        <td> <?php echo htmlspecialchars($row ['first_name']); ?> </td>
                        <td> <?php echo htmlspecialchars($row ['middle_name']); ?> </td>
                        <td> <?php echo htmlspecialchars($row ['last_name']); ?> </td>
                        <td> <?php echo htmlspecialchars($row ['age']); ?> </td>
                        <td> <a href="pages/form.php?id=<?php echo $row ['id'] ?>" >Update</a> </td>
                        <td> <a href="pages/delete.php?id=<?php echo $row ['id'] ?>" >Delete</a> </td>
                    </tr>        
                <?php    
                    }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>