<?php
include('../config.php');
include('../functions.php');
if(!isLogged()) jerror('No estas logueado');
if(!$_POST['uid'] || $_POST['uid'] != $currentuser['id']) { die; }
if(!$_POST['title']) jerror('Debes poner un titulo');
if(mysql_num_rows(mysql_query("SELECT id FROM `drafts` WHERE user = '".$currentuser['id']."' && time > '".(time()-15)."'"))) { jerror('No puedes guardan tantos borradores tan seguidos'); }
if(!mysql_num_rows(mysql_query("SELECT id FROM `categories` WHERE id = '".mysql_clean($_POST['cat'])."'"))) { jerror('La categoria no existe'); }
$time = time();
if($_POST['id']) {
  if(!mysql_num_rows($q = mysql_query("SELECT user FROM `drafts` WHERE id = '".mysql_clean($_POST['id'])."' && section = '0'"))) { jerror('No existe el borrador'); }
  $d = mysql_fetch_row($q);
  if($d[0] != $currentuser['id']) { jerror('No es tu borrador!'); }
  mysql_query("UPDATE `drafts` SET title = '".mysql_clean($_POST['title'])."', cat = '".mysql_clean($_POST['cat'])."', content = '".mysql_clean($_POST['message'])."', tags = '".mysql_clean($_POST['tags'])."', stick = '".($_POST['sticky'] && isAllowedTo('stick') ? '1' : '0')."', superstick = '".($_POST['ssticky'] && isAllowedTo('superstick') ? '1' : '0')."', comments = '".($_POST['comments'] && $currentuser['rank'] != '0' ? '0' : '1')."', private = '".($_POST['private'] && $currentuser['rank'] != '0' ? '1' : '0')."', time = '".$time."' WHERE id = '".mysql_clean($_POST['id'])."'");
} else {
  if(mysql_num_rows(mysql_query("SELECT id FROM `drafts` WHERE user = '".$currentuser['id']."'")) > 49) { jerror('No puedes guardar m&aacute;s de 50 borradores'); }
  mysql_query("INSERT INTO `drafts` (user, type, section, title, cat, content, tags, stick, superstick, comments, private, notify, time) VALUES ('".$currentuser['id']."', '1', '0', '".mysql_clean($_POST['title'])."', '".mysql_clean($_POST['cat'])."', '".mysql_clean($_POST['message'])."', '".mysql_clean($_POST['tags'])."', '".($_POST['sticky'] && isAllowedTo('stick') ? '1' : '0')."', '".($_POST['ssticky'] && isAllowedTo('superstick') ? '1' : '0')."', '".($_POST['comments'] && $currentuser['rank'] != '0' ? '0' : '1')."', '".($_POST['private'] && $currentuser['rank'] != '0' ? '1' : '0')."', '".($_POST['notify'] ? '1' : '0')."', '".$time."')");
}
jerror(($_POST['id'] ? $_POST['id'] : mysql_insert_id()), 1);
?>