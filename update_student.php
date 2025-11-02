<?php
include '../config.php';

$id = $_POST['id'];
$name = $_POST['name'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$course_id = $_POST['course_id'];
$paid_fees = $_POST['paid_fees'];

// Course fees निकालो
$course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT fees FROM courses WHERE id='$course_id'"));
$total_fees = $course['fees'];
$pending_fees = $total_fees - $paid_fees;

// Photo update
if (!empty($_FILES['photo']['name'])) {
    $photo = $_FILES['photo']['name'];
    move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photo);
    $photo_sql = ", photo='$photo'";
} else {
    $photo_sql = "";
}

// Update query
$query = "UPDATE students SET name='$name', mobile='$mobile', email='$email', course_id='$course_id', paid_fees='$paid_fees', pending_fees='$pending_fees' $photo_sql WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Student updated successfully!'); window.location='manage_students.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
