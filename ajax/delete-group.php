<?php
if(!$_GET['_']) { die; }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('No est&aacute;s logeado'); }
if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
if(!$_GET['r']) die('Debes ingresar el motivo por el que borras esta comunidad.');
if(!$_GET['id'] || !mysql_num_rows($g = mysql_query("SELECT id, name FROM `groups` WHERE id = '".mysql_clean($_GET['id'])."'"))) { die('La comunidad no existe'); }
list($id, $name) = mysql_fetch_row($g);
if(!groupAllowedTo('delete_group', $id) && !isAllowedTo('delete_groups')) { die('No tienes permisos para borrar la comunidad'); }
mysql_query("DELETE FROM `groups` WHERE id = '".$id."'");
mysql_query("DELETE FROM `group_members` WHERE `group` = '".$id."'");
mysql_query("DELETE FROM `group_ranks` WHERE `group` = '".$id."'");
mysql_query("DELETE FROM `group_history` WHERE `group` = '".$id."'");
mysql_query("DELETE FROM `group_bans` WHERE `group` = '".$id."'");
$query = mysql_query("SELECT id FROM `group_posts` WHERE `group` = '".$id."'");
while($p = mysql_fetch_row($query)) {
  mysql_query("DELETE FROM `group_comments` WHERE post = '".$p[0]."'");
  mysql_query("DELETE FROM `group_visits` WHERE post = '".$p[0]."'");
  mysql_query("DELETE FROM `group_points` WHERE post = '".$p[0]."'");
  mysql_query("DELETE FROM `group_posts` WHERE id = '".$p[0]."'");
}
mysql_query("INSERT INTO `groups_history` (`group`, type, what, `mod`, time, title, reason) VALUES('".$id."', '8', '".$id."', '".$currentuser['id']."', '".time()."', '".mysql_clean($name)."', '".mysql_clean($_GET['r'])."')");
die('1');
?>