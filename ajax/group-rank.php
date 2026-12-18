<?php
if(!$_GET['_'] || !$_GET['id'] || !$_GET['group'] || (!isset($_GET['p']) && !$_GET['name'])) { die('Error'); }
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('No estas logeado'); }
if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
if(!mysql_num_rows(mysql_query("SELECT id FROM `groups` WHERE id = '".mysql_clean($_GET['group'])."'"))) { die('Comunidad incorrecta'); }
if(!groupAllowedTo('ranks', mysql_clean($_GET['group']))) { die('No tienes permisos'); }
if(groupBan(mysql_clean($_GET['group']))) { die('Has sido baneado de esta comunidad'); }
if($_GET['id']=='new') {
  mysql_query("INSERT INTO `group_ranks` (`group`, name, time) VALUES ('".mysql_clean($_GET['group'])."', '".mysql_clean($_GET['name'])."', '".time()."')");
  die('Rango agregado con exito');
}
if(!mysql_num_rows(mysql_query("SELECT id FROM `group_ranks` WHERE id = '".mysql_clean($_GET['id'])."' && `group` = '".mysql_clean($_GET['group'])."'"))) { die('Rango incorrecto'); }
if($_GET['name']) {
  mysql_query("UPDATE `group_ranks` SET name = '".mysql_clean($_GET['name'])."' WHERE id = '".mysql_clean($_GET['id'])."'");
  die('1');
} else {
  if(!preg_match('/^([a-z_]+,?)+$/', $_GET['p'])) { die('Permisos incorrectos'); }
  $ex = explode(',', $_GET['p']);
  $arr = array();
  foreach($ex as $p) {
    if(!groupPermission($p, true)) { continue; }
    $arr[] = $p;
  }
  mysql_query("UPDATE `group_ranks` SET permissions = '".implode(',', $arr)."' WHERE id = '".mysql_clean($_GET['id'])."'");
  die('Permisos actualizados');
}
?>