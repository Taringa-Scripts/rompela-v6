<?php
include('../config.php');
include('../functions.php');
if(!$_GET['_']) { die; }
if(!isLogged()) { jerror('No est&aacute;s logeado'); }
if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
$_GET['action'] = (int) $_GET['action'];
if(!$_GET['id'] || !$_GET['post'] || !$_GET['time'] || ($_GET['action'] != 1 && $_GET['action'] != 2) || !ctype_digit($_GET['time']) || ($_GET['type'] != 'post' && $_GET['type'] != 'tema')) { jerror('ERROR PROVOCADO POR EL USUARIO'); }
$table = $_GET['type'] == 'post' ? 'favorites' : 'group_favorites';
if($_GET['action'] == 1) {
	if(!mysql_num_rows(mysql_query("SELECT * FROM $table WHERE id = '".mysql_clean($_GET['id'])."' && post = '".mysql_clean($_GET['post'])."' && user = '".$currentuser['id']."'"))) { jerror('No existe el favorito, alg&uacute;n dato es incorrecto o no es tu favorito'); }
	mysql_query("DELETE FROM $table WHERE id = '".mysql_clean($_GET['id'])."'") or die(mysql_error());
	jerror('1', '1');
} else {
	if(mysql_num_rows(mysql_query("SELECT * FROM $table WHERE id = '".mysql_clean($_GET['id'])."'"))) { jerror('ID incorrecta'); }
	if(!mysql_num_rows(mysql_query("SELECT * FROM `posts` WHERE id = '".mysql_clean($_GET['post'])."'"))) { jerror('El post no existe'); }
	if(!ctype_digit($_GET['time'])) { jerror('El valor para time debe ser un n\xfamero'); }
	if(time() < $_GET['time']) { jerror('Todavia no estamos a '.date('d/m/Y', $_GET['time']).'...'); }
	mysql_query("INSERT INTO $table (id, user, post, time) VALUES ('".mysql_clean($_GET['id'])."','".$currentuser['id']."','".mysql_clean($_GET['post'])."','".mysql_clean($_GET['time'])."')");
	jerror('1', '1');
}
?>