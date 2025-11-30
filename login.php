<?php
require 'functions.php';
session_start();
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email=trim($_POST['email']??'');
    $pass=$_POST['password']??'';
    $idx=find_user_index($email);
    if ($idx===false) $error='Usuario no encontrado.';
    else {
        $users=load_users();
        if (password_verify($pass,$users[$idx]['password_hash'])) {
            $_SESSION['user_email']=$users[$idx]['email'];
            $_SESSION['user_name']=$users[$idx]['name'];
            $_SESSION['user_role']=$users[$idx]['role'];
            setcookie('last_login',time(),time()+86400,'/');
            header('Location: panel.php'); exit();
        } else $error='Contraseña incorrecta.';
    }
}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><title>Login</title><link rel="stylesheet" href="style.css"></head><body>
<h1>Iniciar sesión</h1><?php if($error) echo '<div class="err">'.h($error).'</div>'; ?>
<form method="post">
<label>Correo</label><input name="email" type="email" required>
<label>Contraseña</label><input name="password" type="password" required>
<button type="submit">Entrar</button>
</form>
<p><a href="register.php">Registrarse</a></p>
</body></html>