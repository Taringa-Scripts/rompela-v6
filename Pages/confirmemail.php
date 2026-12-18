<?php
if(!defined($config['define'])) { header('Location: /index.php'); }
if(isLogged()){ die(error('HOLA', 'Bienvenido', 'Ir a la p&aacute;gina principal', '/')); }
die(error('Error', 'Faltan datos o no existe el hash para ese EMail', 'Ir a la p&aacute;gina principal', '/'));
?>