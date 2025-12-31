<?php
require "db.php";

$id = $_GET['id'];
mysqli_query($connection, "DELETE FROM students WHERE id=$id");

header("Location: add_student.php");
?>
