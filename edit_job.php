<?php
session_start();
require_once '../includes/db_connect.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// fetch job
$stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ?");
$stmt->execute([$id]);
$job = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$job){
    die("Job not found!");
}

// fetch students
$students = $pdo->query("SELECT id, name FROM students ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $student_id = $_POST['student_id'];
    $company = $_POST['company'];
    $role = $_POST['role'];
    $salary = $_POST['salary'];

    $photo = $job['photo'];
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $photo = 'assets/images/' . time() . '_' . rand(1000,9999) . '.' . $ext;

    // ✅ सुनिश्चित करो कि folder मौजूद हो
    $uploadPath = '../' . $photo;
    if (!is_dir(dirname($uploadPath))) {
        mkdir(dirname($uploadPath), 0777, true);
    }

    // ✅ फ़ाइल को move करो
    move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath);
}


    $stmt = $pdo->prepare("UPDATE jobs SET student_id=?, company=?, role=?, salary=?, photo=? WHERE id=?");
    if($stmt->execute([$student_id, $company, $role, $salary, $photo, $id])){
        $success = "Job updated successfully!";
        // refresh data
        $stmt = $pdo->prepare("SELECT * FROM jobs WHERE id = ?");
        $stmt->execute([$id]);
        $job = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $error = "Error updating job!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Job</title>
    <style>
        input, select {padding:8px;margin:5px 0;width:100%;}
        label {display:block;margin-top:10px;}
        .btn {padding:8px 15px;background:#007BFF;color:#fff;border:none;border-radius:5px;cursor:pointer;margin-top:10px;}
        .success {color:green;}
        .error {color:red;}
        img {margin-top:5px;border-radius:5px;}
    </style>
</head>
<body>
    <h2>Edit Job</h2>
    <?php if($success) echo "<p class='success'>$success</p>"; ?>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Student</label>
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php foreach($students as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $s['id']==$job['student_id']?'selected':'' ?>><?= htmlspecialchars($s['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Company</label>
        <input type="text" name="company" value="<?= htmlspecialchars($job['company']) ?>" required>

        <label>Role</label>
        <input type="text" name="role" value="<?= htmlspecialchars($job['role']) ?>" required>

        <label>Salary</label>
        <input type="text" name="salary" value="<?= htmlspecialchars($job['salary']) ?>" required>

        <label>Photo</label>
        <input type="file" name="photo" accept="image/*">
        <?php if($job['photo']): ?>
            <img src="../<?= $job['photo'] ?>" width="80">

        <?php endif; ?>

        <button type="submit" class="btn">Update Job</button>
    </form>
</body>
</html>
