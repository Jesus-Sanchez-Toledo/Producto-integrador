<?php
require 'functions.php';
session_start();
if (!isset($_SESSION['user_email'])) { header('Location: login.php'); exit; }
$email=$_SESSION['user_email'];
$userdir=ensure_user_dir($email);
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['image'])) {
    $file=$_FILES['image'];
    if ($file['error']===UPLOAD_ERR_OK) {
        $ext=strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed=['jpg','jpeg','png','gif','webp'];
        if (!in_array($ext,$allowed)) { header('Location: panel.php'); exit; }
        $new = time().'_'.bin2hex(random_bytes(5)).'.'.$ext;
        if (move_uploaded_file($file['tmp_name'],$userdir.$new)) { header('Location: panel.php'); exit; }
    }
}
header('Location: panel.php'); exit;
?>