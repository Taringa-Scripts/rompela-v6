<?php
include('../config.php');
include('../functions.php');
if(!isLogged()){ die('Tienes que estar logueado'); }
if(!isAllowedTo('banip')){ die('No tienes permisos para estar aqui'); }
if($_POST['action'] == 'ban'){
	if(!filter_var($_POST['ip'], FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)){ die('La IP ingresada no es correcta'); }
	$reason = empty($_POST['reason']) ? '-' : mysql_clean($_POST['reason']);
	$end = ctype_digit($_POST['end']) ? (int) $_POST['end'] : 0; // si no se usa con cuidado -> permanente
	if(!isset($_POST['p'])){
		$t = $_POST['t'];
		if($t == '0') $end *= 3600;
		elseif($t == '1') $end *= 86400;
		elseif($t == '2') $end *= 2592000;
		else $end *= 31104000;
		$end += time();
	}else{ $end = 0; }
	if(mysql_num_rows($q = mysql_query("SELECT u.nick, b.reason, b.end, b.time FROM banip AS b LEFT JOIN users AS u ON u.id = b.mod WHERE b.ip = '".mysql_clean($_POST['ip'])."'"))){
		$q = mysql_fetch_row($q);
		die('La IP ya se encuentra baneada.<br /><b>Moderador:</b> <a href="/perfil/'.$q[0].'">'.$q[0].'</a><br /><b>Razo&oacute;n:</b> '.htmlspecialchars($q[1]).'<br /><b>Fecha de baneo:</b> '.date('d/m/Y H:i:s', $q[3]).'<br /><b>Fin:</b> '.($q[2] == '0' ? 'Indefinido' : date('d/m/Y H:i:s', $q[2])));
	}
	mysql_query("INSERT INTO banip (`ip`, `mod`, `reason`, `end`, `time`) VALUES ('".mysql_clean($_POST['ip'])."', '{$currentuser['id']}', '$reason', '$end', '".time()."')") or die(mysql_error());
	echo('IP baneada '.($end ? ' hasta el '.date('d/m/Y H:i:s', $end) : ' permanentemente'));
	$ip = $_POST['ip'];
}else{
	$id = (int) $_POST['id'];
	if(!mysql_num_rows($f = mysql_query("SELECT ip FROM banip WHERE id = '{$id}'"))){ die('La IP no existe. &iquest;Se te habr&aacute;n adelantado?'); }
	list($ip) = mysql_fetch_row($f);
	mysql_query("DELETE FROM banip WHERE id = '{$id}'") or die(mysql_error());
	echo 1;
}
mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '10', '".($_POST['action'] == 'ban' ? '1' : '2').mysql_clean(htmlspecialchars($ip))."', '".time()."')") or die(mysql_error());
?>