<?php
if(!$_GET['_'] || !$_GET['p']) { die('Faltan datos'); }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('No est&aacute;s logeado'); }
if(!mysql_num_rows($q = mysql_query("SELECT id, title, `group`, author, active FROM `group_posts` WHERE id = '".mysql_clean($_GET['p'])."'"))) { die('No existe el tema que quieres recomendar'); }
list($pid, $title, $group, $author, $ac) = mysql_fetch_row($q);
if($author == $currentuser['id']) { die('No puedes recomendar tus propios temas'); }
if(mysql_num_rows(mysql_query("SELECT id FROM `notifications` WHERE type = '12' && who = '".$currentuser['id']."' && what = '".$pid."'"))) { die('Ya has recomendado este tema'); }
if($ac == '0') { die('El tema no existe'); }
list($gid, $mods) = mysql_fetch_row(mysql_query("SELECT urlname, mods FROM `groups` WHERE id = '".$group."'"));
if($mods == 1 && !isAllowedTo('mods_group')){ die('El tema no existe'); }
if(!mysql_num_rows($q = mysql_query("SELECT user FROM `follows` WHERE what = '2' && who = '".$currentuser['id']."'"))) { die('No tienes seguidores, tal vez <a href="/agregar/">aqu&iacute;</a> consigas alguno.'); }
while(list($id) = mysql_fetch_row($q)) {
	mysql_query("INSERT INTO `notifications` (time, user, what, link, title, type, who) VALUES ('".time()."', '".$id."', '".$pid."', '/comunidades/".$gid."/".$pid."/".url($title).".html', '".mysql_clean($title)."', '12', '".$currentuser['id']."')");
}
mysql_query("INSERT INTO `activity` (user, type, name, link, what, time) VALUES ('".$currentuser['id']."', '5', '".mysql_clean($title)."', '/comunidades/".$gid."/".$pid."/".url($title).".html', '".$pid."', '".time()."')") or die(mysql_error());
die('1');
?>