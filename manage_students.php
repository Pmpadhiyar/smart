<?php
include '../config.php'; // ✅ path fix किया

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-center mb-4">🎓 Manage Students</h2>

    <!-- ✅ Search bar -->
    <form method="GET" class="d-flex mb-4">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by name or mobile" 
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <button class="btn btn-primary">Search</button>
    </form>

    <?php
    // Search filter
    $where = "";
    if (!empty($_GET['search'])) {
        $search = mysqli_real_escape_string($conn, $_GET['search']);
        $where = "WHERE students.name LIKE '%$search%' OR students.mobile LIKE '%$search%'";
    }

    // Fetch data with course join
    $query = "SELECT students.*, courses.title, courses.fees AS total_fees 
              FROM students 
              LEFT JOIN courses ON students.course_id = courses.id 
              $where ORDER BY students.id DESC";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("<div class='alert alert-danger'>Query Error: " . mysqli_error($conn) . "</div>");
    }
    ?>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Photo</th>
                <th>Name</th>
                <th>Mobile</th>
                <th>Course</th>
                <th>Total Fees</th>
                <th>Paid</th>
                <th>Pending</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $i = 1;
        while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td>
                    <img src="uploads/<?php echo $row['photo']; ?>" width="60" height="60" style="object-fit:cover; border-radius:50%;">
                </td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['mobile']); ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td>₹<?php echo htmlspecialchars($row['total_fees']); ?></td>
                <td>₹<?php echo htmlspecialchars($row['paid_fees']); ?></td>
                <td>₹<?php echo htmlspecialchars($row['pending_fees']); ?></td>
                <td>
                    <a href="edit_student.php?id=<?php echo urlencode($row['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete_student.php?id=<?php echo urlencode($row['id']); ?>" 
                       class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this student?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
