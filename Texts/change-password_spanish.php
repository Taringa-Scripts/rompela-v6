<?php
if(!defined($config['define'])) { header('Location: /index.php'); }
if(!isLogged()){
	header('Location: '.URL.'/login');
	die;
}
$txt['page_title'] = 'Cambiar clave';
?>