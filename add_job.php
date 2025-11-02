<?php
session_start();
require_once '../includes/db_connect.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

// fetch students for dropdown
$stmt = $pdo->query("SELECT id, name FROM students ORDER BY name ASC");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $student_id = $_POST['student_id'];
    $company = $_POST['company'];
    $role = $_POST['role'];
    $salary = $_POST['salary'];

    // handle photo upload
    $photo = '';
  if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . rand(1000,9999) . '.' . $ext;
   $target_dir = '../assets/images/';
$photo = 'assets/images/' . $filename;


    if(move_uploaded_file($_FILES['photo']['tmp_name'], $target_path)){
        $photo = 'uploads/' . $filename; // ये DB में save होगा
    } else {
        echo "❌ Failed to upload photo!";
        $photo = null;
    }
}


    // insert into jobs
    $stmt = $pdo->prepare("INSERT INTO jobs (student_id, company, role, salary, photo) VALUES (?, ?, ?, ?, ?)");
    if($stmt->execute([$student_id, $company, $role, $salary, $photo])){
        $success = "Job added successfully!";
    } else {
        $error = "Error adding job!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Job</title>
    <style>
        input, select {padding:8px;margin:5px 0;width:100%;}
        label {display:block;margin-top:10px;}
        .btn {padding:8px 15px;background:#007BFF;color:#fff;border:none;border-radius:5px;cursor:pointer;margin-top:10px;}
        .success {color:green;}
        .error {color:red;}
    </style>
</head>
<body>
    <h2>Add Job</h2>
    <?php if($success) echo "<p class='success'>$success</p>"; ?>
    <?php if($error) echo "<p class='error'>$error</p>"; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Student</label>
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php foreach($students as $s): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <label>Company</label>
        <input type="text" name="company" required>

        <label>Role</label>
        <input type="text" name="role" required>

        <label>Salary</label>
        <input type="text" name="salary" required>

        <label>Photo</label>
        <input type="file" name="photo" accept="image/*">

        <button type="submit" class="btn">Add Job</button>
    </form>
</body>
</html>
