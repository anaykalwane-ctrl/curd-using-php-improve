<?php
include 'connect.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM student1 WHERE `srno`=$id");

header("Location: first.php");
?>
