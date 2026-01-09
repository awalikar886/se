<?php
require "db.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($connection, "SELECT * FROM employee WHERE id=$id")
);

if (isset($_POST['update'])) {
    mysqli_query($connection,
        "UPDATE employee SET
         name='$_POST[name]',
         id='$_POST[id]',
         dept='$_POST[dept]',
         phone='$_POST[phone]',
        address='$_POST[address]'
         WHERE id=$id"
    );

    header("Location: add_employee.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update employee</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">employee Portal</span>
    </div>
</nav>

<div class="container mt-4">
    <h3>Update employee</h3>

    <form method="post">
        <input class="form-control mb-2" name="name" value="<?php echo $data['name']; ?>">
        <input class="form-control mb-2" name="id" value="<?php echo $data['id']; ?>">
        <input class="form-control mb-2" name="dept" value="<?php echo $data['dept']; ?>">
        <input class="form-control mb-2" name="phone" value="<?php echo $data['phone']; ?>">
         <textarea class="form-control mb-2" name="address"><?php echo $data['address']; ?></textarea>

        <button class="btn btn-success" name="update">Update</button>
        <a href="add_employee.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>
