<?php
require 'connect.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}
$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    mysqli_query($db, "DELETE FROM students WHERE id = $id LIMIT 1");
}
header('Location: dashboard.php');
exit;
