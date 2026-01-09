<?php
require "db.php";
$result = mysqli_query($connection, "SELECT * FROM employee");
?>

<html>
<head>
    <title>employee Portal</title>
   <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

</head>
<body>


<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">employee Portal</span>
        <a href="add_employee.php" class="btn btn-success">Add employee</a>
    </div>
</nav>


<div class="container mt-4">
    <div class="row">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-3 mb-3">
                <div class="card">
                    <div class="card-body text-center">

                   
                        <i class="bi bi-person-circle" style="font-size: 60px;"></i>

                       
                        <h6 class="card-title mt-2">
                            <?php echo $row['name']; ?>
                        </h6>

                    
                        <p class="card-text text-muted">
                            id: <?php echo $row['id']; ?>
                        </p>

                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>


</body>
</html>
