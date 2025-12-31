<?php
require "db.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($connection, "SELECT * FROM students WHERE id=$id")
);

if (isset($_POST['update'])) {
    mysqli_query($connection,
        "UPDATE students SET
         name='$_POST[name]',
         srn='$_POST[srn]',
         division='$_POST[division]',
         phone='$_POST[phone]',
         email='$_POST[email]',
         address='$_POST[address]'
         WHERE id=$id"
    );

    header("Location: add_student.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Student Portal</span>
    </div>
</nav>

<div class="container mt-4">
    <h3>Update Student</h3>

    <form method="post">
        <input class="form-control mb-2" name="name" value="<?php echo $data['name']; ?>">
        <input class="form-control mb-2" name="srn" value="<?php echo $data['srn']; ?>">
        <input class="form-control mb-2" name="division" value="<?php echo $data['division']; ?>">
        <input class="form-control mb-2" name="phone" value="<?php echo $data['phone']; ?>">
        <input class="form-control mb-2" name="email" value="<?php echo $data['email']; ?>">
        <textarea class="form-control mb-2" name="address"><?php echo $data['address']; ?></textarea>

        <button class="btn btn-success" name="update">Update</button>
        <a href="add_student.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>
