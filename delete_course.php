<?php
session_start();
require_once '../includes/db_connect.php';
if(!isset($_SESSION['admin_id'])) { header("Location: index.php"); exit; }

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id=?");
    $stmt->execute([$id]);
}
header("Location: manage_courses.php");
exit;
