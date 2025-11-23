<?php
require 'connect.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: dashboard.php'); exit; }

$errors = [];
// fetch student
$res = mysqli_query($db, "SELECT * FROM students WHERE id = $id LIMIT 1");
if (!$res || mysqli_num_rows($res) !== 1) { header('Location: dashboard.php'); exit; }
$s = mysqli_fetch_assoc($res);

$name = $s['name']; $email = $s['email']; $course = $s['course'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if ($name === '') $errors[] = "Name required.";
    if ($email === '') $errors[] = "Email required.";
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalid.";

    if (empty($errors)) {
        $n = mysqli_real_escape_string($db, $name);
        $e = mysqli_real_escape_string($db, $email);
        $c = mysqli_real_escape_string($db, $course);
        $update = "UPDATE students SET name='$n', email='$e', course='$c' WHERE id=$id";
        if (mysqli_query($db, $update)) {
            header('Location: dashboard.php');
            exit;
        } else {
            $errors[] = "Could not update student.";
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Student</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div style="max-width:700px;margin:30px auto;">
  <a href="dashboard.php">&larr; Back to dashboard</a>
  <div class="card" style="margin-top:12px;">
    <h3 style="margin-top:0;">Edit Student</h3>

    <?php foreach ($errors as $err): ?>
      <div class="error"><?=htmlspecialchars($err)?></div>
    <?php endforeach; ?>

    <form method="post">
      <input class="input" name="name" placeholder="Full name" value="<?=htmlspecialchars($name)?>">
      <input class="input" name="email" placeholder="Email" value="<?=htmlspecialchars($email)?>">
      <input class="input" name="course" placeholder="Course" value="<?=htmlspecialchars($course)?>">
      <button class="btn btn-primary" type="submit">Save</button>
    </form>
  </div>
</div>
</body>
</html>
