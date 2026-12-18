<?php
if(!$_GET['_']) { die('Error provocado por el usuario'); }
include('../config.php');
include('../functions.php');
if(!isLogged() || !$_GET['what'] || !$_GET['who'] || !$_GET['follow'] || ($_GET['what'] != '1' && $_GET['what'] != '2' && $_GET['what'] != '3' && $_GET['what'] != '4' && $_GET['what'] != '5') || ($_GET['follow'] != '1' && $_GET['follow'] != '2')){ die('Error provocado por el usuario'); }
if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
$ex = explode(':', $currentuser['lastfollow']);
if($_GET['follow'] == '1'){
	if($ex[1] == $_GET['what']){
		if((time()-5) < $ex[0]) { die('Debes esperar para realizar esta acci&oacute;n'); }
	}else{               
		if((time()-3) < $ex[0]) { die('Debes esperar para realizar esta acci&oacute;n'); }
	}
}
switch($_GET['what']) {
	default:
	case '1':
		$table = 'posts';
		$who = 'el post';
		break;
	case '2':
		$table = 'users';
		$who = 'el usuario';
		break;
	case '3':
		$table = 'groups';
		$who = 'la comunidad';
		break;
	case '4':
		$table = 'group_posts';
		$who = 'el tema';
		break;
	case '5':
		$table = 'mi';
		$who = 'el shout';
		break;
}
if(!mysql_num_rows(mysql_query("SELECT id FROM `".$table."` WHERE id = '".mysql_clean($_GET['who'])."'".($_GET['what'] == '5' ? " && reshout = '0'" : '')))){ die('No existe '.$who.' -> '.$_GET['who'].' que quieres seguir'); }
switch($table) {
	case 'posts':
		$post = mysql_fetch_assoc(mysql_query("SELECT p.id, p.title, c.urlname AS curl FROM `posts` AS p LEFT JOIN categories AS c ON p.cat = c.id WHERE p.id = '".mysql_clean($_GET['who'])."'"));
		if($post['author'] == $currentuser['id']) { die('No puedes seguir tus propios posts'); }
		break;
	case 'users':
		if($_GET['who'] == $currentuser['id']) { die('No puedes seguirte a ti mismo'); }
		break;
	case 'group_posts':
		list($a, $gro) = mysql_fetch_row(mysql_query("SELECT author, `group` FROM `group_posts` WHERE id = '".mysql_clean($_GET['who'])."'"));
		if($a == $currentuser['id']) { die('No puedes seguir tus propios temas'); }
		break;
	case 'mi':
		$shout = mysql_fetch_row(mysql_query("SELECT author, deleted FROM mi WHERE id = '".mysql_clean($_GET['who'])."'"));
		if($shout[0] == $currentuser['id']){ die('No puedes seguir tus propios shouts'); }
		if($shout[1] == '1'){ die('El shout ha sido borrado'); }
		break;
}
if($_GET['follow'] == '1') {
	if(mysql_num_rows(mysql_query("SELECT id FROM `follows` WHERE user = '".$currentuser['id']."' && what = '".mysql_clean($_GET['what'])."' && who = '".mysql_clean($_GET['who'])."'"))) { die('Ya est&aacute;s siguiendo '.(substr($who, 0, 1) == 'e' ? 'ese' : 'esa').substr($who, 2)); }
	mysql_query("INSERT INTO `follows` (user, who, what, time) VALUES ('".$currentuser['id']."', '".mysql_clean($_GET['who'])."', '".mysql_clean($_GET['what'])."', '".time()."')");
	if($_GET['what'] == '1'){
		mysql_query("INSERT INTO activity (user, name, type, what, link, time) VALUES ('{$currentuser['id']}', '".mysql_clean($post['title'])."', '19', '{$post['id']}', '/posts/".mysql_clean($post['curl'])."/{$post['id']}/".mysql_clean(url($post['title'])).".html', '".time()."')") or die(mysql_error());
	}elseif($_GET['what'] == '2'){
		mysql_query("INSERT INTO `notifications` (user, what, link, type, who, time) VALUES ('".mysql_clean($_GET['who'])."', '".mysql_clean($_GET['who'])."', '/".$currentuser['nick']."', '2', '".$currentuser['id']."', '".time()."')");
		$us = mysql_fetch_row(mysql_query("SELECT nick, avatar, id FROM `users` WHERE id = '".mysql_clean($_GET['who'])."'"));
		mysql_query("INSERT INTO `activity` (user, type, name, link, what, time) VALUES ('".$currentuser['id']."', '9', '".$us[0]."', '".$us[1]."', '".$us[2]."', '".time()."')") or die(mysql_error());
	}elseif($_GET['what'] == '3'){ // comunidad
		$g = mysql_fetch_assoc(mysql_query("SELECT id, name, urlname FROM groups WHERE id = '".mysql_clean($_GET['who'])."'"));
		mysql_query("INSERT INTO activity (user, name, link, what, type, time) VALUES ('{$currentuser['id']}', '".mysql_clean($g['name'])."', '/comunidades/{$g['urlname']}', '{$g['id']}', '21', '".time()."')") or die(mysql_error());
		mysql_query("UPDATE `group_members` SET activity = activity+10 WHERE user = '".$currentuser['id']."' && `group` = '".mysql_clean($_GET['who'])."'");
	}elseif($_GET['what'] == '4'){
		mysql_query("UPDATE `group_members` SET activity = activity+3 WHERE user = '".$currentuser['id']."' && `group` = '".$gro."'");
	}
}else{
	if(!mysql_num_rows(mysql_query("SELECT id FROM `follows` WHERE user = '".$currentuser['id']."' && what = '".mysql_clean($_GET['what'])."' && who = '".mysql_clean($_GET['who'])."'"))) { die('No est&aacute;s siguiendo '.(substr($who, 0, 1) == 'e' ? 'ese' : 'esa').substr($who, 2)); }
    if($_GET['what'] == '1'){
		mysql_query("DELETE FROM activity WHERE user = '{$currentuser['id']}' && type = '19' && what = '".mysql_clean($_GET['who'])."'") or die(mysql_error());
	}elseif($_GET['what'] == '3') {
      mysql_query("UPDATE `group_members` SET activity = activity-10 WHERE user = '".$currentuser['id']."' && `group` = '".mysql_clean($_GET['who'])."'");
	  mysql_query("DELETE FROM activity WHERE user = '{$currentuser['id']}' && type = '21' && what = '".mysql_clean($_GET['who'])."'") or die(mysql_error());
    }elseif($_GET['what'] == '4') {
      mysql_query("UPDATE `group_members` SET activity = activity-3 WHERE user = '".$currentuser['id']."' && `group` = '".$gro."'");
    }
    mysql_query("DELETE FROM `follows` WHERE user = '".$currentuser['id']."' && what = '".mysql_clean($_GET['what'])."' && who = '".mysql_clean($_GET['who'])."'");
    mysql_query("DELETE FROM `notifications` WHERE what = '".mysql_clean($_GET['what'])."' && readed = '0' && user = '".mysql_clean($_GET['who'])."' && who = '".$currentuser['id']."'");
}
mysql_query("UPDATE `users` SET lastfollow = '".time().":".mysql_clean($_GET['what'])."' WHERE id = '".$currentuser['id']."'");
die('1');
?>