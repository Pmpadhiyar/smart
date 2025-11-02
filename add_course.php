<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['admin_id'])) { header("Location: index.php"); exit; }

$error = '';
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $slug = $_POST['slug'];
    $description = $_POST['description'];
    $duration = $_POST['duration'];
    $fees = $_POST['fees'];

    $stmt = $pdo->prepare("INSERT INTO courses (title, slug, description, duration, fees) VALUES (?,?,?,?,?)");
    if($stmt->execute([$title, $slug, $description, $duration, $fees])){
        header("Location: manage_courses.php");
        exit;
    } else {
        $error = "Error adding course!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Course</title></head>
<body>
<h2>Add Course</h2>
<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
    <label>Title:</label><br><input type="text" name="title" required><br>
    <label>Slug:</label><br><input type="text" name="slug" required><br>
    <label>Description:</label><br><textarea name="description"></textarea><br>
    <label>Duration:</label><br><input type="text" name="duration"><br>
    <label>Fees:</label><br><input type="number" name="fees"><br><br>
    <input type="submit" name="submit" value="Add Course">
</form>
</body>
</html>
