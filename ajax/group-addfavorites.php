<?php
if(!$_GET['id'] || !$_GET['_']) { die; }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('No est&aacute;s logeado'); }
if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
if(mysql_num_rows(mysql_query("SELECT id FROM group_favorites WHERE user = '{$currentuser['id']}'")) > 49) { die('Has llegado al limite de favoritos'); }
if(mysql_num_rows(mysql_query("SELECT id FROM `group_favorites` WHERE post = '".mysql_clean($_GET['id'])."' && user = '{$currentuser['id']}'"))) { die('Este tema ya es tu favorito'); }
if(!mysql_num_rows($q = mysql_query("SELECT id, title, author, `group` FROM `group_posts` WHERE id = '".mysql_clean($_GET['id'])."' && active = '1'"))) { die('El tema no existe'); }
list($pid, $title, $author, $g) = mysql_fetch_row($q);
if($author == $currentuser['id']) { die('No puedes agregar tus post a favoritos'); }
mysql_query("INSERT INTO `group_favorites` (user, post, time) VALUES ('{$currentuser['id']}','".mysql_clean($_GET['id'])."','".time()."')") or die(mysql_error());
list($cat, $gurl) = mysql_fetch_row(mysql_query("SELECT c.urlname, g.urlname FROM group_categories AS c LEFT JOIN groups AS g ON g.cat = c.id  WHERE g.id = '{$g}'"));
$link = '/comunidades/'.$gurl.'/'.$pid.'/'.url($title).'.html';
mysql_query("INSERT INTO `notifications` (user, time, what, link, title, who, type) VALUES ('$author', '".time()."', '$pid', '$link', '".mysql_clean($title)."', '{$currentuser['id']}', '18')");
//mysql_query("INSERT INTO activity (user, type, name, link, what, `time`) VALUES ('{$currentuser['id']}', '18', '".mysql_clean($title)."', '$link', '{$pid}', '".time()."')") or die(mysql_error());
// TODO: id de actividad
?>1