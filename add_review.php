<?php
session_start();
require_once '../includes/db_connect.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $rating = $_POST['rating'];
    $message = $_POST['message'];
    $approved = isset($_POST['approved']) ? 1 : 0;

    $stmt = $pdo->prepare("INSERT INTO reviews (name, rating, message, approved) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $rating, $message, $approved]);
    header("Location: manage_reviews.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Review</title>
</head>
<body>
    <h2>Add Review</h2>
    <form method="post">
        <p>Name: <input type="text" name="name" required></p>
        <p>Rating: <input type="number" name="rating" min="1" max="5" required></p>
        <p>Message: <textarea name="message" required></textarea></p>
        <p>Approved: <input type="checkbox" name="approved"></p>
        <p><button type="submit" name="submit">Add Review</button></p>
    </form>
</body>
</html>
