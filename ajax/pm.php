<?php
include('../config.php');
include('../functions.php');
isLogged() or jerror('Ten&eacute;s que estar logueado para realizar esta operaci&oacute;n');
switch($_GET['sa']){
	case 'last':
		$q = mysql_query("SELECT * FROM `pms` WHERE user_to = '".$currentuser['id']."' && deleted_to = '0' ORDER BY time DESC LIMIT 5") or jerror(mysql_error());
		$data = array();
		while($f = mysql_fetch_assoc($q)){
			$u = mysql_fetch_row(mysql_query("SELECT nick, avatar FROM `users` WHERE id = '".$f[($f['user_to'] == $currentuser['id'] ? 'user_from' : 'user_to')]."'"));
			$data[] = array(
				'unread' => ($f['readed_'.($f['user_to'] == $currentuser['id'] ? 'to' : 'from')] == '1' ? 0 : 1),
				'avatar' => AVATAR.'/48/'.$u[1],
				'nick' => $u[0],
				'id' => $f['id'],
				'subject' => htmlspecialchars($f['title']),
				'online' => (int) isOnline($f[($f['user_to'] == $currentuser['id'] ? 'user_from' : 'user_to')])
			);
			mysql_query("UPDATE pms SET readed_".($f['user_from'] == $currentuser['id'] ? 'from' : 'to')." = '1' WHERE id = '{$f['id']}'") or jerror(mysql_error());
		}
		jerror($data, 1);
		break;
	case 'compose':
		$subject = trim($_POST['subject']);
		$body = trim($_POST['body']);
		/* campos vacíos */
		if(!$_POST['to'] || empty($_POST['to']) || !$subject || !$body || ($currentuser['rank'] == 0 && !$_POST['recaptcha_response_field'] && !$_POST['recaptcha_challenge_field'])){ jerror('Debes completar todos los campos'); }
		/* antiflood */
		if(mysql_num_rows(mysql_query("SELECT id FROM `pms` WHERE user_from = '".$currentuser['id']."' && time > '".(time()-60)."'"))) { jerror('No puedes enviar tantos mensajes seguidos, prueba m&aacute;s tarde'); }
		/* comprobar si existe el usuario */
		if(!mysql_num_rows($q = mysql_query("SELECT id, blocked FROM `users` WHERE nick = '".mysql_clean($_POST['to'])."'"))){ jerror('El usuario al que tratas de enviar el mensaje no existe'); }
		/* auto-mensaje */
		if($u[0] == $currentuser['id']){ jerror('No es posible enviarse mensajes a s&iacute; mismo'); }
		/* recaptcha */
		if($currentuser['rank'] == 0){
			include('../recaptcha.php');
			$resp = recaptcha_check_answer($config['recaptcha_privatekey'], $_SERVER['REMOTE_ADDR'], $_POST['recaptcha_challenge_field'], $_POST['recaptcha_response_field']);
			if(!$resp->is_valid){ jerror('Debes completar correctamente las letras de verificaci&oacute;n'); }
		}
		$u = mysql_fetch_row($q);
		$u['blocked_array'] = (empty($u[1]) ? array() : explode(',', $u[1]));
		if(in_array($currentuser['id'], $u['blocked_array'])) { jerror('No puedes enviar el mensaje porque has sido bloqueado por el destinatario'); }
		mysql_query("INSERT INTO `pms` (user_to, user_from, title, message, time) VALUES ('".$u[0]."','".$currentuser['id']."','".mysql_clean($subject)."','".mysql_clean($body)."','".time()."')");
		jerror('', 1);
		break; /* break */
	case 'reply':
		$body = trim($_POST['body']);
		$id = (int) $_POST['id'];
		if(!$body || !$id || !mysql_num_rows($q = mysql_query("SELECT title, message, time, user_from FROM pms WHERE id = '$id' && user_to = '{$currentuser['id']}'"))){
			jerror('Faltan datos o no son correctos');
		}
		$q = mysql_fetch_row($q);
		$u = mysql_fetch_row(mysql_query("SELECT nick FROM users WHERE id = '{$q[3]}'"));
		$body = 'El '.udate('d.m.Y', $q[2]).' a las '.udate('H:i:s', $q[2]).', '.$u[0].' escribio:'."\n>".str_replace("\n", "\n> ", $q[1])."\n".$body;
		mysql_query("INSERT INTO `pms` (user_to, user_from, title, message, time) VALUES ('".$q[3]."','".$currentuser['id']."','RE: ".mysql_clean($q[0])."','".mysql_clean($body)."','".time()."')") or jerror(mysql_error());
		jerror('', 1);
		break; /* break */
	case 'compose-suggest':
		$data = array(); /* asdasd :B */
		$n = mysql_clean(substr($_REQUEST['q'], 0, 10));
		$q = mysql_query("SELECT u.id, u.nick, u.avatar, u.name, u.name_show FROM users AS u WHERE u.id != '{$currentuser['id']}' && (u.nick = '$n' || u.nick LIKE '$n%') LIMIT 15") or jerror(mysql_error());
		while($f = mysql_fetch_assoc($q)){
			$sl = showLevel($f['id']);
			$data[] = array('nick' => $f['nick'], 'avatar' => $f['avatar'], 'name' => ($sl >= $f['name_show'] ? htmlspecialchars($f['name']) : ''));
		}
		jerror($data, 1);
		break; /* break */
	case 'readed':
	case 'unreaded':
		$pms = explode(',', $_POST['ids']);
		foreach($pms as $key => $value){
			$value = (int) $value;
			if(!mysql_num_rows($q = mysql_query("SELECT user_from FROM `pms` WHERE (user_to = '".$currentuser['id']."' || user_from = '".$currentuser['id']."') && id = '$value'"))){
				continue;
			}
			$m = mysql_fetch_row($q);
			mysql_query("UPDATE `pms` SET ".($m[0] == $currentuser['id'] ? 'readed_from' : 'readed_to')." = '".($_GET['sa'] == 'readed' ? '1' : '0')."' WHERE id = '$value'") or jerror(mysql_error());
		}
		jerror('', 1);
		break; /* fewfew */
	case 'new-dir':
		if(!$_POST['folder_name']){ jerror('No has escrito un nombre para la carpeta'); }
		$alldir = (empty($currentuser['pm_dir']) ? array() : explode(':', $currentuser['pm_dir']));
		if(in_array($_POST['folder_name'], $alldir)){ jerror('Ya existe una carpeta con ese nombre'); }
		if(!preg_match('/^[a-z0-9]+$/i', $_POST['folder_name'])){ jerror('El nombre de carpeta solo puede incluir n&uacute;meros y letras (sin incluir tildes o &ntilde;)'); }
		$alldir[] = mysql_clean($_POST['folder_name']);
		mysql_query("UPDATE `users` SET pm_dir = '".implode(':', $alldir)."' WHERE id = '".$currentuser['id']."'");
		jerror('', 1);
		break;
	case 'rename-dir':
		$alldir = (empty($currentuser['pm_dir']) ? array() : explode(':', $currentuser['pm_dir']));
		if(!$_POST['folder'] || !$_POST['folder_name'] || !in_array($_POST['folder'], $alldir)){ jerror('Faltan datos o no son correctos (folder: '.$_POST['folder'].', folder_name: '.$_POST['folder_name'].')'); }
		if(!preg_match('/^[a-z0-9]+$/i', $_POST['folder_name'])){ jerror('El nombre de carpeta solo puede incluir n&uacute;meros y letras (sin incluir tildes o &ntilde;)'); }
		if(in_array($_POST['folder_name'], $alldir)){ jerror('Ya existe una carpeta con ese nombre'); }
        $ak = array_keys($alldir, $_POST['folder']);
        unset($alldir[$ak[0]]);
		$alldir[] = $_POST['folder_name'];
		mysql_query("UPDATE `users` SET pm_dir = '".implode(':', $alldir)."' WHERE id = '".$currentuser['id']."'");
		mysql_query("UPDATE `pms` SET dir_from = '".mysql_clean($_POST['folder_name'])."' WHERE user_from = '".$currentuser['id']."' && dir_from = '".mysql_clean($_POST['folder'])."'");
		mysql_query("UPDATE `pms` SET dir_to = '".mysql_clean($_POST['folder_name'])."' WHERE user_to = '".$currentuser['id']."' && dir_to = '".mysql_clean($_POST['folder'])."'");
		jerror('', 1);
		break;
	case 'delete-dir':
		$alldir = (empty($currentuser['pm_dir']) ? array() : explode(':', $currentuser['pm_dir']));
		if(!$_POST['folder'] || !in_array($_POST['folder'], $alldir)){ jerror('La carpeta no existe'); }
        $ak = array_keys($alldir, $_POST['folder']);
        unset($alldir[$ak[0]]);
		mysql_query("UPDATE `users` SET pm_dir = '".implode(':', $alldir)."' WHERE id = '".$currentuser['id']."'") or jerror(mysql_error());
		mysql_query("UPDATE `pms` SET dir_from = '0' WHERE user_from = '".$currentuser['id']."' && dir_from = '".mysql_clean($_POST['folder'])."'") or jerror(mysql_error());
		mysql_query("UPDATE `pms` SET dir_to = '0' WHERE user_to = '".$currentuser['id']."' && dir_to = '".mysql_clean($_POST['folder'])."'") or jerror(mysql_error());
		jerror('', 1);
		break;
	case 'move':
		$alldir = (empty($currentuser['pm_dir']) ? array() : explode(':', $currentuser['pm_dir']));
		if(!$_POST['folder'] || !in_array($_POST['folder'], $alldir)){ jerror('La carpeta no existe'); }
		$ex = explode(',', $_POST['ids']);
		foreach($ex as $key => $value){
			if(!mysql_num_rows($q = mysql_query("SELECT user_from FROM `pms` WHERE (user_to = '".$currentuser['id']."' OR user_from = '".$currentuser['id']."') AND id = '".mysql_clean($value)."'"))){ $error = true; continue; }
			$m = mysql_fetch_row($q);
			mysql_query("UPDATE `pms` SET ".($m[0] == $currentuser['id'] ? 'dir_from' : 'dir_to')." = '".mysql_clean($_POST['folder'])."' WHERE id = '".mysql_clean($value)."'");
		}
		if($error){ jerror('No todos los mensajes pudieron moverse...'); }
		jerror('', 1);
		break;
	case 'delete':
		$ex = explode(',', $_POST['ids']);
		$idtq = false;
		foreach($ex as $key => $value) {
			if(!mysql_num_rows($q = mysql_query("SELECT user_from, deleted_to, deleted_from FROM `pms` WHERE (user_to = '".$currentuser['id']."' OR user_from = '".$currentuser['id']."') AND id = '".mysql_clean($value)."'"))){ $error = true; continue; }
			$m = mysql_fetch_assoc($q);
			if($m[($m['user_from']==$currentuser['id'] ? 2 : 1)] == '1') {
				$m[($m['user_from']==$currentuser['id'] ? 2 : 1)] = '2';
				if($m['deleted_to'] == '2' && $m['deleted_from'] == '2') {
					mysql_query("DELETE FROM `pms` WHERE id = '".mysql_clean($value)."'");
					continue;
				}
			}
			$wd = ($m['user_from'] == $currentuser['id'] ? 'deleted_from' : 'deleted_to');
			$mq = "UPDATE `pms` SET ".$wd." = '".($m[$wd]=='1' ? '2' : '1')."' WHERE id = '".mysql_clean($value)."'";
			mysql_query($mq) or jerror(mysql_error());
		}
		jerror(($error ? 'No todos los mensajes pudieron eliminarse...' : ''), ($error ? 0 : 1));
		break;
	default:
		header('HTTP/1.1 404 Not found');
		break;
}
?>