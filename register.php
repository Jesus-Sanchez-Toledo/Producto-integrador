<?php
require 'functions.php';
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['name']??'');
    $email=trim($_POST['email']??'');
    $pass=$_POST['password']??'';
    if ($name===''||$email===''||$pass==='') $errors[]='Todos los campos son obligatorios.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[]='Correo inválido.';
    if (find_user_index($email)!==false) $errors[]='Ya existe cuenta con ese correo.';
    if (empty($errors)) {
        $users=load_users();
        $users[]=['name'=>$name,'email'=>$email,'password_hash'=>password_hash($pass,PASSWORD_DEFAULT),'role'=>'user','created_at'=>date('Y-m-d H:i:s')];
        save_users($users);
        header('Location: login.php'); exit();
    }
}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><title>Registro</title><link rel="stylesheet" href="style.css"></head><body>
<h1>Registro</h1><?php if($errors): ?><div class="err"><?php foreach($errors as $e) echo h($e).'<br>';?></div><?php endif; ?>
<form method="post">
<label>Nombre</label><input name="name" required>
<label>Correo</label><input name="email" type="email" required>
<label>Contraseña</label><input name="password" type="password" required>
<button type="submit">Registrar</button>
</form>
<p><a href="login.php">Iniciar sesión</a></p>
</body></html>