<?php
session_start();
require_once '../includes/db_connect.php'; // PDO connection

if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

// fetch jobs
$stmt = $pdo->query("SELECT j.id, s.name AS student_name, s.photo, j.role, j.salary, j.company 
                     FROM jobs j 
                     LEFT JOIN students s ON j.student_id = s.id 
                     ORDER BY j.id DESC");
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Jobs</title>
    <style>
        table {border-collapse: collapse; width: 100%;}
        th, td {padding: 8px; border: 1px solid #ddd; text-align: left;}
        .btn {padding: 6px 10px; color: #fff; background: #007BFF; text-decoration: none; border-radius: 4px; margin-right: 5px;}
        .del {background: #dc3545;}
        img {border-radius: 5px;}
    </style>
</head>
<body>
    <h2>Manage Jobs</h2>
    <p><a href="add_job.php" class="btn">+ Add Job</a></p>
    <table>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Company</th>
            <th>Role</th>
            <th>Salary</th>
            <th>Photo</th>
            <th>Actions</th>
        </tr>
        <?php if(count($jobs) > 0): ?>
            <?php foreach($jobs as $job): ?>
            <tr>
                <td><?= htmlspecialchars($job['id']) ?></td>
                <td><?= htmlspecialchars($job['student_name']) ?></td>
                <td><?= htmlspecialchars($job['company']) ?></td>
                <td><?= htmlspecialchars($job['role']) ?></td>
                <td><?= htmlspecialchars($job['salary']) ?></td>
                <td>
                    <?php if(!empty($job['photo'])): ?>
                        <img src="<?= htmlspecialchars($job['photo']) ?>" width="50">
                    <?php endif; ?>
                </td>
                <td>
                    <a href="edit_job.php?id=<?= $job['id'] ?>" class="btn">Edit</a>
                    <a href="delete_job.php?id=<?= $job['id'] ?>" class="btn del" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7" style="text-align:center;">No jobs found!</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
