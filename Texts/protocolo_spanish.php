<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
$txt['page_title'] = 'Protocolo';
$txt['description'] = 'Protocolo de '.$config['script_name'];
?>