<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(!isLogged()){
	header('Location: '.URL.'/login?redirect='.$_SERVER['REQUEST_URI']);
	die;
}
$fav = array(
	'posts' => "SELECT * FROM favorites WHERE user = '{$currentuser['id']}'",
	'topics' => "SELECT * FROM group_favorites WHERE user = '{$currentuser['id']}'"
);
$type = isset($_GET['t']) ? 'topics' : 'posts';
?>