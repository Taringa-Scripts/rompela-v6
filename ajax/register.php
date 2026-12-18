<?php
// die('Registro cerrado');
include('../config.php');
include('../functions.php');
include('../recaptchav2.php');
include('../email_helper.php');
if(isLogged()) { jerror('No puedes acceder si est&aacute;s logeado'); }
//if(empty($_POST['username']) || empty($_POST['password']) || empty($_POST['email']) || empty($_POST['day']) || empty($_POST['month']) || empty($_POST['year']) || empty($_POST['recaptcha_response_field'])) { jerror('Has dejado alg&uacute;n campo en blanco'); }
/* recaptcha */
// $addr = mysql_clean($_SERVER['REMOTE_ADDR']);
// if(mysql_num_rows(mysql_query("SELECT id FROM users WHERE currentip = '$addr'")) || mysql_num_rows(mysql_query("SELECT id FROM ips WHERE ip = '$addr' || proxy = '$addr' || cbr = '$addr'"))){
	if(!$_POST['g-recaptcha-response']){
		jerror('Marque la casilla "No soy un robot"', 3);
	}
	// Captcha Nuevo (V2 Google "I'm not a robot")
	// BY BR
	$is_recaptcha_v2_valid = is_recaptcha_v2_valid();
	if(!$is_recaptcha_v2_valid) { jerror(array('g-recaptcha-response', 'Marque la casilla "No soy un robot".')); }

	$_POST['g-recaptcha-response'] = true;
	//$_POST['recaptcha_challenge_field'] = true;
// }
/* faltan datos */
if(!$_POST['username'] || !$_POST['password'] || !$_POST['email'] || !$_POST['day'] || !$_POST['month'] || !$_POST['year']){ jerror('Faltan campos'); }
$dac = false;
/* nacimiento */
$_POST['day'] = (int) $_POST['day'];
$_POST['month'] = (int) $_POST['month'];
if(strlen($_POST['year']) == 2) { $_POST['year'] = (int) '19'.$_POST['year']; }
if((($_POST['month'] == 2 && $_POST['day'] > 29) || (($_POST['month']%2) == 0 && $_POST['day'] > 30) || (($_POST['month']%2) != 0 && $_POST['day'] > 31)) || $_POST['month'] > 12 || $_POST['year'] > (date('Y')-$config['min_age']) || strlen($_POST['year']) != 4 || !preg_match('/^[0-9]+$/', $_POST['day']) || !preg_match('/^[0-9]+$/', $_POST['month']) || !preg_match('/^[0-9]+$/', $_POST['year'])) { jerror(array('year', 'La fecha de nacimiento no es v&aacute;lida')); }
/* nick */
if(strlen($_POST['username']) < 4 || strlen($_POST['username']) > 16) { jerror(array('username', 'El nick debe tener entre 4 y 16 caracteres')); }
if(!preg_match('/^[a-z0-9_\-]+$/i', $_POST['username'])) { jerror(array('username', 'El nick solo puede tener caracteres letras, n&uacute;meros y guiones (- y _, excepto &ntilde;)')); }
if(mysql_num_rows(mysql_query("SELECT id FROM `users` WHERE nick = '".mysql_clean($_POST['username'])."'"))) { jerror(array('username', 'El nick ya est&aacute; en uso')); }
/* contraseña */
if(strlen($_POST['password']) < 6 || strlen($_POST['password']) > 35) { jerror(array('password', 'La contras&ntilde; debe tener entre 6 y 32 caracteres')); }
/* email */
if(strlen($_POST['email']) > 35) { jerror(array('email', 'El email no puede tener m&aacute;s de 35 caracteres')); }
if(!preg_match('/^[a-z0-9_\.\-]{1,64}@[a-z0-9_\.\-]{1,255}\.([a-z]{2,3})+$/i', $_POST['email'])) { jerror(array('email', 'El email no es v&aacute;lido')); }
if(mysql_num_rows(mysql_query("SELECT id FROM `users` WHERE email = '".mysql_clean($_POST['email'])."'"))) { jerror(array('email', 'El email ya est&aacute; en uso')); }
// Bloquear emails de ciertas URL ^^
$blockedurls = array('@mailmetrash.com', '@yopmail.com','@yopmail.fr','@yopmail.net','@jetable.fr.nf','@nospam.ze.tc','@nomail.xl.cx','@mega.zik.dj','@speed.1s.fr','@cool.fr.nf','@courriel.fr.nf','@moncourrier.fr.nf','@monemail.fr.nf','@monmail.fr.nf','@10minutemail.com','@lhsdv.com','@dispostable','@spambox.us','@mailinator.com','@spamcero.com','@spambob.net','@dodgit.com','@spam.la','@spambob.net','@tempinbox.com','@spambox.us','@nowmymail.com','@guerrillamailblock.com','@bugmenot.com','@jetable.com','@Mierdamail.com','@mailnull.com','@thankyou2010.com','@trash2009.com','@mt2009.com','@trashymail.com','@mytrashmail.com','@tempemail.net','@slopsbox.com','@trashmail','@2prong.com','@garrifulio.mailexpire.com','@matinga.net','@disposableinbox.com','@fakeinbox.com','@prtnx.com','@pjjkp.com');
foreach($blockedurls as $url) {
	if(strpos($_POST['email'], $url) !== false){
		jerror(array('email', 'No se permiten emails '.$url));
		break;
	}
}
/* país y ciudad */
/*if(!mysql_num_rows(mysql_query("SELECT id FROM `countries` WHERE id = '".mysql_clean($_POST['pais'])."'"))) { die('pais:No existe el pa&iacute;s'); }
if(!mysql_num_rows(mysql_query("SELECT id FROM `provinces` WHERE id = '".mysql_clean($_POST['provincia'])."' && country = '".mysql_clean($_POST['pais'])."'"))) { die('provincia:No existe la provincia o no corresponde al pa&iacute;s'); }
if(empty($_POST['ciudad'])) {
	if(!mysql_num_rows(mysql_query("SELECT id FROM `cities` WHERE province = '".mysql_clean($_POST['provincia'])."'"))) {
		$_POST['ciudad'] = '0';
		$_POST['ciudad_text'] = 'Indefinido';
	} else {
		die('ciudad:Pon tu ciudad');
	}
} else {
	if(!mysql_num_rows($q = mysql_query("SELECT name FROM `cities` WHERE id = '".mysql_clean($_POST['ciudad'])."' && province = '".mysql_clean($_POST['provincia'])."'"))) { die('ciudad:La ciudad no existe o no corresponde a la provincia'); }
	$f = mysql_fetch_row($q);
	$_POST['ciudad_text'] = $f[0];
}
*/
/* terminos */
//if(!$_POST['terminos']) { die('terminos:Debes aceptar los terminos y condiciones'); }

// Obtener país de la IP
$country = '';
$api_url = 'http://ip-api.com/json/'.$_SERVER['REMOTE_ADDR'].'?fields=countryCode';
try {
	$ch = curl_init();

	curl_setopt($ch, CURLOPT_URL, $api_url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

	$country = curl_exec($ch);

	if($country) {
		$country = json_decode($country, true);
		$country = $country['countryCode'];
	} else {
		$country = 'CL';
	}
} catch(Exception $e) {
    error_log("ERROR EN LA API DE IPS DEL REGISTRO. POR FAVOR REVISAR.");
	$country = 'CL';
}

list($country) = mysql_fetch_row(mysql_query("SELECT id FROM countries WHERE code = '".mysql_clean($country)."'"));
if(empty($country)) $country = '81'; //Chile es el ID 81

$defrank = mysql_num_rows(mysql_query('SELECT id FROM users')) < 500 ? 1 : 0;

/* meter datos */
mysql_query("INSERT INTO `users` (name, nick, password, email, birth_day, birth_month, birth_year, reg_time, newsletter, avatar, country, rank) VALUES ('".mysql_clean($_POST['firstname'].' '.$_POST['lastname'])."', '".mysql_clean($_POST['username'])."', '".md5($_POST['password'])."', '".mysql_clean($_POST['email'])."', '".(strlen($_POST['day']) == 1 ? '0'.$_POST['day'] : $_POST['day'])."','".(strlen($_POST['month']) == 1 ? '0'.$_POST['month'] : $_POST['month'])."','".mysql_clean($_POST['year'])."','".time()."','".($_POST['suscribe'] ? '1' : '0')."', '0.gif', '$country', '$defrank')") or jerror(array('username', 'Ha ocurrido un error, contacta con un administrador'));
$uid = mysql_insert_id();
$addr = mysql_clean($_SERVER['REMOTE_ADDR']);
if($q1 = mysql_num_rows($q = mysql_query("SELECT nick FROM users WHERE currentip = '$addr'")) || mysql_num_rows($_q = mysql_query("SELECT u.nick FROM ips AS i LEFT JOIN users AS u ON u.id = i.user WHERE i.ip = '$addr' || i.proxy = '$addr' || i.cbr = '$addr'"))){
	$u = mysql_fetch_row($q1 ? $q : $_q);
	mysql_query("INSERT INTO admin_notes (message, author, `time`) VALUES ('Posibles clones: @".mysql_clean($_POST['username'])." y @".mysql_clean($u[0])."', '0', '".time()."')");
}
mysql_query("UPDATE `users` SET avatar = '0.gif?$uid' WHERE id = '$uid'");

/* confirmación por mail */
$c = array_merge(range('A', 'Z'), range('a', 'z'), range(0, 9));
$count = count($c)-1;
$r = mt_rand(12, 15);
for($i=1;$i<=$r;$i++) {
	$hash .= $c[mt_rand(0, $count)];
}

// Construir el mensaje HTML
$message = '<html><body>';
$message .= '<p>Hola <strong>'.$_POST['username'].'</strong>:</p>';
$message .= '<p>Te damos la bienvenida a '.$config['script_name'].'</p>';
$message .= '<p>Para finalizar con el proceso por favor confirma tu dirección de email haciendo click aquí:</p>';
$message .= '<p><a href="http://'.$_SERVER['HTTP_HOST'].'/registro-confirmar/'.$hash.'/'.str_replace('@', '/', $_POST['email']).'/">';
$message .= 'http://'.$_SERVER['HTTP_HOST'].'/registro-confirmar/'.$hash.'/'.str_replace('@', '/', $_POST['email']).'/</a></p>';
$message .= '<p>Antes de empezar a realizar comentarios e interactuar en la comunidad te recomendamos que visites el protocolo del sitio:</p>';
$message .= '<p><a href="http://'.$_SERVER['HTTP_HOST'].'/protocolo/">http://'.$_SERVER['HTTP_HOST'].'/protocolo/</a></p>';
$message .= '<p>Esperamos que disfrutes enormemente tu visita.</p>';
$message .= '<p>Muchas gracias!</p>';
$message .= '<p>Staff de '.$config['script_name'].'</p>';
$message .= '</body></html>';

try {
	send_mail(
		$_POST['email'],
		'Registro en '.$config['script_name'],
		$message
	);
	
	mysql_query("INSERT INTO `confirmemail` (email, hash, time) VALUES ('".mysql_clean($_POST['email'])."','".$hash."','".time()."')") or die(mysql_error());
	mysql_query("INSERT INTO activity (name, type, what, `time`) VALUES ('v5', '16', '$uid', '".time()."')") or die(mysql_error());
	
} catch (Exception $e) {
	error_log("Error enviando email de registro: " . $e->getMessage());
	jerror('No se pudo enviar el email de confirmación. Por favor, contacta con un administrador.');
}

if($dac) {
	$dact = '<br />Por motivos del host, te dejamos aqu&iacute;la URL de activaci&oacute;n:<br /><a href="http://'.$_SERVER['HTTP_HOST'].'/registro-confirmar/'.$hash.'/'.str_replace('@', '/', $_POST['email']).'/">http://'.$config['script_url'].'/registro-confirmar/'.$hash.'/'.str_replace('@', '/', $_POST['email']).'/</a>';
}
//die('Te has registrado en '.$config['script_name'].', una vez que confirmes el EMail que te hemos enviado podr&aacute;s logearte.<br />Es posible que el email tarde en llegar o llega a la carpeta de correo no deseado (spam).'.$dact);
//die('1:Te hemos enviado un correo a <b>'.htmlspecialchars($_POST['email']).'</b> con los &uacute;ltimos pasos para finalizar con el registro.<br /><br />Si en los pr&oacute;ximos minutos no lo encuentras en tu bandeja de entrada, por favor, revisa tu carpeta de correo no deseado, es posible que se haya filtrado.<br /><br />&iexcl;Muchas gracias!');
?>{"status":1,"data":""}