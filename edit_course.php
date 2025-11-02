<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['admin_id'])) { header("Location: index.php"); exit; }

if(!isset($_GET['id'])){ die("Course ID missing!"); }
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM courses WHERE id=?");
$stmt->execute([$id]);
$course = $stmt->fetch();
if(!$course) die("Course not found!");

$error = '';
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $slug = $_POST['slug'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];
    $fees = $_POST['fees'];

    $stmt = $pdo->prepare("UPDATE courses SET title=?, slug=?, description=?, duration=?, fees=?, updated_at=NOW() WHERE id=?");
    if($stmt->execute([$title, $slug, $description, $duration, $fees, $id])){
        header("Location: manage_courses.php");
        exit;
    } else {
        $error = "Error updating course!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Course</title></head>
<body>
<h2>Edit Course</h2>
<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
    <label>Title:</label><br><input type="text" name="title" value="<?= htmlspecialchars($course['title']) ?>" required><br>
    <label>Slug:</label><br><input type="text" name="slug" value="<?= htmlspecialchars($course['slug']) ?>" required><br>
    <label>Description:</label><br><textarea name="description"><?= htmlspecialchars($course['description']) ?></textarea><br>
    <label>Duration:</label><br><input type="text" name="duration" value="<?= htmlspecialchars($course['duration']) ?>"><br>
    <label>Fees:</label><br><input type="number" name="fees" value="<?= htmlspecialchars($course['fees']) ?>"><br><br>
    <input type="submit" name="submit" value="Update Course">
</form>
</body>
</html>
