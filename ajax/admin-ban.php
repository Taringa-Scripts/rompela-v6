<?php
include('../config.php');
include('../functions.php');
if(!isLogged()) { die('0Logeate'); }
if(!$_POST['uid'] || $_POST['uid'] != $currentuser['id']) { die; }
if(!isAllowedTo('ban')) { die('0No tienes permisos'); }
if(ctype_digit($_POST['end'])) { $_POST['end'] = date('d-m-Y-H-i', $_POST['end']); }
if(!$_POST['sa'] || !$_POST['user'] || !$_POST['ac'] || !$_POST['st'] || !$_POST['end'] || !$_POST['reason']) { die('0Faltan datos'); }
if(($_POST['sa'] != 'check' && $_POST['sa'] != 'ban') || ($_POST['st'] != 'id' && $_POST['st'] != 'nick') || ($_POST['ac'] != '1' && $_POST['ac'] != '2') || ($_POST['end'] != 'permanent' && !preg_match('/^[0-9]{1,2}\-[0-9]{1,2}\-[0-9]{4}\-[0-9]{1,2}\-[0-9]{1,2}$/', $_POST['end']))) { die('0Datos incorrectos'); }
if($_POST['sa'] == 'check') {
	if(!mysql_num_rows($query = mysql_query("SELECT id, nick FROM `users` WHERE ".mysql_clean($_POST['st'])." = '".mysql_clean($_POST['user'])."'"))) { die('0El usuario no es correcto'); }
	$u = mysql_fetch_array($query);
	if($_POST['ac'] == '1') {
		$select = '<label class="btitle">Fin de baneo (dd/mm/aaaa hh:mm):</label>
		<input class="search-input ui-corner-all form-input-text box-shadow-soft binput" type="text" size="2" maxlength="2" name="eday" onkeyup="if(this.value.length == 2 && this.value > 31) { this.value = 31; } else if(this.value.length == 2 && this.value < 1) { this.value = 1; }" value="'.date('d').'" />
		/ <input class="search-input ui-corner-all form-input-text box-shadow-soft binput" type="text" size="2" maxlength="2" name="emonth" onkeyup="if(this.value.length == 2 && this.value > 12) { this.value = 12; } else if(this.value.length == 2 && this.value < 1) { this.value = 1; }" value="'.date('m').'" />
		/ <input class="search-input ui-corner-all form-input-text box-shadow-soft binput" type="text" size="4" maxlength="4" name="eyear" onkeyup="if(this.value.length == 4 && this.value < '.date('Y').') { this.value = '.date('Y').'; }" value="'.date('Y').'" />
		<input class="search-input ui-corner-all form-input-text box-shadow-soft binput" type="text" size="2" maxlength="2" name="ehour" onkeyup="if(this.value.length == 2 && this.value > 23) { this.value = 23; } else if(this.value.length == 2 && this.value < 0) { this.value = 0; }" value="'.date('H').'" />
		: <input class="search-input ui-corner-all form-input-text box-shadow-soft binput" type="text" size="2" maxlength="2" name="eminutes" onkeyup="if(this.value.length == 2 && this.value > 59) { this.value = 59; } else if(this.value.length == 2 && this.value < 1) { this.value = 1; }" value="'.date('i').'" />&nbsp;&nbsp;&nbsp;
		<label><input type="checkbox" name="permanent" onchange="$(\'.binput\').toggleClass(\'disabled\')" /> Permanente</label>
		<br />';
		if(isAllowedTo('ban_all')) {
			$ba = '<label><input type="checkbox" name="alli" onclick="if(this.checked) return confirm(\'¿Seguro que quieres usar el baneo total?\')" /> Baneo total</label>';
			$aTa = true;
		} else {
			$ba = '<input type="hidden" name="alli" />';
		}
		if(isAllowedTo('ban_lock')) {
			$bl = '<label><input type="checkbox" name="lock" onclick="if(this.checked) return confirm(\'¿Seguro que quieres usar el bloqueo?\')" /> Bloqueo</label>';
			$aTl = true;
		} else {
			$bl = '<input type="hidden" name="lock" />';
		}
		if(isset($aTa) && isset($aTl)) {
			$select .= '<br />';
		}
		$select .= $ba;
		if(isset($aTa) && isset($aTl)) {
			$select .= '&nbsp;&nbsp;';
		}
		$select .= $bl;
		$select .= '<label class="btitle">Raz&oacute;n:</label>
		<input class="search-input ui-corner-all form-input-text box-shadow-soft" type="text" name="reason" size="30" maxlength="50" />';
	} else {
		$bq = mysql_query("SELECT reason, end FROM `bans` WHERE user = '".$u['id']."' && active = '1'");
		if(mysql_num_rows($bq)) {
			$ban = mysql_fetch_array($bq);
			$select = '<strong>Fin de baneo:</strong> '.date('d/m/Y H:i', $ban['end']).'<br /><strong>Raz&oacute;n:</strong> '.$ban['reason'];
		} else {
			$select = '<div class="emptyData">El usuario no est&aacute; baneado.</div>';
		}
	}
	$select .= '<br /><br /><input type="submit" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" value="'.($_POST['ac'] == '1' ? 'Banear' : 'Desbanear').'" onclick="admin.ban.action = \'ban\'" />';
	die('<br /><hr />'.($_POST['st'] == 'id' ? '<strong>Nick:</strong> '.$u['nick'] : '<strong>ID:</strong> '.$u['id']).'SEP'.$select);
} else { //ac
	if($_POST['ac'] == '1') {
		if(!mysql_num_rows($uq = mysql_query("SELECT id, rank, currentip FROM `users` WHERE ".mysql_clean($_POST['st'])." = '".mysql_clean($_POST['user'])."'"))) { die('0No existe el usuario'); }
		$user = mysql_fetch_array($uq);
		if(mysql_num_rows(mysql_query("SELECT id FROM `bans` WHERE user = '".$user['id']."' && active = '1'"))) { die('0Ya ha sido baneado'); }
		if(!isAllowedTo('banadmins') && $user['rank'] == 8) { die('0Los moderadores no pueden banear a otros moderadores o administradores'); }
		if($_POST['end'] == 'permanent') {
			$end = '0';
		} else {
			$ex = explode('-', $_POST['end']);//strtotime('Y-m-d H:i')
			if($ex[0] < 1) { $ex[0] = 1; }
			if($ex[1] > 12) { $ex[1] = 12; } elseif($ex[1] < 1) { $ex[1] = 1; }
			if($ex[2] < date('Y')) { $ex[2] = date('Y'); }
			if($ex[1]%2 == 0) {
				if($ex[1] == 2) {
					if(($ex[2]%4 == 0) && (($ex[2]%100 != 0) || ($ex[2]%400 == 0))) {
						if($ex[0] > 29) { $ex[0] = 29; }
					} else {
						if($ex[0] > 28) { $ex[0] = 28; }
					}
				} else {
					if($ex[0] > 30) { $ex[0] = 30; }
				}
			} else {
				if($ex[0] > 31) { $ex[0] = 31; }
			}
			if($ex[3] > 23) { $ex[3] = 23; } elseif($ex[3] < 0) { $ex[3] = 0; }
			if($ex[4] > 59) { $ex[3] = 59; } elseif($ex[4] < 0) { $ex[4] = 0; }
			$end = strtotime($ex[2].'-'.$ex[1].'-'.$ex[0].' '.$ex[3].':'.$ex[4]);
		}
		mysql_query("INSERT INTO `bans` (user, ip, `mod`, end, `lock`, time, reason) VALUES ('".$user['id']."', '".$user['currentip']."', '".$currentuser['id']."', '".$end."', '".($_POST['lock'] && isAllowedTo('ban_lock') ? '1' : '0')."', '".time()."', '".mysql_clean($_POST['reason'])."')") or die('0'.mysql_error());
		mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '11', '{$user['id']}', '".time()."')") or die(mysql_error());
		//if($_POST['all'] && $currentuser['rank'] == 8) {
        if($_POST['end'] == 'permanent') {
            mysql_query("DELETE FROM `drafts` WHERE user = '".$user['id']."'");
            mysql_query("DELETE FROM `favorites` WHERE user = '".$user['id']."'");
            mysql_query("UPDATE `pms` SET deleted_to = '2' WHERE user_to = '".$user['id']."'");
            mysql_query("DELETE FROM `pms` WHERE deleted_from = '2' && deleted_to = '2'");
            //mysql_query("UPDATE `pms` SET deleted_to =..");       <--- tengo que revisar lo de borrar mps :/
        }
		if($_POST['all'] && isAllowedTo('ban_all')) {
		    mysql_query("DELETE FROM `pms` WHERE user_from = '".$user['id']."'");
			mysql_query("DELETE FROM `comments` WHERE author = '".$user['id']."'");
            mysql_query("DELETE FROM `group_comments` WHERE author = '".$user['id']."'");
			$qdp = mysql_query("SELECT id FROM `posts` WHERE author = '".$user['id']."'");
			while($fdp = mysql_fetch_row($qdp)) {
				$q = mysql_query("SELECT id FROM `comments` WHERE post = '".$fdp[0]."'");
				while($c = mysql_fetch_assoc($q)) {
					mysql_query("DELETE FROM `comment_complaints` WHERE comment = '".$c['id']."'");
					mysql_query("DELETE FROM `comment_votes` WHERE comment = '".$c['id']."'");
				}
				mysql_query("DELETE FROM `comments` WHERE post = '".$fdp[0]."'");
				mysql_query("DELETE FROM `complaints` WHERE post = '".$fdp[0]."'");
				mysql_query("DELETE FROM `favorites` WHERE post = '".$fdp[0]."'");
				mysql_query("DELETE FROM `follows` WHERE what = '1' && who = '".$fdp[0]."'");
				//mysql_query("DELETE FROM `notifications` WHERE (type = '3' || type = '1' || type = '6' || type = '1') && what = '".$fdp['id']."'");
				mysql_query("DELETE FROM `visits` WHERE post = '".$fdp[0]."'");
			}
			mysql_query("DELETE FROM `posts` WHERE author = '".$user['id']."'");
            $qdgp = mysql_query("SELECT id FROM `group_posts` WHERE author = '".$user['id']."'");
			while($fdgp = mysql_fetch_row($qdgp)) {
				$q = mysql_query("SELECT id FROM `group_comments` WHERE post = '".$fdgp[0]."'");
				/*while($c = mysql_fetch_assoc($q)) {
					mysql_query("DELETE FROM `comment_complaints` WHERE comment = '".$c['id']."'");
					mysql_query("DELETE FROM `comment_votes` WHERE comment = '".$c['id']."'");
				}*/
				mysql_query("DELETE FROM `group_comments` WHERE post = '".$fdgp[0]."'");
				//mysql_query("DELETE FROM `complaints` WHERE post = '".$fdgp[0]."'");
				//mysql_query("DELETE FROM `favorites` WHERE post = '".$fdgp[0]."'");
				mysql_query("DELETE FROM `follows` WHERE what = '4' && who = '".$fdgp[0]."'");
				//mysql_query("DELETE FROM `notifications` WHERE (type = '3' || type = '1' || type = '6' || type = '1') && what = '".$fdp['id']."'");
				mysql_query("DELETE FROM `visits` WHERE post = '".$fdgp[0]."'");
			}
			mysql_query("DELETE FROM `group_posts` WHERE author = '".$user['id']."'");
            $qgm = mysql_query("SELECT `group` FROM `group_members` WHERE user = '".$user['id']."'");
            while($gm = mysql_fetch_row($qgm)) {
              if(mysql_num_rows(mysql_query("SELECT id FROM `group_members` WHERE `group` = '".$gm[0]."'")) == 1) {
                mysql_query("DELETE FROM `groups` WHERE id = '".$gm[0]."'");
                //mysql_query("INSERT INTO `groups_history` (`group`, type, what, `mod`, time, title) VALUES('".$gm[0]."', '8', '".$gm[0]."', '".$currentuser['id']."', '".time()."', '".mysql_clean($name)."')");
              }
            }
            mysql_query("DELETE FROM `group_members` WHERE user = '".$user['id']."'");
        }
		die('1');
	} else if($_POST['ac'] == '2') {
		$uid = false;
		if($_POST['ban']) {
			if(!mysql_num_rows($log = mysql_query("SELECT user FROM `bans` WHERE id = '".mysql_clean($_POST['ban'])."' && active = '1'"))) { die('0No existe el que quieres desbanear o ya ha sido desbaneado'); }
			list($uid) = mysql_fetch_row($log);
			mysql_query("UPDATE `bans` SET active = '0', unban_time = '".time()."', unban_mod = '".$currentuser['id']."' WHERE id = '".mysql_clean($_POST['ban'])."'");
		} else {
			if(!mysql_num_rows($uq = mysql_query("SELECT id FROM `users` WHERE ".mysql_clean($_POST['st'])." = '".mysql_clean($_POST['user'])."'"))) { die('0No existe el usuario'); }
			$user = mysql_fetch_array($uq);
			if(!mysql_num_rows($b = mysql_query("SELECT id FROM `bans` WHERE user = '".$user['id']."' && active = '1'"))) { die('0No existe el que quieres desbanear o ya ha sido desbaneado'); }
			$ban = mysql_fetch_array($b);
			mysql_query("UPDATE `bans` SET active = '0', unban_time = '".time()."', unban_mod = '".$currentuser['id']."' WHERE id = '".$ban['id']."'");
			$uid = $user['id'];
		}
		if($uid) mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '12', '{$uid}', '".time()."')") or die(mysql_error());
		die('1');
	}
}
?>