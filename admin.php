<?php
require 'functions.php';
session_start();
if (!isset($_SESSION['user_email'])||($_SESSION['user_role']??'')!=='admin') { header('Location: login.php'); exit; }
$users=load_users();
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['delete'])) {
    $idx=(int)$_POST['delete'];
    if (isset($users[$idx])) {
        $email=$users[$idx]['email'];
        $dir=__DIR__.'/uploads/user_'.sha1(strtolower(trim($email))).'/';
        if (is_dir($dir)) { array_map('unlink',glob($dir.'*')); rmdir($dir); }
        array_splice($users,$idx,1);
        save_users($users);
        header('Location: admin.php'); exit;
    }
}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><title>Admin</title><link rel="stylesheet" href="style.css"></head><body>
<h1>Administración de usuarios</h1>
<p><a href="panel.php">Volver</a></p>
<table border="1" cellpadding="6"><tr><th>#</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Acción</th></tr>
<?php foreach($users as $i=>$u): ?><tr><td><?php echo $i+1; ?></td><td><?php echo h($u['name']); ?></td><td><?php echo h($u['email']); ?></td><td><?php echo h($u['role']??'user'); ?></td><td><form method="post"><button name="delete" value="<?php echo $i; ?>" onclick="return confirm('Borrar?')">Borrar</button></form></td></tr><?php endforeach; ?>
</table>
</body></html>