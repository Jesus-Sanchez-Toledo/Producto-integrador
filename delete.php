<?php
require 'functions.php';
session_start();
if (!isset($_SESSION['user_email'])) { header('Location: login.php'); exit; }
$email=$_SESSION['user_email'];
$userdir=ensure_user_dir($email);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $file=basename($_POST['file']??'');
    $path=$userdir.$file;
    if (is_file($path)) unlink($path);
}
header('Location: panel.php'); exit;
?>