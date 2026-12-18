<?php
//print_r($_POST);die;
include('../config.php');
mysql_query("DELETE FROM `recover_codes` WHERE time < '".(time()-86400)."'");
include('../functions.php');
include('../recaptchav2.php');
include('../email_helper.php'); // Añadido para PHPMailer
if($_POST['id'] && $_POST['key']){
	if(empty($_POST['password']) || empty($_POST['re_password'])) jerror('Faltan datos');
	if(!mysql_num_rows($q = mysql_query("SELECT email FROM `recover_codes` WHERE id = '".mysql_clean($_POST['id'])."' && code = '".mysql_clean($_POST['key'])."'"))) jerror('Los datos son incorrectos, o ya ha expirado el tiempo.');
	list($email) = mysql_fetch_row($q);
	if($_POST['password'] != $_POST['re_password']) jerror('Ambas contrase&ntilde;as deben ser iguales');
	mysql_query("UPDATE users SET password = '".md5($_POST['password'])."' WHERE email = '$email'") or jerror(mysql_error());
	mysql_query("DELETE FROM recover_codes WHERE id = '".mysql_clean($_POST['id'])."'") or jerror(mysql_error());
	jerror('Has cambiado tu contrase&ntilde;a satisfactoriamente, ser&aacute;s redireccionado a la p&aacute;gina principal en <span>10</span> segundos.', '1');
}
if(!$_POST['nick'] || !$_POST['g-recaptcha-response']) { jerror('Faltan datos'); }
if(isLogged()) { jerror('No estas logueado'); }
$type = filter_var($_POST['nick'], FILTER_VALIDATE_EMAIL) ? 'email' : 'nick';
if(!mysql_num_rows($u = mysql_query("SELECT email, id FROM `users` WHERE $type = '".mysql_clean($_POST['nick'])."'"))) { jerror('No hay ning&uacute;n usuario con este email'); }
$u = mysql_fetch_row($u);

$is_recaptcha_v2_valid = is_recaptcha_v2_valid();
if(!$is_recaptcha_v2_valid) { jerror('Por favor marque la casilla "No soy un robot".'); } 

$l = array_merge(range('0','9'), range('a', 'z'), range('A', 'Z'));
$c = count($l)-1;
do {
	$code = '';
	for($i=1;$i<=15;$i++) {
		$code .= $l[mt_rand(0, $c)];
	}
} while(mysql_num_rows(mysql_query("SELECT id FROM `recover_codes` WHERE code = '".$code."'")));
mysql_query("INSERT INTO `recover_codes` (email, code, time) VALUES ('".$u[0]."', '".$code."', '".time()."')");

// Construir mensaje HTML
$message = '<html><body>';
$message .= '<p>Hola,</p>';
$message .= '<p>Hemos recibido una petición para recuperar contraseña con este email. Si no la has pedido tú, ignora este email.</p>';
$message .= '<p>Para restablecer tu contraseña, accede al siguiente link:</p>';
$message .= '<p><a href="https://'.$config['script_url'].'/recuperar-clave/'.mysql_insert_id().'/'.$code.'/">';
$message .= 'https://'.$config['script_url'].'/recuperar-clave/'.mysql_insert_id().'/'.$code.'/</a></p>';
$message .= '<p>Saludos,<br>El staff de '.$config['script_name'].'</p>';
$message .= '</body></html>';

try {
    send_mail(
        $u[0],
        'Restablecer contraseña en '.$config['script_name'],
        $message
    );
    jerror('Hemos enviado un correo electr&oacute;nico a <strong>'.$u[0].'</strong> con los pasos para recuperar tu contraseña. &iexcl;Gracias!', 1);
} catch (Exception $e) {
    error_log("Error enviando email de recuperación: " . $e->getMessage());
    jerror('No se pudo enviar el email de recuperación. Por favor, contacta con un administrador.');
}

?>