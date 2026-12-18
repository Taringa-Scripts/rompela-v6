<?php
include('config.php');
include('functions.php');
// 360 303 303
if(!$_GET['id'] || !$_GET['act']) { die(error('OOPS!', '&iquest;Qué post?', 'Ir a la p&aacute;gina principal', '/')); }
$q = "SELECT id, title, cat FROM `posts` WHERE id ".($_GET['act'] == 'prev' ? '<' : '>')." '".mysql_clean($_GET['id'])."' ORDER BY id ".($_GET['act'] == 'prev' ? 'DESC' : 'ASC')." LIMIT 1";
$query = mysql_query($q) or die($q.'-'.mysql_error());
if(!mysql_num_rows($query)) { die(error('OOPS!', 'Ese fu&eacute; el &uacute;ltimo post amigos...', 'Ir a la p&aacute;gina principal', '/')); }
$f = mysql_fetch_row($query);
$cat = mysql_fetch_row(mysql_query("SELECT urlname FROM `categories` WHERE id = '".$f['2']."'"));
header('Location: /posts/'.$cat[0].'/'.$f[0].'/'.url($f[1]).'.html');
?>