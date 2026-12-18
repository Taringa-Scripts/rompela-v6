<?php
if(!$_GET['_'] || !$_GET['group'] || !$_GET['user']) { die; }
include('../config.php');
include('../functions.php');
$id = mysql_clean($_GET['group']);
$user = mysql_clean($_GET['user']);
if(!mysql_num_rows(mysql_query("SELECT id FROM `users` WHERE id = '".$user."'"))) { die('No existe el usuario'); }
if(!mysql_num_rows(mysql_query("SELECT id FROM `groups` WHERE id = '".$id."'"))) { die('No existe la comunidad'); }
if(!mysql_num_rows($q=mysql_query("SELECT rank FROM `group_members` WHERE user = '".$user."' && `group` = '".$id."'"))) { die('El usuario no pertenece a esa comunidad'); }
$r = mysql_fetch_row($q);
$v1 = mysql_fetch_row(mysql_query("SELECT SUM(pnum) FROM `group_points` WHERE user_to = '".$user."' && pnum > 0"));
$v2 = mysql_fetch_row(mysql_query("SELECT SUM(pnum) FROM `group_points` WHERE user_to = '".$user."' && pnum < 0"));
$vp = (int) $v1[0];
$vn = (int) $v2[0];
$vt = $vp+$vn;
$qq1 = mysql_query("SELECT id FROM `group_posts` WHERE author = '".$user."' && `group` = '".$id."'") or die(mysql_error());
$qq2 = mysql_query("SELECT id FROM `group_comments` WHERE author = '".$user."' && `group` = '".$id."'") or die(mysql_error());
echo '<li>'.groupRankName($r[0]).'<span>Rango</span></li>
<li>'.mysql_num_rows($qq1).'<span>Temas</span></li>
<li style="margin-right:0;">'.mysql_num_rows($qq2).'<span>Respuestas</span></li>
<li>'.$vp.'<span>Votos positivos</span></li>
<li>'.abs($vn).'<span>Votos negativos</span></li>
<li style="margin-right:0;">'.$vt.'<span>Total de votos</span></li>';
?>