<?php
include "connect.php";

$name   = $_POST['name'];
$rollno = $_POST['rollno'];
$city   = $_POST['city'];

$query = "INSERT INTO student1 (`Name`, `rollno`, `city`)
          VALUES ('$name', '$rollno', '$city')";

if (!mysqli_query($conn, $query)) {
    die("SQL ERROR: " . mysqli_error($conn));
}

echo "INSERT SUCCESS";
?>
