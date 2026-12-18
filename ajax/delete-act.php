<?php
if(!$_GET['_'] || !$_GET['act'] || !$_GET['uid']) { die; }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('No estas logeado'); }
if($_GET['uid'] != $currentuser['id']) { die; }
if(!mysql_num_rows(mysql_query("SELECT id FROM `activity` WHERE user = '".$currentuser['id']."' && id = '".mysql_clean($_GET['act'])."'"))) { die('Actividad incorrecta'); }
mysql_query("DELETE FROM `activity` WHERE id = '".mysql_clean($_GET['act'])."'");
die('1');
?>