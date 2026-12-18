<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(!isLogged()){
	header('Location: '.URL.'/registro-login?redirect='.urlencode($_SERVER['REQUEST_URI']));
	die;
}
$txt['page_title'] = 'Mensajes privados - '.$config['script_name'];
?>