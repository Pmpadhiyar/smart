<?php
session_start();
require_once '../includes/db_connect.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM jobs WHERE id=?");
$stmt->execute([$id]);

header("Location: manage_jobs.php");
exit;
?>
