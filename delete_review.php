<?php
session_start();
require_once '../includes/db_connect.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM reviews WHERE id=?");
$stmt->execute([$id]);
header("Location: manage_reviews.php");
