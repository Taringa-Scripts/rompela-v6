<?php
if(!$_GET['id'] || !$_GET['a'] || ($_GET['a'] != '1' && $_GET['a'] != '-1') || !$_GET['_']) { die; }
$a = (int) $_GET['a'];
include('../config.php');
include('../functions.php');
if(!isLogged()) { die; }
if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
if(!mysql_num_rows($q = mysql_query("SELECT id, title, points_by, `group`, author, active FROM `group_posts` WHERE id = '".mysql_clean($_GET['id'])."'"))) { die('No existe el tema'); }
$c = mysql_fetch_assoc($q);
if(groupBan($c['group'])) { die('Has sido baneado de esta comunidad'); }
if($c['active'] == '0') { die('El tema no existe'); }
if(!mysql_num_rows(mysql_query("SELECT id FROM `group_members` WHERE `group` = '".$c['group']."' && user = '".$currentuser['id']."'"))) { die('No perteneces a la comunidad'); }
if($c['author'] == $currentuser['id']) { die('No puedes votar tu propio tema'); }
if(preg_match('/'.$currentuser['id'].'(\-|$)/', $c['points_by'])) { die('Ya has votado este tema'); }
if(mysql_num_rows(mysql_query("SELECT id FROM group_points WHERE post = '{$c['id']}' && user_from = '{$currentuser['id']}' && time > '".(time() - 10)."'"))){ die('ANTIFLOOD! Debes esperar al menos 10 segundos antes de votar otro tema!'); }
mysql_query("UPDATE `group_members` SET activity = activity+1 WHERE user = '".$currentuser['id']."' && `group` = '".$c['group']."'");
mysql_query("UPDATE `group_posts` SET points = points+".$a.", points_by = '".(empty($c['points_by']) ? '' : $c['points_by'].'-').$currentuser['id']."' WHERE id = '".$c['id']."'");
mysql_query("INSERT INTO `group_points` (post, pnum, user_from, user_to, time) VALUES ('".$c['id']."', '".$a."', '".$currentuser['id']."', '".$c['author']."', '".time()."')") or die(mysql_error());
$g = mysql_fetch_row(mysql_query("SELECT urlname FROM groups WHERE id = '{$c['group']}'"));
$link = '/comunidades/'.$g[0].'/'.$c['id'].'/'.mysql_clean(url($c['title'])).'.html';
mysql_query("INSERT INTO activity (user, name, link, what, type, time) VALUES ('{$currentuser['id']}', '".mysql_clean($c['title'])."', '$link', '{$c['id']}', '22', '".time()."')") or die(mysql_error());
die('1');
?>