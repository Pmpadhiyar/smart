<?php
session_start();
require_once '../includes/db_connect.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

// Fetch all reviews
$stmt = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC");
$reviews = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Reviews</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        .btn { padding: 6px 10px; color: #fff; background: #007BFF; text-decoration: none; border-radius: 4px; margin-right: 5px; }
        .del { background: #dc3545; }
        .approve { background: #28a745; }
        .disapprove { background: #ffc107; color: #000; }
    </style>
</head>
<body>
    <h2>Manage Reviews</h2>
    <p><a href="add_review.php" class="btn">+ Add Review</a></p>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Rating</th>
            <th>Message</th>
            <th>Approved</th>
            <th>Actions</th>
        </tr>
        <?php foreach($reviews as $review): ?>
        <tr>
            <td><?= $review['id'] ?></td>
            <td><?= htmlspecialchars($review['name']) ?></td>
            <td><?= $review['rating'] ?>/5</td>
            <td><?= htmlspecialchars($review['message']) ?></td>
            <td><?= $review['approved'] ? 'Yes' : 'No' ?></td>
            <td>
                <a href="edit_review.php?id=<?= $review['id'] ?>" class="btn">Edit</a>
                <a href="delete_review.php?id=<?= $review['id'] ?>" class="btn del" onclick="return confirm('Are you sure?')">Delete</a>
                <?php if(!$review['approved']): ?>
                    <a href="approve_review.php?id=<?= $review['id'] ?>" class="btn approve">Approve</a>
                <?php else: ?>
                    <a href="disapprove_review.php?id=<?= $review['id'] ?>" class="btn disapprove">Disapprove</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
