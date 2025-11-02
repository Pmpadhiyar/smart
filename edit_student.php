<?php
include '../config.php';

$id = $_GET['id'];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id='$id'"));
$courses = mysqli_query($conn, "SELECT * FROM courses");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center mb-4">✏️ Edit Student Details</h2>
    
    <form action="update_student.php" method="POST" enctype="multipart/form-data" class="card p-4 shadow">
        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $student['name']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Mobile</label>
            <input type="text" name="mobile" class="form-control" value="<?php echo $student['mobile']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo $student['email']; ?>">
        </div>

        <div class="mb-3">
            <label>Course</label>
            <select name="course_id" class="form-select" required>
                <?php while($c = mysqli_fetch_assoc($courses)) { ?>
                    <option value="<?php echo $c['id']; ?>" <?php if($c['id'] == $student['course_id']) echo "selected"; ?>>
                        <?php echo $c['title']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Paid Fees (₹)</label>
            <input type="number" step="0.01" name="paid_fees" class="form-control" value="<?php echo $student['paid_fees']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Photo</label>
            <input type="file" name="photo" class="form-control">
            <small>Current: <?php echo $student['photo']; ?></small>
        </div>

        <button class="btn btn-success w-100">Update</button>
    </form>
</div>
</body>
</html>
