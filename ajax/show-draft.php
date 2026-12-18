<?php
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('0: No est&aacute;s logeado'); }
if(!$_GET['id'] || !mysql_num_rows($g = mysql_query("SELECT user, content FROM `drafts` WHERE id = '".mysql_clean($_GET['id'])."' && user = '{$currentuser['id']}' "))) { die('0: El borrador no existe'); }
$d = mysql_fetch_row($g);
die('1: '.bbcode($d[0]));
?>