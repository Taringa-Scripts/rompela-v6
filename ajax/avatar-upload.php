<?php
/* _FILES[file] -> file */
session_start();
include('../config.php');
include('../functions.php');
function jerror2($e){die(json_encode(array('error' => $e)));}
if(!isLogged()) { jerror2('Debes loguearte'); }

if(!is_dir('../upload')){ mkdir('../upload', 0777); }
if(!is_dir('../upload/avatares')){ mkdir('../upload/avatares', 0777); }
if(!is_dir('../upload/avatares/tmp')){ mkdir('../upload/avatares/tmp', 0777); }

// if(!$_SESSION['avurl']){
if($_GET['save']){
	if(!$_SESSION['avurl']) { jerror2('No has subido ning&uacute;n avatar'); }
	$ex = explode('.', $_SESSION['avurl']);
	switch($ex[(count($ex)-1)]) {
		case 'gif':
			$im = imagecreatefromgif($_SESSION['avurl']);
		break;
		case 'png':
			$im = imagecreatefrompng($_SESSION['avurl']);
		break;
		case 'jpg':
		case 'jpeg':
			$im = imagecreatefromjpeg($_SESSION['avurl']);
		break;
	}
	$s = getimagesize($_SESSION['avurl']); /* 0: width, 1: height */
	$ix = imagesx($im);
	$iy = imagesy($im);
	if($s[0] > 230 || $s[1] > 230){
		list($fx, $fy, $sx, $sy) = explode(',', $_GET['coords']);
		if(!ctype_digit($fx) || $fx > $ix) { jerror2('Las coordenadas no son correctas'); }
		if(!ctype_digit($fy) || $fy > $iy) { jerror2('Las coordenadas no son correctas'); }
		if(!ctype_digit($sx) || $sx > $ix) { jerror2('Las coordenadas no son correctas'); }
		if(!ctype_digit($sy) || $sy > $iy) { jerror2('Las coordenadas no son correctas'); }
		if($fx > $sx) { $c = $fx; $fx = $sx; $sx = $c; unset($c); }
		if($fy > $sy) { $c = $fy; $fy = $sy; $sy = $c; unset($c); }
		$w = $sx-$fx;
		$h = $sy-$fy;
	}else{
		$w = $s[0];
		$h = $s[1];
	}
	$img = imagecreatetruecolor($w, $h);
	imagecopyresampled($img, $im, 0, 0, $fx, $fy, $w, $h, $w, $h);
	if(mysql_num_rows($q = mysql_query("SELECT id, url FROM `avatares` WHERE user = '".$currentuser['id']."'"))){
		$a = mysql_fetch_row($q);
		@unlink($a[1]);
		mysql_query("DELETE FROM `avatares` WHERE id = '".$a[0]."'");
		mysql_query("UPDATE `users` SET avatar = '0.gif', percent = percent-2.5 WHERE id = '".$currentuser['id']."'");
	}
	mysql_query("INSERT INTO `avatares` (user) VALUES ('".$currentuser['id']."')");
	unlink($_SESSION['avurl']);
	switch($ex[(count($ex)-1)]){
		case 'gif':
			$i = mysql_insert_id().'.gif';
			$url = '../upload/avatares/'.$i;
			imagegif($img, $url);
		break;
		case 'png':
			$i = mysql_insert_id().'.png';
			$url = '../upload/avatares/'.$i;
			imagepng($img, $url);
		break;
		case 'jpg':
		case 'jpeg':
			$i = mysql_insert_id().'.jpg';
			$url = '../upload/avatares/'.$i;
			imagejpeg($img, $url);
		break;
	}
	mysql_query("UPDATE `avatares` SET url = '".$url."', img = '".$i."' WHERE id = '".mysql_insert_id()."'");
	mysql_query("UPDATE `users` SET avatar = '".$i."', percent = percent+2.5 WHERE id = '".$currentuser['id']."'");
	imagedestroy($im);
	imagedestroy($img);
	unset($_SESSION['avurl']);
	die(URL.'/avatares/120/'.$i);
}else{
	// datos
	if(!$_FILES['file']){ jerror2('No has enviado datos'); }
	// variables
	$maxw = 230;
	$maxh = 230;
	$maxsize = 1048576;
	// allowed
	$allowed = array('image/gif', 'image/jpeg', 'image/pjpeg', 'image/png');
	$allowedc = array(IMAGETYPE_GIF, IMAGETYPE_JPEG, IMAGETYPE_PNG);
	$allowede = array('gif', 'jpg', 'jpeg', 'png');
	// archivo subido?
	if(!is_uploaded_file($_FILES['file']['tmp_name'])){
		@unlink($_FILES['file']['tmp_name']);
		jerror2('Archivo incorrecto');
	}
	// error
	if($_FILES['file']['error'] != 0){
		@unlink($_FILES['file']['tmp_name']);
		jerror2('Hubo un error al subir el archivo');
	}
	// muy pesado
	if($_FILES['file']['size'] > $maxsize){
		@unlink($_FILES['file']['tmp_name']);
		jerror2('El archivo es demasiado pesado');
	}
	$g = getimagesize($_FILES['file']['tmp_name']);
	// no es una imagen valida
	if(!in_array($_FILES['file']['type'], $allowed) || !in_array(substr(strrchr(basename($_FILES['file']['name']), '.'), 1), $allowede) || !in_array($g['mime'], $allowed) || (function_exists('exif_imagetype') && !in_array(exif_imagetype($_FILES['file']['tmp_name']), $allowedc))){
		@unlink($_FILES['file']['tmp_name']);
		jerror2('El archivo no es una imagen v&aacute;lida');
	}
	list($width, $height) = $g;
	$dest = '../upload/avatares/tmp/'.$currentuser['id'].'_'.sha1_file($_FILES['file']['tmp_name']).strtolower(substr($_FILES['file']['name'], strrpos($_FILES['file']['name'], '.')));
	if(!move_uploaded_file($_FILES['file']['tmp_name'], $dest)){
		jerror2('No se pudo subir el archivo');
	}
	$_SESSION['avurl'] = $dest;
	if($width > $maxw || $height > $maxh) {
		if(($width-$maxw) > ($height-$maxh)) {//jerror2("$maxw<$maxh<1");
			$minusw = ($width-$maxw);
			$percent = ($minusw/$width)*100;
			$minush = $height/100*$percent;
		} elseif(($width-$maxw) < ($height-$maxh)) {  //jerror2("$maxw<$maxh<2");
			$minush = ($height-$maxh);
			$percent = ($minush/$height)*100;
			$minusw = $width/100*$percent;
		} else {                       //jerror2("$maxw<$maxh<3");
			$minusw = $minush = $width-$maxw;
		}
		$nwidth = $width-$minusw;
		$nheight = $height-$minush;
		$ex = explode('.', $dest);
		switch($ex[(count($ex)-1)]) {
			case 'gif':
				$im = imagecreatefromgif($dest);
			break;
			case 'png':
				$im = imagecreatefrompng($dest);
			break;
			case 'jpg':
			case 'jpeg':
				$im = imagecreatefromjpeg($dest);
			break;
		}
		$img = imagecreatetruecolor($nwidth, $nheight);
		imagecopyresampled($img, $im, 0, 0, 0, 0, $nwidth, $nheight, imagesx($im), imagesy($im));
		switch($ex[(count($ex)-1)]) {
			case 'gif':
				imagegif($img, $dest);
			break;
			case 'png':
				imagepng($img, $dest);
			break;
			case 'jpg':
			case 'jpeg':
				imagejpeg($img, $dest);
			break;
		}
		imagedestroy($im);
		imagedestroy($img);
	}
	@unlink($_FILES['file']['tmp_name']);
	die('{"error":"success"}');
}
/*if($_GET['save']) {
	if(!$_SESSION['avurl']) { jerror2('No has subido ning&uacute;n avatar'); }
	$ex = explode('.', $_SESSION['avurl']);
	switch($ex[(count($ex)-1)]) {
		case 'gif':
			$im = imagecreatefromgif($_SESSION['avurl']);
		break;
		case 'png':
			$im = imagecreatefrompng($_SESSION['avurl']);
		break;
		case 'jpg':
		case 'jpeg':
			$im = imagecreatefromjpeg($_SESSION['avurl']);
		break;
	}
	$s = getimagesize($_SESSION['avurl']); /* 0: width, 1: height * /
	$ix = imagesx($im);
	$iy = imagesy($im);
	if($s[0] > 230 || $s[1] > 230){
		list($fx, $fy, $sx, $sy) = explode(',', $_GET['coords']);
		if(!ctype_digit($fx) || $fx > $ix) { jerror2('Las coordenadas no son correctas'); }
		if(!ctype_digit($fy) || $fy > $iy) { jerror2('Las coordenadas no son correctas'); }
		if(!ctype_digit($sx) || $sx > $ix) { jerror2('Las coordenadas no son correctas'); }
		if(!ctype_digit($sy) || $sy > $iy) { jerror2('Las coordenadas no son correctas'); }
		if($fx > $sx) { $c = $fx; $fx = $sx; $sx = $c; unset($c); }
		if($fy > $sy) { $c = $fy; $fy = $sy; $sy = $c; unset($c); }
		$w = $sx-$fx;
		$h = $sy-$fy;
	}else{
		$w = $s[0];
		$h = $s[1];
	}
	$img = imagecreatetruecolor($w, $h);
	imagecopyresampled($img, $im, 0, 0, $fx, $fy, $w, $h, $w, $h);
	if(mysql_num_rows($q = mysql_query("SELECT id, url FROM `avatares` WHERE user = '".$currentuser['id']."'"))){
		$a = mysql_fetch_row($q);
		unlink($a[1]);
		mysql_query("DELETE FROM `avatares` WHERE id = '".$a[0]."'");
		mysql_query("UPDATE `users` SET avatar = '0.gif', percent = percent-2.5 WHERE id = '".$currentuser['id']."'");
	}
	mysql_query("INSERT INTO `avatares` (user) VALUES ('".$currentuser['id']."')");
	unlink($_SESSION['avurl']);
	switch($ex[(count($ex)-1)]){
		case 'gif':
			$i = mysql_insert_id().'.gif';
			$url = '../avatares/'.$i;
			imagegif($img, $url);
		break;
		case 'png':
			$i = mysql_insert_id().'.png';
			$url = '../avatares/'.$i;
			imagepng($img, $url);
		break;
		case 'jpg':
		case 'jpeg':
			$i = mysql_insert_id().'.jpg';
			$url = '../avatares/'.$i;
			imagejpeg($img, $url);
		break;
	}
	mysql_query("UPDATE `avatares` SET url = '".$url."', img = '".$i."' WHERE id = '".mysql_insert_id()."'");
	mysql_query("UPDATE `users` SET avatar = '".$i."', percent = percent+2.5 WHERE id = '".$currentuser['id']."'");
	imagedestroy($im);
	imagedestroy($img);
} elseif($_POST['del']) {
	if(!$_SESSION['avurl']) { jerror2('No has subido ning&uacute;n avatar'); }
	unlink($_SESSION['avurl']);
	$q = mysql_query("SELECT img FROM `avatares` WHERE user = '".$currentuser['id']."'");
	if(!mysql_num_rows($q)) {
		die(URL.'/avatares/120/0.gif');
	} else {
		$a = mysql_fetch_row($q);
		die(URL.'/avatares/120'.$a[0]);
	}
} else {
	if(!$_FILES['file']){ jerror2('No has enviado datos'); }
	$maxw = 230;
	$maxh = 230;
	$maxsize = 1048576;
	$allowed = array('image/gif', 'image/jpeg', 'image/pjpeg', 'image/png');
	$allowedc = array(IMAGETYPE_GIF, IMAGETYPE_JPEG, IMAGETYPE_PNG);
	$allowede = array('gif', 'jpg', 'jpeg', 'png');
	if(!is_uploaded_file($_FILES['file']['tmp_name'])){
		@unlink($_FILES['file']['tmp_name']);
		jerror2('Archivo incorrecto');
	}
	if($_FILES['file']['error'] != 0){
		@unlink($_FILES['file']['tmp_name']);
		jerror2('Hubo un error al subir el archivo');
	}
	if($_FILES['file']['size'] > $maxsize){
		@unlink($_FILES['file']['tmp_name']);
		jerror2('El archivo es demasiado pesado');
	}
	if(!in_array($_FILES['file']['type'], $allowed)){
		@unlink($_FILES['file']['tmp_name']);
		jerror2('El archivo no es una imagen v&aacute;lida');
	}
	if(!in_array(substr(strrchr(basename($_FILES['file']['name']), '.'), 1), $allowede)){
		@unlink($_FILES['file']['tmp_name']);
		jerror2('El archivo no es una imagen v&aacute;lida');
	}
	list($width, $height) = getimagesize($_FILES['file']['tmp_name']);
	$dest = 'avatares/tmp/'.sha1_file($_FILES['file']['tmp_name']).strtolower(substr($_FILES['file']['name'], strrpos($_FILES['file']['name'], '.')));
	if(!move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
		jerror2('No se pudo subir el archivo');
	} else {
		$orurl = $dest;
		$_SESSION['avurl'] = $dest;
		if($width > $maxw || $height > $maxh) {
			if(($width-$maxw) > ($height-$maxh)) {//jerror2("$maxw<$maxh<1");
				$minusw = ($width-$maxw);
				$percent = ($minusw/$width)*100;
				$minush = $height/100*$percent;
			} elseif(($width-$maxw) < ($height-$maxh)) {  //jerror2("$maxw<$maxh<2");
				$minush = ($height-$maxh);
				$percent = ($minush/$height)*100;
				$minusw = $width/100*$percent;
			} else {                       //jerror2("$maxw<$maxh<3");
				$minusw = $minush = $width-$maxw;
			}
			$nwidth = $width-$minusw;
			$nheight = $height-$minush;
			$ex = explode('.', $dest);
			switch($ex[(count($ex)-1)]) {
				case 'gif':
					$im = imagecreatefromgif($dest);
				break;
				case 'png':
					$im = imagecreatefrompng($dest);
				break;
				case 'jpg':
				case 'jpeg':
					$im = imagecreatefromjpeg($dest);
				break;
			}
			$img = imagecreatetruecolor($nwidth, $nheight);
			imagecopyresampled($img, $im, 0, 0, 0, 0, $nwidth, $nheight, imagesx($im), imagesy($im));
			switch($ex[(count($ex)-1)]) {
				case 'gif':
					imagegif($img, $dest);
				break;
				case 'png':
					imagepng($img, $dest);
				break;
				case 'jpg':
				case 'jpeg':
					imagejpeg($img, $dest);
				break;
			}
			imagedestroy($im);
			imagedestroy($img);
		}
		@unlink($_FILES['file']['tmp_name']);
		die('{"msg":"'.$orurl.'"}');
	}
}
*/
?>