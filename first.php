<?php
include 'connect.php';

if (isset($_GET['msg']) && $_GET['msg'] == 'success') {
    echo '<div class="alert alert-success text-center">
            Student Inserted Successfully
          </div>';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center">
            <h4>Student Management System</h4>
        </div>

        <div class="card-body">

            <!-- Add Student Form -->
            <h5 class="mb-3">Add Student</h5>
            <form action="insert.php" method="post" class="row g-3">

                <div class="col-md-4">
                    <input type="text" name="name" class="form-control" placeholder="Student Name" required>
                </div>

                <div class="col-md-4">
                    <input type="number" name="rollno" class="form-control" placeholder="Roll No" required>
                </div>

                <div class="col-md-4">
                    <input type="text" name="city" class="form-control" placeholder="City" required>
                </div>

                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-success px-4">Add Student</button>
                </div>
            </form>

            <hr>

            <!-- Student Table -->
            <h5 class="mb-3">Student List</h5>

            <table class="table table-bordered table-striped table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Roll No</th>
                        <th>City</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM student1");

                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?= $row['srno'] ?></td>
                        <td><?= $row['name'] ?></td>
                        <td><?= $row['rollno'] ?></td>
                        <td><?= $row['city'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['srno'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?id=<?= $row['srno'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>
