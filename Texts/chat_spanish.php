<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
$txt['page_title'] = 'Chat '.$config['script_name'];
$txt['description'] = 'Bienvenido al chat de '.$config['script_name'].', pasatela bien y encuentra a tus amigos!';
?>