<?php
include '../config.php';
include '../functions.php';
if(!isLogged()) jerror('Debes estar logueado');
if(empty($_POST['password']) || empty($_POST['new_password']) || empty($_POST['re_new_password'])) jerror('Faltan datos');
if(md5($_POST['password']) != $currentuser['password']) jerror('La contrase&ntilde;a actual es incorrecta');
if(md5($_POST['new_password']) == $currentuser['password']) jerror('La nueva contrase&ntilde;a es igual a la actual');
if($_POST['re_new_password'] != $_POST['new_password']) jerror('Ambas contrase&ntilde;as deben ser iguales');
$pass = md5($_POST['new_password']);
mysql_query("UPDATE users SET password = '$pass' WHERE id = '{$currentuser['id']}'") or jerror(mysql_error());
setcookie($config['cookie_name'], $currentuser['id'].'-'.$pass, time()+(3600*24*365), '/');
jerror('&iexcl;Tu contrase&ntilde;a ha sido cambiada correctamente!', 1);
?>