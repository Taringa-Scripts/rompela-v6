<?php
if(!$_GET['_'] || !$_GET['p']) { die('Faltan datos'); }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('No est&aacute;s logeado'); }
if(!mysql_num_rows($q = mysql_query("SELECT id, urlname, name FROM `groups` WHERE id = '".mysql_clean($_GET['p'])."'"))) { die('No existe la comunidad que quieres recomendar'); }
list($gid, $group, $name) = mysql_fetch_row($q);
if(mysql_num_rows(mysql_query("SELECT id FROM `notifications` WHERE type = '13' && who = '".$currentuser['id']."' && what = '".$gid."'"))) { die('Ya has recomendado esta comunidad'); }
if(!mysql_num_rows($q = mysql_query("SELECT user FROM `follows` WHERE what = '2' && who = '".$currentuser['id']."'"))) { die('No tienes seguidores, tal vez <a href="/agregar/">aqu&iacute;</a> consigas alguno.'); }
mysql_query("UPDATE `group_members` SET activity = activity+8 WHERE user = '".$currentuser['id']."' && `group` = '".$gid."'");
while(list($id) = mysql_fetch_row($q)) {
	mysql_query("INSERT INTO `notifications` (time, user, what, link, title, type, who) VALUES ('".time()."', '".$id."', '".$gid."', '/comunidades/".$group."/', '".mysql_clean($name)."', '13', '".$currentuser['id']."')");
}
mysql_query("INSERT INTO `activity` (user, type, name, link, what, time) VALUES ('".$currentuser['id']."', '10', '".mysql_clean($name)."', '/comunidades/".$group."/', '".$gid."', '".time()."')") or die(mysql_error());
die('1');
?>