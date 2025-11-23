<?php
require 'connect.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$errors = [];
$name=''; $email=''; $course='';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if ($name === '') $errors[] = "Name is required.";
    if ($email === '') $errors[] = "Email is required.";
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email is invalid.";

    if (empty($errors)) {
        $n = mysqli_real_escape_string($db, $name);
        $e = mysqli_real_escape_string($db, $email);
        $c = mysqli_real_escape_string($db, $course);
        $q = "INSERT INTO students (name,email,course) VALUES ('$n','$e','$c')";
        if (mysqli_query($db, $q)) {
            header('Location: dashboard.php');
            exit;
        } else {
            $errors[] = "Could not create student.";
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Add Student</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div style="max-width:700px;margin:30px auto;">
  <a href="dashboard.php">&larr; Back to dashboard</a>
  <div class="card" style="margin-top:12px;">
    <h3 style="margin-top:0;">Add Student</h3>

    <?php foreach ($errors as $err): ?>
      <div class="error"><?=htmlspecialchars($err)?></div>
    <?php endforeach; ?>

    <form method="post">
      <input class="input" name="name" placeholder="Full name" value="<?=htmlspecialchars($name)?>">
      <input class="input" name="email" placeholder="Email" value="<?=htmlspecialchars($email)?>">
      <input class="input" name="course" placeholder="Course" value="<?=htmlspecialchars($course)?>">
      <button class="btn btn-primary" type="submit">Create</button>
    </form>
  </div>
</div>
</body>
</html>
