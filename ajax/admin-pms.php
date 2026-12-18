<?php
include('../config.php');
include('../functions.php');
if(!isAllowedTo('pmcontrol')){ die('No tienes permisos para estar aqu&iacute;'); }
$id = (int) $_GET['id'];
if(!mysql_num_rows(mysql_query("SELECT id FROM pms WHERE id = '$id'"))){ die('El MP que quieres borrar no existe'); }
mysql_query("DELETE FROM pms WHERE id = '$id'") or die(mysql_error());
?>1