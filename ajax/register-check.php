<?php
include('../config.php');
include('../functions.php');
if(!$_GET['username'] && !$_GET['email'] && !$_GET['date']) { jerror('Error'); }
if($_GET['username']){
    if(mysql_num_rows(mysql_query("SELECT * FROM `users` WHERE nick = '".mysql_clean($_GET['username'])."'"))) { jerror('El nombre de usuario ya est&aacute; en uso'); }
}elseif($_GET['date']){
	$d = explode(' ', $_GET['date']);
	checkdate($d[1], $d[0], $d[2]) or jerror('La fecha no es v&aacute;lida');
} elseif($_GET['email']) {
    if(mysql_num_rows(mysql_query("SELECT * FROM `users` WHERE email = '".mysql_clean($_GET['email'])."'"))) { jerror('El email ya est&aacute; en uso'); }
}else{
	jerror('Hubo un error al intentar procesar lo solicitado');
}
?>{"status":1,"data":"OK"}