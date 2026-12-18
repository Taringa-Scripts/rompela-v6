<?php
include('../config.php');
include('../functions.php');
isLogged() or jerror('No est&aacute;s logueado');
error_reporting(0);
include('../class/curl.php');
switch($_GET['sa']){
	case 'data-add':
		if(mysql_num_rows($q = mysql_query("SELECT `id`, `url`, `title`, `desc` FROM url WHERE url = '".mysql_clean($_POST['url'])."' LIMIT 1"))){
			$data = mysql_fetch_assoc($q);
			$url = parse_url($data['url']);
			$data['favicon'] = 'http://www.google.com/s2/favicons?domain='.$url['host'];
		}else{
			$url = parse_url($_POST['url']) or jerror('La url no es v&aacute;lida');
			if(!$url['host']){ jerror('La url no es v&aacute;lida'); }
			if(!$url['path'] && !$url['query']){ jerror('Debes ingresar la URL completa'); }
			$url['scheme'] = strtolower($url['scheme']);
			if($url['scheme'] != 'http' && $url['scheme'] != 'https'){ jerror('La url no es v&aacute;lida'); }
			$c = new cURL();
			$title = $c->url_get_title($_POST['url'], '', false) or jerror('La URL no es v&aacute;lida o no existe');
			$data = array(
				'id' => null,
				'url' => htmlspecialchars($_POST['url']),
				'title' => strip_tags(htmlspecialchars_decode($title)),
				'desc' => $c->url_get_desc($_POST['url']),
				'favicon' => 'http://www.google.com/s2/favicons?domain='.$url['host']
			);
			mysql_query("INSERT INTO url (`url`, `title`, `desc`, `time`) VALUES ('".mysql_clean($_POST['url'])."', '".mysql_clean($data['title'])."', '".mysql_clean($data['desc'])."', '".time()."')") or jerror(mysql_error());
			$data['id'] = mysql_insert_id();
		}
		jerror($data, 1);
		break;
	default:
		header('HTTP/1.1 404 Not Found');
		die;
		break;
}
?>