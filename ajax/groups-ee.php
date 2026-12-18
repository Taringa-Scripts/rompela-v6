<?php
if(!$_GET['_']) { die; }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('No est&aacute;s logeado'); }
if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
if(!$_GET['id']) { die('No has seleccionado una comunidad'); }
if(!$_GET['sa'] || ($_GET['sa'] != 'participate' && $_GET['sa'] != 'leave')) { die('Datos incorrectos'); }
if(!mysql_num_rows($g = mysql_query("SELECT id, name, urlname, cat, default_rank, mods FROM `groups` WHERE id = '".mysql_clean($_GET['id'])."'"))) { die('La comunidad no existe'); }
if($_GET['sa'] == 'participate') {
	if(mysql_num_rows(mysql_query("SELECT id FROM `group_members` WHERE user = '".$currentuser['id']."' && `group` = '".mysql_clean($_GET['id'])."'"))) { die('Ya eres miembro de esta comunidad'); }
	$group = mysql_fetch_row($g);
	if($group[5] == '1' && strtolower($currentuser['nick']) != 'shout' && !isAllowedTo('mods_group')){ die('No tienes permisos para unirte a esta comunidad'); }
	mysql_query("INSERT INTO `group_members` (user, `group`, rank, time) VALUES ('".$currentuser['id']."', '".$group[0]."', '".$group[4]."', '".time()."')");
	mysql_query("UPDATE `groups` SET members = members+1 WHERE id = '".$group[0]."'");
    mysql_query("INSERT INTO `activity` (user, type, name, link, what, time) VALUES ('".$currentuser['id']."', '8', '".mysql_clean($group[1])."', '/comunidades/".$group[2]."/', '".$group[0]."', '".time()."')") or die(mysql_error());
	die('1');
} else {
    if(groupBan(mysql_clean($_GET['id']))) { die('Lo sentimos, no puedes dejar la comunidad mientras est&eacute;s baneado en ella'); }
	if(!mysql_num_rows($m = mysql_query("SELECT id FROM `group_members` WHERE user = '".$currentuser['id']."' && `group` = '".mysql_clean($_GET['id'])."'"))) { die('No eres miembro de esta comunidad'); }
	$member = mysql_fetch_array($m);
	mysql_query("DELETE FROM `group_members` WHERE id = '".$member['id']."'");
	mysql_query("UPDATE `groups` SET members = members-1 WHERE id = '".mysql_clean($_GET['id'])."'");
	if(!mysql_num_rows(mysql_query("SELECT * FROM `group_members` WHERE `group` = '".mysql_clean($_GET['id'])."'"))) {
		mysql_query("DELETE FROM `groups` WHERE id = '".mysql_clean($_GET['id'])."'");
		mysql_query("DELETE FROM `group_posts` WHERE group = '".mysql_clean($_GET['id'])."'");
		mysql_query("DELETE FROM `group_comments` WHERE group = '".mysql_clean($_GET['id'])."'");
	}
	die('1');
}
?>