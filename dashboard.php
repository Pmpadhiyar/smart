<?php
session_start();
require_once '../includes/db_connect.php';

// check login
if(!isset($_SESSION['admin_id'])){
    header("Location: index.php");
    exit;
}

// fetch stats
$total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_courses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$pending_reviews = $pdo->query("SELECT COUNT(*) FROM reviews WHERE approved=0")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - PM Smart</title>
<style>
/* ========== RESET ========== */
*{margin:0;padding:0;box-sizing:border-box;font-family:"Poppins",sans-serif;}
body{background:#f5f8ff;color:#222;}

/* ========== HEADER ========== */
.header{
  background:linear-gradient(90deg,#0a3d62,#1e5f99);
  color:#fff;
  padding:15px 25px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
}
.header h2{font-size:22px;}
.header .logout{
  background:#fff;
  color:#0a3d62;
  padding:8px 15px;
  border-radius:25px;
  text-decoration:none;
  transition:.3s;
}
.header .logout:hover{
  background:#f0f4fa;
  color:#1e5f99;
}

/* ========== MAIN CONTAINER ========== */
.container{
  padding:30px;
  max-width:1200px;
  margin:auto;
}

/* ========== CARDS ========== */
.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:20px;
  margin-bottom:40px;
}
.card{
  background:#fff;
  border-radius:10px;
  box-shadow:0 2px 8px rgba(0,0,0,0.1);
  text-align:center;
  padding:25px;
  transition:.3s;
}
.card:hover{transform:translateY(-5px);}
.card h3{color:#1e5f99;margin-bottom:10px;}
.card p{font-size:26px;font-weight:600;}

/* ========== MANAGE LINKS ========== */
.manage-links{
  background:#fff;
  padding:20px;
  border-radius:10px;
  box-shadow:0 2px 8px rgba(0,0,0,0.1);
}
.manage-links h3{
  margin-bottom:20px;
  color:#0a3d62;
}
.manage-links a{
  display:inline-block;
  padding:10px 18px;
  margin:8px;
  background:linear-gradient(90deg,#1e5f99,#007bff);
  color:#fff;
  border-radius:25px;
  text-decoration:none;
  font-weight:500;
  transition:.3s;
}
.manage-links a:hover{
  background:linear-gradient(90deg,#0056b3,#003d82);
}

/* ========== RESPONSIVE ========== */
@media(max-width:600px){
  .header h2{font-size:18px;}
  .header .logout{padding:6px 12px;}
}
</style>
</head>
<body>

<div class="header">
  <h2>Welcome <?php echo htmlspecialchars($_SESSION['admin_name']); ?> - PM Institute</h2>
  <a class="logout" href="logout.php">Logout</a>
</div>

<div class="container">

  <!-- Dashboard Stats -->
  <div class="cards">
    <div class="card">
      <h3>Total Students</h3>
      <p><?php echo $total_students; ?></p>
    </div>
    <div class="card">
      <h3>Total Courses</h3>
      <p><?php echo $total_courses; ?></p>
    </div>
    <div class="card">
      <h3>Pending Reviews</h3>
      <p><?php echo $pending_reviews; ?></p>
    </div>
  </div>

  <!-- Manage Links -->
  <div class="manage-links">
    <h3>Manage Sections</h3>
    <a href="manage_students.php">Students</a>
    <a href="manage_courses.php">Courses</a>
    <a href="manage_jobs.php">Jobs</a>
    <a href="manage_reviews.php">Reviews</a>
    <a href="manage_contact.php">Contacts</a>
  </div>
</div>

</body>
</html>
