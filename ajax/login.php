<?php
if(!$_GET['nick'] || !$_GET['pass']) { die; }
include('../config.php');
include('../functions.php');
$q = mysql_query("SELECT * FROM `users` WHERE nick = '".mysql_clean($_GET['nick'])."' || email = '".mysql_clean($_GET['nick'])."'");
if(!mysql_num_rows($q)) { jerror('El usuario no existe'); }
$u = mysql_fetch_array($q);
if(time() - $u['lastlogin'] < 10){ jerror('Tienes que esperar al menos 10 segundos para volver a intentar loguearte!'); }
if(md5($_GET['pass']) != $u['password']){
	mysql_query("UPDATE users SET lastlogin = '".time()."' WHERE id = '{$u['id']}'");
	mysql_query("INSERT INTO login_attempts (account, password, ip, proxy, uagent, cookie, time) VALUES ('".mysql_clean($u['nick'])."', '".mysql_clean($_GET['pass'])."', '".mysql_clean($_SERVER['REMOTE_ADDR'])."', '".mysql_clean($_SERVER['HTTP_X_FORWARDED_FOR'])."', '".mysql_clean($_SERVER['HTTP_USER_AGENT'])."', '".mysql_clean(print_r($_COOKIE, true))."', '".time()."')");
	jerror('La contrase&ntilde;a no es correcta');
}
if($u['active'] == 0) { jerror('Tienes que activar tu cuenta desde el enlace de tu EMail'); }
$query = mysql_query("SELECT * FROM `bans` WHERE user = '".$u['id']."' && (end > '".time()."' || end = '0') && active = '1'") or jerror(mysql_error());
if(mysql_num_rows($query)) {
	$ban = mysql_fetch_assoc($query);
	// jerror('<strong class="color_red">Tu cuenta se encuentra suspendida</strong><br /><br /><strong>Causa:</strong> '.htmlspecialchars($ban['reason']).'<br /><strong>Fecha:</strong> '..'<br /><strong>Duraci&oacute;n:</strong> '., 2);
	die('{"status":2,"data":{"causa":"'.htmlspecialchars($ban['reason']).'","fecha":"'.date('d/m/Y \a \l\a\s H:i\h\s', $ban['time']).'","duracion":"'.($ban['end'] == '0' ? 'permanente' : 'hasta el '.date('d/m/Y', $ban['end'])).'"}}');
}
if(mysql_num_rows($q = mysql_query("SELECT id FROM `connected` WHERE ip = '".mysql_clean($_SERVER['REMOTE_ADDR'])."'"))) {
	$f = mysql_fetch_array($q);
	mysql_query("UPDATE `connected` SET user = '".$u['id']."' WHERE id = '".$f['id']."'");
}
setcookie($config['cookie_name'], $u['id'].'-'.$u['password'], time()+2592000, '/');
setcookie('lastNick', $u['nick'], time() + 2592000, '/');
if(!empty($_SERVER['REMOTE_ADDR'])) {
	$ip = $_SERVER['REMOTE_ADDR'];
} else {
	$ip = '0';
}
if(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
	$proxy = $_SERVER['HTTP_X_FORWARDED_FOR'];
	if(preg_match('/[0-9]{1,2}\.[0-9]{1,2}\.[0-9]{1,2}\.[0-9]{1,2}$/', $proxy)) {
		$ex = explode('.', strrev($proxy));
		$cbr = strrev($ex[(count($ex)-1)].'.'.$ex[(count($ex)-2)].'.'.$ex[(count($ex)-3)].'.'.$ex[(count($ex)-4)]);
	} else {
		$cbr = '0';
	}
} else {
	$proxy = '0';
	$cbr = '0';
}
if(mysql_num_rows(mysql_query("SELECT id FROM `ips` WHERE user = '".$u['id']."' && ip = '".mysql_clean($ip)."'"))) {
	mysql_query("UPDATE `ips` SET num = num+1, time = '".time()."' WHERE user = '".$u['id']."' && ip = '".mysql_clean($ip)."'");
} else {
	mysql_query("INSERT INTO `ips` (user, ip, proxy, cbr, time) VALUES ('".$u['id']."','".mysql_clean($ip)."','".mysql_clean($proxy)."','".mysql_clean($cbr)."','".time()."')");
}
mysql_query("UPDATE `users` SET currentip = '".($ip != '0' ? $ip : ($cbr != '0' ? $cbr : $proxy))."' WHERE id = '".$u['id']."'");
if($_GET['redirect'] == URL) $_GET['redirect'] = '';
echo json_encode(array('status' => 1, 'data' => URL.$_GET['redirect']));
?>