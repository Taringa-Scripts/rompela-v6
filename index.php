<?php
//if(!in_array($_SERVER['REMOTE_ADDR'], array('209.45.97.36', '190.21.79.11', '83.33.180.152'))) die;

// Composer
require __DIR__ . '/vendor/autoload.php';

$timestart = microtime(true);
$memstart = round(memory_get_usage() / 1024,1);
// die('Estamos haciendo mejoras, volveremos en unos instantes');
require('config.php');
define($config['define'], true);
include('functions.php');
include('online.php'); // mira si esta online y hace $pstats
// PAGE
if(!$_GET['page'] || !file_exists('Pages/'.$_GET['page'].'.php') || $_GET['page'] == 'index') {
	$_GET['page'] = 'default';
}

/* title por defecto */
$txt['page_title'] = $config['script_name'].' - '.$config['script_desc'];
// Texts
include('Texts/'.$_GET['page'].'_'.$config['lang'].'.php');
if(substr($txt['page_title'], 0, strlen($config['script_name'])) !== $config['script_name']) $txt['page_title'] = $config['script_name'].' - '.$txt['page_title'];
include('Texts/header-footer_'.$config['lang'].'.php');
if(isLogged() && $_GET['page'] != 'post'){ mysql_query('UPDATE connected SET current_post = \'0\' WHERE time < \''.(time()-120).'\'') or die(mysql_error()); }
// Nuevo estilo
$newDesign = true; //in_array($_GET['page'], array('default', 'groups', 'mi', 'live', 'post', 'group-post', 'group', 'profile'));
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<meta name="keywords" content="<?=$config['script_name']?>,linksharing,descargas,noticias,juegos,noticias,peliculas" />
		<meta name="description" content="<? if(!$txt['description']){ ?><?=$config['script_name']?> es la comunidad virtual donde millones de usuarios comparten, evalúan y seleccionan día a día la mejor información que encuentran o generan por sus propios medios de diversas temáticas (links, imágenes, noticias, videos, etc.). Este sitio tiene una funcionalidad del tipo web 2.0 (los usuarios generan el contenido).<? }else{ echo $txt['description']; } ?>" />
		<meta name="robots" content="ALL" />
		<title><?=$txt['page_title'];?></title>
		<script type="text/javascript">
		var cdp = <?=(isAllowedTo('deleteposts') ? 'true' : 'false');?>,
			gyear = <?=date('Y');?>,
			min_age = <?=$config['min_age'];?>,
			currentptime = <?=time();?>,
			isLogged = <?=(isLogged() ? 'true' : 'false');?>,
			global_data = {url:'<?=URL?>'<?=(isLogged() ? ', uid:'.$currentuser['id'] : '')?>};
			<?if(isLogged()){ echo 'var uid = \'&uid='.$currentuser['id'].'\''; }
		?></script>
		<script src="//ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.min.js"></script>
		<script src="//ajax.googleapis.com/ajax/libs/jqueryui/1.8.16/jquery-ui.min.js"></script>
		<script type="text/javascript" src="<?=IMG?>/scripts.js?3"></script>
		<script type="text/javascript" src="<?=URL?>/js/liveweb.js?2"></script>
		<link rel="stylesheet" href="<?=IMG?>/style-t.css?2" type="text/css" />
		
		<?if($newDesign){ echo '<link rel="stylesheet" href="'.IMG.'/new-style.css?2" type="text/css" />'; }?>
		<link rel="stylesheet" href="<?=IMG?>/extras.css?2" type="text/css" />
		<link rel="stylesheet" href="<?=IMG?>/ui/ui.css?2" type="text/css" />
		

		<link rel="stylesheet" href="<?=IMG?>/style-p.css?2" type="text/css" />
		
		<link rel="apple-touch-icon" href="<?=IMG?>/apple-icon.png" />
		<link rel="shortcut icon" href="<?=URL?>/favicon.ico" type="image/x-icon" />
	</head><? flush(); /* #flush (hurry up CP!) */ ?>
	<body>
		<?php
		include('header.php');
		if($config['maintenance'] && !isAllowedTo('maintenance')){
			include('Pages/maintenance.php');
		}else{
			include('Pages/'.$_GET['page'].'.php');
		}
		include('footer.php');
		?>
		<a id="scroll-up"></a>
		<?=(isLogged() && $currentuser['rank'] == '8' ? '<br /><center>Memoria usada: '.(memory_get_usage() / 1024 - $memstart).' KB de '.(memory_get_usage(1) / 1024).' KB disponibles | Tiempo de ejecuci&oacute;n: '.(microtime(true) - $timestart).'</center>' : '')?>
	</body>
</html>