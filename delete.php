<?php
require "db.php";

$id = $_GET['id'];
mysqli_query($connection, "DELETE FROM employee WHERE id=$id");

header("Location: add_employee.php");
?>
