<?php
include('../config.php');
include('../functions.php');
if(!isLogged()){ jerror('Logeate'); }
$sa = $_REQUEST['sa'];
if(!$sa || !$_POST['id']){ jerror('Faltan datos'); }
if(!isAllowedTo('notes')){ jerror('A donde vas mangas verdes...'); }
if($sa != 'new' && $sa != 'delete' && $sa != 'edit' && $sa != 'edit2' && $sa != 'quote'){ jerror('Accion incorrecta'); }
if($sa == 'new') {
	$q = mysql_query("SELECT u.id FROM users AS u, ranks AS r WHERE r.permissions REGEXP '(^|,)showpanel($|,)' && r.permissions REGEXP '(^|,)notes($|,)' && u.id != '".$currentuser['id']."' && u.rank = r.id") or jerror(mysql_error());
	while(list($id) = mysql_fetch_row($q)) {
		$read .= ','.$id;
	}
	$read = substr($read, 1);
    $time = time();
	mysql_query("INSERT INTO `admin_notes` (author, message, time, `read`) VALUES ('".$currentuser['id']."', '".mysql_clean($_POST['id'])."', '".$time."', '".$read."')") or die('-->'.mysql_error().'-.-');
	mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '1', '1', '".time()."')") or die(mysql_error());
	jerror(array('id' => mysql_insert_id(), 'message' => bbcode($_POST['id'], true)), 1);
} elseif($sa == 'delete') {
	if(!mysql_num_rows($q = mysql_query("SELECT author FROM `admin_notes` WHERE id = '".mysql_clean($_POST['id'])."'"))){ jerror('Nota no valida'); }
	$note = mysql_fetch_assoc($q);
	if($note['author'] != $currentuser['id'] && $currentuser['rank'] != 8){ jerror('No es tu nota'); }
	mysql_query("DELETE FROM `admin_notes` WHERE id = '".mysql_clean($_POST['id'])."'");
	mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '1', '3', '".time()."')") or jerror(mysql_error());
	jerror('', 1);
} elseif($sa == 'edit') {
	if(!mysql_num_rows($q = mysql_query("SELECT author, message FROM `admin_notes` WHERE id = '".mysql_clean($_POST['id'])."'"))){ jerror('Nota no valida'); }
	$note = mysql_fetch_array($q);
	if($note['author'] != $currentuser['id'] && !isAllowedTo('editnotes')) { die('0No puedes editar la nota'); }
	die($note['message']);
} elseif($sa == 'edit2') {
	if(!preg_match('/^[0-9]+:.*$/', $_POST['id'])) { die('0Nota no valida'); }
	$ex = preg_split('/:/', $_POST['id'], 2);
	$id = mysql_clean($ex[0]);
	$message = mysql_clean($ex[1]);
	unset($ex);
	if(!mysql_num_rows($q = mysql_query("SELECT author, `read`, `edit` FROM `admin_notes` WHERE id = '".$id."'"))) { die('0Nota no valida'); }
	$note = mysql_fetch_array($q);
	if($note['author'] != $currentuser['id'] && !isAllowedTo('editnotes')) { die('0No es tu nota'); }
	$uq = mysql_query("SELECT u.id FROM users AS u, ranks AS r WHERE r.permissions REGEXP '(^|,)showpanel($|,)' && r.permissions REGEXP '(^|,)notes($|,)' && u.id != '".$currentuser['id']."' && u.rank = r.id") or die(mysql_error());
	while(list($u) = mysql_fetch_row($uq)) {
		if(preg_match('/(^|,)'.$currentuser['id'].'($|,)/', $note['read']) || preg_match('/(^|,)'.$currentuser['id'].'($|,)/', $note['read'])) { continue; }
		$edit .= ','.$u;
	}
	$edit = substr($edit, 1);
	mysql_query("UPDATE `admin_notes` SET message = '".$message."', `edit` = '".$edit."' WHERE id = '".$id."'") or die('->'.mysql_error());
	mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '1', '2', '".time()."')") or die(mysql_error());
	die(bbcode($message));
} else {
  if(!mysql_num_rows($q = mysql_query("SELECT author, message FROM `admin_notes` WHERE id = '".$_POST['id']."'"))) { die('{"error":"Nota no valida"}'); }
  $note = mysql_fetch_row($q);
  $a = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '".$note[0]."'"));
  die('[quote='.$a[0].']'.$note[1].'[/quote]');
}
?>