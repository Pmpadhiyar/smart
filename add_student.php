<?php
include 'config.php'; // PDO connection

// Fetch all courses
$stmt = $conn->query("SELECT id, title FROM courses ORDER BY title ASC");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $course_id = $_POST['course_id'];
    $paid_fees = $_POST['paid_fees'];

    // --- PHOTO UPLOAD SECTION ---
    $photo = null;
    if (!empty($_FILES['photo']['name'])) {
        $photo = $_FILES['photo']['name'];
        $tmp = $_FILES['photo']['tmp_name'];

        // destination folder (assets/images/)
        $upload_dir = "../assets/images/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        move_uploaded_file($tmp, $upload_dir . $photo);
    }

    // --- INSERT INTO DATABASE ---
    $stmt = $conn->prepare("INSERT INTO students (name, mobile, email, course_id, paid_fees, photo) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $mobile, $email, $course_id, $paid_fees, $photo]);

    echo "<script>alert('Student Enrolled Successfully!'); window.location='manage_students.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center mb-4">🎓 Enroll New Student</h2>

    <form method="POST" enctype="multipart/form-data" class="card p-4 shadow">
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mobile Number</label>
            <input type="text" name="mobile" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Select Course</label>
            <select name="course_id" class="form-select" required>
                <option value="">-- Select Course --</option>
                <?php foreach ($courses as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Paid Fees (₹)</label>
            <input type="number" name="paid_fees" class="form-control" value="0">
        </div>

        <!-- 📸 Photo Upload Field -->
        <div class="mb-3">
            <label class="form-label">Upload Student Photo</label>
            <input type="file" name="photo" class="form-control" accept="image/*">
        </div>

        <button class="btn btn-primary w-100">Enroll Student</button>
    </form>
</div>
</body>
</html>
