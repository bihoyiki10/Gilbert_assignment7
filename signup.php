<?php
require 'connect.php';

$errors = [];
$old = ['username'=>'','email'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // keep old values
    $old['username'] = htmlspecialchars($username);
    $old['email'] = htmlspecialchars($email);

    // 1. No field empty
    if ($username === '') $errors[] = "Username is required.";
    if ($email === '') $errors[] = "Email is required.";
    if ($password === '') $errors[] = "Password is required.";
    if ($confirm === '') $errors[] = "Confirm password is required.";

    // 2. Email valid
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email is not valid.";
    }

    // 3. Password at least 6 chars
    if ($password !== '' && strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // 4. Passwords match
    if ($password !== '' && $confirm !== '' && $password !== $confirm) {
        $errors[] = "Password and confirmation do not match.";
    }

    // if no validation errors, check duplicates
    if (empty($errors)) {
        $u = mysqli_real_escape_string($db, $username);
        $e = mysqli_real_escape_string($db, $email);

        // check username or email exists
        $q = "SELECT id FROM users WHERE username = '$u' OR email = '$e' LIMIT 1";
        $res = mysqli_query($db, $q);
        if ($res && mysqli_num_rows($res) > 0) {
            $errors[] = "Username or email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $insert = "INSERT INTO users (username, email, password, provider) VALUES ('$u', '$e', '$hash', 'local')";
            if (mysqli_query($db, $insert)) {
                // redirect to login with success message
                $_SESSION['success_message'] = "Account created. Please log in.";
                header('Location: login.php');
                exit;
            } else {
                $errors[] = "Database error: could not create account.";
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Sign Up</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <div class="left">
    <!-- using uploaded login image as logo -->
    <img src="/mnt/data/Screenshot 2025-11-23 194548.png" alt="logo" class="logo">
    <h1>facebook</h1>
    <p>Connect with friends and the world around you on Facebook.</p>
  </div>

  <div class="card">
    <h2 style="margin-top:0; text-align:center;">Create a new account</h2>

    <!-- show errors -->
    <?php foreach ($errors as $err): ?>
      <div class="error"><?=htmlspecialchars($err)?></div>
    <?php endforeach; ?>

    <form method="post" novalidate>
      <input class="input" name="username" placeholder="Username" value="<?= $old['username'] ?>">
      <input class="input" name="email" placeholder="Email" value="<?= $old['email'] ?>">
      <input class="input" type="password" name="password" placeholder="Password">
      <input class="input" type="password" name="confirm_password" placeholder="Confirm Password">

      <button class="btn btn-green" type="submit">Sign Up</button>
    </form>

    <a class="small-link" href="login.php">Already have an account? Log in</a>
    <p class="footer-small">By signing up you agree to the Terms & Privacy.</p>
  </div>
</div>
</body>
</html>
