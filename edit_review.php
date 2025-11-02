<?php
session_start();
require_once '../includes/db_connect.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM reviews WHERE id=?");
$stmt->execute([$id]);
$review = $stmt->fetch();

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $rating = $_POST['rating'];
    $message = $_POST['message'];
    $approved = isset($_POST['approved']) ? 1 : 0;

    $stmt = $pdo->prepare("UPDATE reviews SET name=?, rating=?, message=?, approved=? WHERE id=?");
    $stmt->execute([$name, $rating, $message, $approved, $id]);
    header("Location: manage_reviews.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Review</title>
</head>
<body>
    <h2>Edit Review</h2>
    <form method="post">
        <p>Name: <input type="text" name="name" value="<?= htmlspecialchars($review['name']) ?>" required></p>
        <p>Rating: <input type="number" name="rating" min="1" max="5" value="<?= $review['rating'] ?>" required></p>
        <p>Message: <textarea name="message" required><?= htmlspecialchars($review['message']) ?></textarea></p>
        <p>Approved: <input type="checkbox" name="approved" <?= $review['approved'] ? 'checked' : '' ?>></p>
        <p><button type="submit" name="submit">Update Review</button></p>
    </form>
</body>
</html>
