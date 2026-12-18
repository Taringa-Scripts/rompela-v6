<?php
//die('0'.print_r($_POST, true));
//if(!$_POST['title'] || !$_POST['body'] || !$_POST['group']) { die('0Faltan datos'); } TITULO Y BODY NO OBLIGATORIO
if(!$_POST['group']) { die('0Faltan datos'); }
if(!$_POST['title']) { die('Debes poner un titulo'); }
//die(print_r($_POST, true));
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('0No est&aacute;s logeado'); }
if(!$_POST['uid'] || $_POST['uid'] != $currentuser['id']) { die; }
if(mysql_num_rows(mysql_query("SELECT id FROM `drafts` WHERE user = '".$currentuser['id']."' && time > '".(time()-30)."'"))) { die('0No puedes guardan tantos borradores tan seguidos'); }
if(!mysql_num_rows(mysql_query("SELECT id FROM `group_members` WHERE user = '".$currentuser['id']."' && `group` = '".mysql_clean($_POST['group'])."'"))) { die('0No existe la comunidad o no perteneces a ella'); }
$time = time();
if($_POST['draft']) {
  if(!mysql_num_rows($q = mysql_query("SELECT user FROM `drafts` WHERE id = '".mysql_clean($_POST['draft'])."' && user = '".$currentuser['id']."' && section = '1'"))) { die('0No existe el borrador o no es tuyo'); }
  mysql_query("UPDATE `drafts` SET title = '".mysql_clean($_POST['title'])."', content = '".mysql_clean($_POST['body'])."', stick = '".($_POST['sticky'] && (groupAllowedTo('stick_posts', mysql_clean($_POST['group'])) || isAllowedTo('stick_post_groups')) ? '1' : '0')."', comments = '".($_POST['comments'] ? '0' : '1')."', time = '".$time."' WHERE id = '".mysql_clean($_POST['draft'])."'");
} else {
  $g = mysql_fetch_row(mysql_query("SELECT cat FROM `groups` WHERE id = '".mysql_clean($_POST['group'])."'"));
  mysql_query("INSERT INTO `drafts` (user, type, section, title, cat, content, tags, stick, comments, notify, time) VALUES ('".$currentuser['id']."', '1', '1', '".mysql_clean($_POST['title'])."', '".$g[0]."', '".mysql_clean($_POST['body'])."', '".mysql_clean($_POST['group'])."', '".($_POST['sticky'] && (groupAllowedTo('stick_posts', mysql_clean($_POST['group'])) || isAllowedTo('stick_post_groups')) ? '1' : '0')."', '".($_POST['comments'] ? '0' : '1')."', '".($_POST['follow'] ? '1' : '0')."', '".$time."')");
}
die('1'.($_POST['draft'] ? $_POST['draft'] : mysql_insert_id()));
?>