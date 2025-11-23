<?php
require 'connect.php';

$mockGoogleEmail = 'ndiholivier2@gmail.com';
$mockUsernameFromEmail = explode('@', $mockGoogleEmail)[0];

$e = mysqli_real_escape_string($db, $mockGoogleEmail);
$u = mysqli_real_escape_string($db, $mockUsernameFromEmail);

// Check if user exists
$q = "SELECT * FROM users WHERE email = '$e' LIMIT 1";
$res = mysqli_query($db, $q);

if ($res && mysqli_num_rows($res) === 1) {
    $user = mysqli_fetch_assoc($res);

    // Assign a password if not already set
    if (empty($user['password'])) {
        $randomPassword = bin2hex(random_bytes(8)); // 16-character password
        $hashedPassword = password_hash($randomPassword, PASSWORD_DEFAULT);
        mysqli_query($db, "UPDATE users SET password='$hashedPassword' WHERE id=".$user['id']);
    }

    // Redirect to login form to type password
    $_SESSION['google_email'] = $e; // Save email for login form
    header('Location: google_login.php'); // Ask user to type password
    exit;

} else {
    // Create a new user with password
    $uniqueUsername = $u;
    $check = mysqli_query($db, "SELECT id FROM users WHERE username = '$uniqueUsername' LIMIT 1");
    if ($check && mysqli_num_rows($check) > 0) {
        $uniqueUsername .= rand(100,999);
    }
    $un = mysqli_real_escape_string($db, $uniqueUsername);

    // Generate a random password
    $randomPassword = bin2hex(random_bytes(8));
    $hashedPassword = password_hash($randomPassword, PASSWORD_DEFAULT);

    $ins = "INSERT INTO users (username, email, password, provider) VALUES ('$un', '$e', '$hashedPassword', 'google')";
    if (mysqli_query($db, $ins)) {
        // Redirect to login form to type password
        $_SESSION['google_email'] = $e;
        header('Location: google_login.php'); // Ask user to type password
        exit;
    } else {
        $_SESSION['error'] = "Could not create Google-account user.";
        header('Location: login.php');
        exit;
    }
}
