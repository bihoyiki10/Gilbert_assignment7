<?php

session_start();

$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = ''; 
$DB_NAME = 'fb_demo';

$db = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$db) {
    die('Database connection error: ' . mysqli_connect_error());
}
?>
