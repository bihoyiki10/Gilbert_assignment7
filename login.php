<?php
require 'connect.php';

$errors = [];
$old = ['identifier'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? ''); // username or email
    $password = $_POST['password'] ?? '';

    $old['identifier'] = htmlspecialchars($identifier);

    if ($identifier === '') $errors[] = "Username or email is required.";
    if ($password === '') $errors[] = "Password is required.";

    if (empty($errors)) {
        $idEsc = mysqli_real_escape_string($db, $identifier);
        $q = "SELECT * FROM users WHERE username = '$idEsc' OR email = '$idEsc' LIMIT 1";
        $res = mysqli_query($db, $q);
        if ($res && mysqli_num_rows($res) === 1) {
            $user = mysqli_fetch_assoc($res);
            // If provider is google and there's no password, treat specially
            if ($user['provider'] === 'google' && empty($user['password'])) {
                // google account - allow login via mock google only
                $errors[] = "Please use 'Login with Google' for this account.";
            } else {
                if (password_verify($password, $user['password'])) {
                    // success
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    header('Location: dashboard.php');
                    exit;
                } else {
                    $errors[] = "Wrong password.";
                }
            }
        } else {
            $errors[] = "Account not found.";
        }
    }
}

// check success message from signup
$success_msg = $_SESSION['success_message'] ?? null;
unset($_SESSION['success_message']);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <div class="left">
    <img src="/mnt/data/Screenshot 2025-11-23 194548.png" alt="logo" class="logo">
    <h1>facebook</h1>
    <p>Connect with friends and the world around you on Facebook.</p>
  </div>

  <div class="card">
    <h3 style="margin:0 0 14px 0; text-align:center;">Log In</h3>

    <?php if ($success_msg): ?>
      <div style="background:#e6ffed;border:1px solid #c5f0d0;padding:10px;border-radius:6px;margin-bottom:10px;">
        <?=htmlspecialchars($success_msg)?>
      </div>
    <?php endif; ?>

    <?php foreach ($errors as $err): ?>
      <div class="error"><?=htmlspecialchars($err)?></div>
    <?php endforeach; ?>

    <form method="post" novalidate>
      <input class="input" name="identifier" placeholder="Username or email" value="<?= $old['identifier'] ?>">
      <input class="input" type="password" name="password" placeholder="Password">
      <button class="btn btn-primary" type="submit">Log In</button>
    </form>

    <div style="margin:12px 0;border-top:1px solid #eef2f5;padding-top:12px;">
      <form action="google_login.php" method="post" style="margin:0;">
        <button class="google-btn" type="submit" name="google_mock">
          <img src="/mnt/data/SIGN UP.png" style="width:20px;height:20px;object-fit:cover;border-radius:3px;" alt="g"> 
          Login with Google Account
        </button>
      </form>
    </div>

    <a class="small-link" href="signup.php">Create new account</a>
  </div>
</div>
</body>
</html>
