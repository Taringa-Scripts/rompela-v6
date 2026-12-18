<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
$txt['page_title'] = 'Confirmar EMail - '.$config['script_name'];
if($_GET['ed'] && substr($_GET['ed'], -1) == '/') $_GET['ed'] = substr($_GET['ed'], 0, -1);
if($_GET['h'] && $_GET['en'] && $_GET['ed'] && mysql_num_rows(mysql_query("SELECT * FROM `confirmemail` WHERE hash = '".mysql_clean($_GET['h'])."' && email = '".mysql_clean($_GET['en'])."@".mysql_clean($_GET['ed'])."'"))){
	mysql_query("UPDATE `users` SET active = '1' WHERE email = '".mysql_clean($_GET['en'])."@".mysql_clean($_GET['ed'])."'") or die(mysql_error());
	mysql_query("DELETE FROM `confirmemail` WHERE email = '".mysql_clean($_GET['en'])."@".mysql_clean($_GET['ed'])."'") or die(mysql_error());
	$u = mysql_fetch_assoc(mysql_query("SELECT id, password FROM `users` WHERE email = '".mysql_clean($_GET['en'])."@".mysql_clean($_GET['ed'])."'"));
	setcookie($config['cookie_name'], $u['id'].'-'.$u['password'], (time() + 2592000), '/');
	header('Location: '.URL.'/cuenta/');
	die;
}
?>