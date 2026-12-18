<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(isLogged()){
	header('Location: '.URL.'/index.php');
	die;
}
$txt['page_title'] = 'Registro';
?>