<?php
if(!$_GET['_']) { die; }    // GREAT 8 - MOD 9
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('0Logeate'); }
if(!$_GET['uid'] || $_GET['uid'] != $currentuser['id']) { die; }
if(!$_GET['sa'] || !$_GET['user'] || !$_GET['st']) { die('0Faltan datos'); }
if(!isAllowedTo('changerank')) { die('0A donde vas mangas verdes...'); }
if(($_GET['sa'] != 'check' && $_GET['sa'] != 'change') || ($_GET['st'] != 'id' && $_GET['st'] != 'nick')) { die('0Acci&oacute;n incorrecta'); }
if($_GET['sa'] == 'check') {
	if(!mysql_num_rows($query = mysql_query("SELECT id, nick, rank FROM `users` WHERE ".mysql_clean($_GET['st'])." = '".mysql_clean($_GET['user'])."'"))) { die('0El usuario no es correcto'); }
	$u = mysql_fetch_array($query);
	$select = '<label class="btitle">Nuevo rango:</label>
	<select name="rank" style="width:250px;font-size:11pt;padding:3px">';
	$q = mysql_query("SELECT id, name FROM `ranks` ORDER BY id ASC");
	while($r = mysql_fetch_array($q)) {
			$select .= '<option value="'.$r['id'].'"';
			if($u['rank'] == $r['id']) { $select .= ' selected'; }
			$select .= '>'.$r['name'].'</option>';
	}
	$select .= '</select>
	<br /><br />
	<input type="submit" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" value="Cambiar rango" onclick="admin.rank.action = \'change\'" />';
	//die(($_GET['st'] == 'id' ? 'Nick: '.$u['nick'] : 'ID: '.$u['id']).'SEP'.$select);
	die('<br /><hr />'.($_GET['st'] == 'id' ? '<strong>Nick:</strong> '.$u['nick'] : '<strong>ID:</strong> '.$u['id']).'SEP'.$select);
} else {
	if(!mysql_num_rows($nrq = mysql_query("SELECT name FROM `ranks` WHERE id = '".mysql_clean($_GET['rank'])."'"))) { die('0El rango no es v&aacute;lido'); }
	if(!mysql_num_rows($query = mysql_query("SELECT id, rank FROM `users` WHERE ".mysql_clean($_GET['st'])." = '".mysql_clean($_GET['user'])."'"))) { die('0El usuario no es correcto'); }
	$u = mysql_fetch_array($query);
	list($cr) = mysql_fetch_row(mysql_query("SELECT name FROM ranks WHERE id = '{$u['rank']}'"));
	list($nr) = mysql_fetch_row($nrq);
	mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '6', '{$u['id']}<-->".mysql_clean($cr)."<-->".mysql_clean($nr)."', '".time()."')") or die('0'.mysql_error());
	mysql_query("UPDATE `users` SET rank = '".mysql_clean($_GET['rank'])."' WHERE id = '".$u['id']."'");
    if($_GET['rank'] == 3 || $_GET['rank'] == 6) {
      $m = ($_GET['rank'] == 3 ? '8' : '9');
      if(!mysql_num_rows(mysql_query("SELECT id FROM `medals` WHERE user = '".$u['id']."' && medal = '".$m."'"))) {
        mysql_query("INSERT INTO `medals` (user, medal, time) VALUES ('".$u['id']."', '".$m."', '".time()."')");
      }
    }
	die('1');
}
?>