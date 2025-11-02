<?php
include '../config.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM students WHERE id='$id'");
echo "<script>alert('Student deleted successfully!'); window.location='manage_students.php';</script>";
?>
