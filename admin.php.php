<?php
require 'config.php';
$conn = db();
if(!is_logged_in() || !$_SESSION['is_admin']){ header('Location: login.php'); exit; }
$courses = $conn->query("SELECT * FROM courses ORDER BY created_at DESC");
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin - SkillForge</title><link rel="stylesheet" href="css/style.css"></head><body>
<div class="header"><div class="logo">SkillForge - Admin</div><div><a href="index.php">Back</a></div></div>
<div class="container">
  <h2>Manage Courses</h2>
  <div class="card">
    <a class="btn" href="add_course.php">Add new course</a>
    <hr>
    <?php while($c=$courses->fetch_assoc()): ?>
      <div class="course">
        <div><strong><?php echo htmlspecialchars($c['title']); ?></strong><div class="small"><?php echo htmlspecialchars($c['description']); ?></div></div>
        <div>
          <a class="btn" href="edit_course.php?id=<?php echo $c['id']; ?>">Edit</a>
          <a class="btn" href="delete_course.php?id=<?php echo $c['id']; ?>">Delete</a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
</body></html>
