<?php
require 'functions.php';
session_start();
if (!isset($_SESSION['user_email'])) { header('Location: login.php'); exit; }
$email=$_SESSION['user_email'];
$name=$_SESSION['user_name'];
$role=$_SESSION['user_role']??'user';
$userdir=ensure_user_dir($email);
$files=scandir($userdir);
?><!doctype html><html lang="es"><head><meta charset="utf-8"><title>Panel</title><link rel="stylesheet" href="style.css"></head><body>
<h1>Panel de <?php echo h($name); ?></h1>
<p><a href="logout.php">Cerrar sesión</a><?php if($role==='admin') echo ' | <a href="admin.php">Administrar usuarios</a>'; ?></p>
<h2>Subir imagen</h2>
<form method="post" action="upload.php" enctype="multipart/form-data">
<input type="file" name="image" accept="image/*" required>
<button type="submit">Subir</button>
</form>
<h2>Tus imágenes</h2>
<div class="gallery"><?php foreach($files as $f) if (!in_array($f,['.','..'])): ?>
<div class="thumb"><img src="<?php echo 'uploads/'.basename(dirname($userdir)).'/'.h($f); ?>" alt=""><form method="post" action="delete.php"><input type="hidden" name="file" value="<?php echo h($f); ?>"><button type="submit">Borrar</button></form></div>
<?php endif; ?></div>
</body></html>