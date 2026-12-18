<?php
// br: agregué el deprecated para que no moleste con lo de mysql en php 5.6
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_WARNING);
date_default_timezone_set('UTC');

/* SMTP PHPMAILER */
// Agregado por BR 22-02-2025

$config['smtp_host'] = 'mail.rompela.net';
$config['smtp_port'] = 587;
$config['smtp_user'] = 'noreply@rompela.net';
$config['smtp_pass'] = 'E)jR2?~BG{7@';
$config['smtp_crypto'] = ''; // Opciones: '', 'ssl', 'tls'
$config['smtp_from_email'] = 'noreply@rompela.net';
$config['smtp_from_name'] = 'Rompela';

// Configuraciones adicionales
$config['smtp_charset'] = 'UTF-8';           // Codificación de caracteres
$config['smtp_debug'] = 0;                   // Nivel de debug (0-4)
$config['smtp_timeout'] = 30;                // Tiempo de espera en segundos
$config['smtp_keep_alive'] = false;          // Mantener conexión viva
$config['smtp_priority'] = 3;                // Prioridad del email (1-5)
$config['smtp_wordwrap'] = 76;              // Largo máximo de línea
$config['smtp_verify_peer'] = false;         // Verificar certificado SSL
$config['smtp_allow_empty'] = false;        // Permitir mensajes vacíos
$config['smtp_default_charset'] = 'UTF-8';  // Charset por defecto

/* MySQL Connection */
$config['db_server'] = 'localhost';
$config['db_user'] = 'rompelan';
$config['db_password'] = 'axPZlHaYQlrEKp1xQOJNukl1rjxdmn';
$config['db_name'] = 'rompelan_v5';

/* Script Configuration */
$config['script_url'] = 'rompela.net'; //esto no estaba pero se usa en algunosarchivos
$config['script_name'] = 'Rompela!'; // Nombre del script
$config['script_name2'] = 'Rompela'; // Nombre del script SIN SIGNOS como !, *, etc.
$config['script_sl'] = 'R!';
$config['script_desc'] = 'Rompiendo las reglaS'; // Descripción del script
define('URL', 'https://rompela.net');
define('IMG', 'https://rompela.net/img');
define('AVATAR', 'https://rompela.net/avatares');
$config['lang'] = 'spanish'; // Idioma del script
$config['cookie_name'] = 'wsc'; // Nombre de la cookie
$config['define'] = 'define'; // Nombre para comprobar que pasa por el index

$config['dmca_email'] = 'denuncias@rompela.net'; // EMail para la pagina DMCA (br mod)


// DEBEN SER KEYS RECAPTCHA V2!!
$config['recaptcha_privatekey'] = '6Ldrqt8qAAAAAA8ml2BdxBPkc-EYJurKfFymAPWg'; // Key PRIVADA para recaptcha
$config['recaptcha_publickey'] = '6Ldrqt8qAAAAAEGMLd5ok4eBYdgewkmGt5vw9pAC'; // Key PÚBLICA para recaptcha

$config['min_age'] = 1; // Edad minima

// OLD!!, EN LAS FUNCIONES NUEVAS USAREMOS LA CONFIGURACION DEL SMTP
$config['noreply_email'] = 'lol@lol.com'; // EMail, si no existe puede dar problemas

$config['rev'] = '2';
// MANTENIMIENTO
// = true; Activado
// = false; Desactivado
$config['maintenance'] = false;
$config['maintenance_text'] = '<span style="font-weight: bold;">Estamos realizando algunas mejoras en el sistema, volveremos en unos minutos..</span><br />'; // Mensaje a mostrar durante el mantenimiento
// Conexion a la db
$connection = mysql_connect($config['db_server'], $config['db_user'], $config['db_password']) or die('Ha ocurrido un error, reintentalo en unos instantes');
mysql_select_db($config['db_name'], $connection);
?>