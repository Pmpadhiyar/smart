<?php
require_once '../includes/db_connect.php';

// Delete contact
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id=?");
    $stmt->execute([$id]);
    header("Location: manage_contact.php");
    exit;
}

// Mark as seen
if (isset($_GET['seen'])) {
    $id = $_GET['seen'];
    $stmt = $pdo->prepare("UPDATE contacts SET seen = 1 WHERE id=?");
    $stmt->execute([$id]);
    header("Location: manage_contact.php");
    exit;
}

// Fetch all contacts
$contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Contacts</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background: #007BFF; color: white; }
        .btn { padding: 6px 10px; text-decoration: none; border-radius: 4px; color: #fff; }
        .btn-delete { background: #dc3545; }
        .btn-seen { background: #28a745; }
    </style>
</head>
<body>

<h2>📞 Manage Contacts</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Mobile</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Seen</th>
        <th>Created At</th>
        <th>Action</th>
    </tr>

    <?php foreach ($contacts as $contact): ?>
        <tr>
            <td><?= $contact['id'] ?></td>
            <td><?= htmlspecialchars($contact['name']) ?></td>
            <td><?= htmlspecialchars($contact['email']) ?></td>
            <td><?= htmlspecialchars($contact['mobile']) ?></td>
            <td><?= htmlspecialchars($contact['subject']) ?></td>
            <td><?= htmlspecialchars($contact['message']) ?></td>
            <td><?= $contact['seen'] ? '✅' : '❌' ?></td>
            <td><?= $contact['created_at'] ?></td>
            <td>
                <?php if (!$contact['seen']): ?>
                    <a class="btn btn-seen" href="?seen=<?= $contact['id'] ?>">Mark Seen</a>
                <?php endif; ?>
                <a class="btn btn-delete" href="?delete=<?= $contact['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
