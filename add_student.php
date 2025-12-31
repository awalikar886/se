<?php
require "db.php";

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $srn = $_POST['srn'];
    $division = $_POST['division'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    mysqli_query($connection,
        "INSERT INTO students (name, srn, division, phone, email, address)
         VALUES ('$name', '$srn', '$division', '$phone', '$email', '$address')"
    );
}

$result = mysqli_query($connection, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Student Portal</span>
        <a href="index.php" class="btn btn-primary">Back</a>
    </div>
</nav>

<div class="container mt-4">
    <h3>Add Student</h3>

    <form method="post" class="mb-4">
        <input class="form-control mb-2" name="name" placeholder="Name" required>
        <input class="form-control mb-2" name="srn" placeholder="SRN" required>
        <input class="form-control mb-2" name="division" placeholder="Division">
        <input class="form-control mb-2" name="phone" placeholder="Phone">
        <input class="form-control mb-2" name="email" placeholder="Email">
        <textarea class="form-control mb-2" name="address" placeholder="Address"></textarea>

        <button class="btn btn-primary" name="add">Add Student</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>

    <table class="table table-hover table-bordered">
        <tr>
            <th>Name</th>
            <th>SRN</th>
            <th>Division</th>
            <th>Email</th>
            <th>Address</th>
            <th>Action</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['srn']; ?></td>
            <td><?php echo $row['division']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td>
                <a href="update_student.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Update</a>
                <a href="delete_student.php?id=<?php echo $row['id']; ?>"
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
