<?php
include 'connect.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM student1 WHERE `srno`=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>
<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?= $row['srno'] ?>">
    Name: <input type="text" name="name" value="<?= $row['name'] ?>" required>
    Roll No: <input type="number" name="rollno" value="<?= $row['rollno'] ?>" required>
    City: <input type="text" name="city" value="<?= $row['city'] ?>" required>
    <button type="submit">Update</button>
</form>

</body>
</html>
