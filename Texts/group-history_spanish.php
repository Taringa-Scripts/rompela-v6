<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
if(!$_GET['group']) { die(error('OOPS!', '... no.', 'Ir a la p&aacute;gina principal', '/')); }
if(!mysql_num_rows($q=mysql_query("SELECT * FROM `groups` WHERE urlname = '".mysql_clean($_GET['group'])."'"))) { die(error('OOPS!', 'No existe la comunidad', 'Ir a la p&aacute;gina principal', '/')); }
$group = mysql_fetch_assoc($q);
if(mysql_num_rows($q = mysql_query("SELECT rank FROM `group_members` WHERE `group` = '".$group['id']."' AND user = '".$currentuser['id']."'"))) {
	$currentuser['group'] = mysql_fetch_array($q);
	$currentuser['isMember'] = true;
}
$cat = mysql_fetch_row(mysql_query("SELECT urlname, name FROM `group_categories` WHERE id = '".$group['cat']."'"));
$txt['page_title'] = 'Historial de moderaci&oacute;n';

?>