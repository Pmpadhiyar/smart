<?php
require_once 'includes/db_connect.php';

$mobile = $_GET['mobile'];
$stmt = $pdo->prepare("SELECT * FROM students WHERE mobile = ?");
$stmt->execute([$mobile]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Fee Details</title>
    <style>
        .card { width: 400px; margin: 50px auto; border: 1px solid #ccc; border-radius: 10px; padding: 20px; }
        h2, p { text-align: center; }
    </style>
</head>
<body>
<?php if ($student): ?>
    <div class="card">
        <h2><?= htmlspecialchars($student['name']) ?></h2>
        <p><b>Course:</b> <?= htmlspecialchars($student['course']) ?></p>
        <p><b>Total Fees:</b> ₹<?= $student['total_fees'] ?></p>
        <p><b>Paid Fees:</b> ₹<?= $student['paid_fees'] ?></p>
        <p><b>Remaining Fees:</b> ₹<?= $student['remaining_fees'] ?></p>
        <p><b>Enrollment Date:</b> <?= $student['created_at'] ?></p>
    </div>
<?php else: ?>
    <h3 align="center">No record found for Mobile: <?= htmlspecialchars($mobile) ?></h3>
<?php endif; ?>
</body>
</html>
