<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
die(error('OOPS!', 'Ese fue el &uacute;ltimo post, amigos, eso fue todo...', 'Volver', '/'));
?>