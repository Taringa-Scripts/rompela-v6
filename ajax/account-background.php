<?php
include('../config.php');
include('../functions.php');
if(!isLogged()){ jerror('No estás logueado'); }
if($_GET['sa'] == 'basic'){
	if(!preg_match('/^[a-f0-9]{6}+$/i', $_POST['bgcolor']) || ($_POST['repeat'] != '0' && $_POST['repeat'] != '1')){ jerror('Datos inv&aacute;lidos'); }
	mysql_query("UPDATE users SET bgcolor = '".mysql_clean($_POST['bgcolor'])."', bgrepeat = '{$_POST['repeat']}' WHERE id = '{$currentuser['id']}'");
	jerror((file_exists('../upload/backgrounds/bg_'.$currentuser['id'].'.jpg') ? URL.'/upload/backgrounds/bg_'.$currentuser['id'].'.jpg' : ''), '1');
}elseif($_GET['sa'] == 'delete-bg'){
	if(!file_exists('../upload/backgrounds/bg_'.$currentuser['id'].'.jpg')) jerror('No hay ning&uacute;n fondo subido.');
	unlink('../upload/backgrounds/bg_'.$currentuser['id'].'.jpg');
	jerror(1,1);
}else{ // upload bg
	if(!isset($_FILES['file'])) jerror('No has subido nada.');
	if(!is_uploaded_file($_FILES['file']['tmp_name'])) jerror('Ha ocurrido un error, o eres un lammer.');
	if($_FILES['file']['error'] != '0') jerror('Ha ocurrido un error en la subida del archivo, por favor utiliza otro.');
	$allowed = array(
		'mime' => array('image/gif', 'image/jpeg', 'image/pjpeg', 'image/png'),
		'exif' => array(IMAGETYPE_GIF, IMAGETYPE_JPEG, IMAGETYPE_PNG),
		'ext' => array('jpg', 'jpeg', 'png', 'gif')
	);
	$ext = explode('.', $_FILES['file']['name']);
	$ext = end($ext);
	$g = getimagesize($_FILES['file']['tmp_name']);
	if(!in_array($g['mime'], $allowed['mime']) || (function_exists('exif_imagetype') && !in_array(exif_imagetype($_FILES['file']['tmp_name']), $allowed['exif'])) || !in_array($ext, $allowed['ext'])) jerror('El archivo no es una im&aacute;gen v&aacute;lida.');
	if($g[0] > 2048 || $g[1] > 2048) jerror('La imagen es muy grande. &iquest;Quieres que tu perfil tarde horas en cargar? :/');
	$func = 'imagecreatefrom'.($ext == 'jpg' ? 'jpeg' : $ext);
	$img = $func($_FILES['file']['tmp_name']);
	$url = '../upload/backgrounds/bg_'.$currentuser['id'].'.jpg';
	imagejpeg($img, $url, 90);
	imagedestroy($img);
	jerror(URL.substr($url, 2).'?'.time(), 1);
}
?>