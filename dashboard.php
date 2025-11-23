<?php
require 'connect.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// fetch students
$q = "SELECT * FROM students ORDER BY id DESC";
$res = mysqli_query($db, $q);
$students = [];
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) $students[] = $row;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Students - Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div style="padding:18px;">
  <div style="display:flex; justify-content:space-between; align-items:center; max-width:1100px; margin:0 auto;">
    <div>
      <img src="/mnt/data/Screenshot 2025-11-23 194548.png" style="height:40px" alt="logo">
    </div>
    <div>
      <strong>Welcome, <?=htmlspecialchars($_SESSION['username'])?></strong>
      <a href="logout.php" style="margin-left:12px; color:#e11; text-decoration:none;">Logout</a>
    </div>
  </div>

  <div style="max-width:1100px; margin:18px auto; background:white; padding:16px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.06);">
    <div style="display:flex; justify-content:space-between; align-items:center;">
      <h2 style="margin:0">Students</h2>
      <a href="create.php" class="btn btn-green">Add Student</a>
    </div>

    <?php if (!empty($students)): ?>
      <table class="table">
        <thead>
          <tr><th>#</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($students as $s): ?>
            <tr>
              <td><?=htmlspecialchars($s['id'])?></td>
              <td><?=htmlspecialchars($s['name'])?></td>
              <td><?=htmlspecialchars($s['email'])?></td>
              <td><?=htmlspecialchars($s['course'])?></td>
              <td class="actions">
                <a href="edit.php?id=<?= $s['id'] ?>">Edit</a>
                <a href="delete.php?id=<?= $s['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p style="margin-top:12px;">No students yet. Add one!</p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
