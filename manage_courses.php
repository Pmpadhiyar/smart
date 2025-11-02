<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['admin_id'])) { header("Location: index.php"); exit; }

// fetch courses
$stmt = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC");
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Manage Courses</title>
<style>
table{border-collapse:collapse;width:100%}
th,td{padding:8px;border:1px solid #ddd;text-align:left}
.actions a{margin-right:8px}
.btn{padding:6px 10px;background:#007BFF;color:#fff;text-decoration:none;border-radius:4px}
.del{background:#dc3545}
</style>
<script>
function confirmDelete(form){
    if(confirm("Are you sure you want to delete this course?")){
        form.submit();
    }
    return false;
}
</script>
</head>
<body>
<h2>Manage Courses</h2>
<p><a class="btn" href="add_course.php">+ Add Course</a></p>
<table>
<thead>
<tr><th>ID</th><th>Title</th><th>Duration</th><th>Fees</th><th>Actions</th></tr>
</thead>
<tbody>
<?php foreach($courses as $c): ?>
<tr>
    <td><?= htmlspecialchars($c['id']) ?></td>
    <td><?= htmlspecialchars($c['title']) ?></td>
    <td><?= htmlspecialchars($c['duration']) ?></td>
    <td><?= htmlspecialchars($c['fees']) ?></td>
    <td class="actions">
        <a class="btn" href="edit_course.php?id=<?= urlencode($c['id']) ?>">Edit</a>
        <form style="display:inline" method="post" action="delete_course.php" onsubmit="return confirmDelete(this);">
            <input type="hidden" name="id" value="<?= htmlspecialchars($c['id']) ?>">
            <button type="submit" class="btn del">Delete</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</body>
</html>
