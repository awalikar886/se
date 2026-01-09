<?php
require "db.php";

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $id = $_POST['id'];
    $dept = $_POST['dept'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    mysqli_query($connection,
        "INSERT INTO employee (name, id, dept, phone, address)
         VALUES ('$name', '$id', '$dept', '$phone', '$address')"
    );
}

$result = mysqli_query($connection, "SELECT * FROM employee");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add employee</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">employee Portal</span>
        <a href="index.php" class="btn btn-primary">Back</a>
    </div>
</nav>

<div class="container mt-4">
    <h3>Add employee</h3>

    <form method="post" class="mb-4">
        <input class="form-control mb-2" name="name" placeholder="Name" required>
        <input class="form-control mb-2" name="id" placeholder="id" required>
        <input class="form-control mb-2" name="dept" placeholder="Dept">
        <input class="form-control mb-2" name="phone" placeholder="Phone">
         <textarea class="form-control mb-2" name="address" placeholder="Address"></textarea>

        <button class="btn btn-primary" name="add">Add employee</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>

    <table class="table table-hover table-bordered">
        <tr>
            <th>Name</th>
            <th>id</th>
            <th>Dept</th>
            <th>phone</th>
            <th>Address</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['dept']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td>
                <a href="update_employee.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Update</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
