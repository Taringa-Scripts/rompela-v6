<?php
if(!isset($_GET['id'], $_GET['px'], $_GET['ext']) || !ctype_digit($_GET['id']) || !ctype_digit($_GET['px']) || ($_GET['ext'] != 'jpg' && $_GET['ext'] != 'gif' && $_GET['ext'] != 'png')) { die('e'); }
$av = './upload/avatares/'.$_GET['id'].'.'.$_GET['ext'];
if(!file_exists($av)) {
	if(file_exists('./upload/avatares/a'.$_GET['px'].'_1.jpg')) {
		$img = imagecreatefromjpeg('./upload/avatares/a'.$_GET['px'].'_'.mt_rand(1, 5).'.jpg');
	} else {
		if(($_GET['px'] < 16 || ($_GET['px']-16) < (32-$_GET['px'])) && $_GET['px'] < 32) {
			$px = '16';
		} elseif(($_GET['px'] < 32 || ($_GET['px']-32) < (48-$_GET['px'])) && $_GET['px'] < 48) {
			$px = '32';
		} else {
			$px = '48';
		}
		$fimg = imagecreatefromjpeg('./upload/avatares/a'.$px.'_'.mt_rand(1, 5).'.jpg');
		$img = imagecreatetruecolor($_GET['px'], $_GET['px']);
		imagecopyresampled($img, $fimg, 0, 0, 0, 0, $_GET['px'], $_GET['px'], $px, $px);
	}
} else {
	$func = 'imagecreatefrom'.($_GET['ext'] == 'jpg' ? 'jpeg' : $_GET['ext']);
	$fimg = $func($av);
	$img = imagecreatetruecolor($_GET['px'], $_GET['px']);
	imagecopyresampled($img, $fimg, 0, 0, 0, 0, $_GET['px'], $_GET['px'], imagesx($fimg), imagesy($fimg));
}
header('Content-type: image/'.($_GET['ext'] == 'jpg' ? 'jpeg' : $_GET['ext']));
$func = 'image'.($_GET['ext'] == 'jpg' ? 'jpeg' : $_GET['ext']);
$func($img);
imagedestroy($img);
?>