<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
$txt['page_title'] = $config['script_name'].' - Comunidades';
$txt['main_class'] = 'homes';
?>