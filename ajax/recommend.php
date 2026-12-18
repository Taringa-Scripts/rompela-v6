<?php
if(!$_GET['_'] || !$_GET['p']) { die('Faltan datos'); }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('No est&aacute;s logeado'); }
if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
if(!mysql_num_rows($q = mysql_query("SELECT id, title, cat, author FROM `posts` WHERE id = '".mysql_clean($_GET['p'])."'"))) { die('No existe el post que quieres recomendar'); }
list($pid, $title, $cat, $author) = mysql_fetch_row($q);
if($author == $currentuser['id']) { die('No puedes recomendar tus propios post'); }
if(mysql_num_rows(mysql_query("SELECT id FROM `notifications` WHERE type = '1' && who = '".$currentuser['id']."' && what = '".$pid."'"))) { die('Ya has recomendado este post'); }
$c = mysql_fetch_row(mysql_query("SELECT urlname FROM `categories` WHERE id = '".$cat."'"));
if(!mysql_num_rows($q = mysql_query("SELECT user FROM `follows` WHERE what = '2' && who = '".$currentuser['id']."'"))) { die('No tienes seguidores, tal vez <a href="/agregar/">aqu&iacute;</a> consigas alguno.'); }
while(list($id) = mysql_fetch_row($q)) {
	mysql_query("INSERT INTO `notifications` (time, user, what, link, title, type, who) VALUES ('".time()."', '".$id."', '".$pid."', '/posts/".$c[0]."/".$pid."/".url($title).".html', '".mysql_clean($title)."', '1', '".$currentuser['id']."')");
}
mysql_query("INSERT INTO `activity` (user, type, name, link, what, time) VALUES ('".$currentuser['id']."', '2', '".mysql_clean($title)."', '/posts/".$c[0]."/".$pid."/".url($title).".html', '".$pid."', '".time()."')") or die(mysql_error());
die('1');
?>