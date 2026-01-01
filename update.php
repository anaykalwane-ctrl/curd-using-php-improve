<?php
include 'connect.php';

$id     = $_POST['id'];
$name   = $_POST['name'];
$rollno = $_POST['rollno'];
$city   = $_POST['city'];

$query = "UPDATE student1 
          SET `name`='$name', `rollno`='$rollno', `city`='$city'
          WHERE `sr/no`=$id";

mysqli_query($conn, $query);

header("Location: first.php");
?>
