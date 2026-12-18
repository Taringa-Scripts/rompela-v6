<?php
if($_GET['_']) {
	if(!$_GET['last'] || !preg_match('/^[0-9]+$/', $_GET['last'])) { die('0'); }
	include('../config.php');
	include('../functions.php');
}

if(!$_GET['_']) {
	$fq = mysql_query("SELECT id FROM `notifications` WHERE user = '".$currentuser['id']."' && readed = '1' ORDER BY time DESC LIMIT 1");
	list($id) = mysql_fetch_row($fq);
	$query = mysql_query("SELECT * FROM `notifications` WHERE user = '".$currentuser['id']."' && readed = '0' && id > '".$id."' ORDER BY time DESC");
	if(mysql_num_rows($query) < 5) {
		$query = mysql_query("SELECT * FROM `notifications` WHERE user = '".$currentuser['id']."' ORDER BY time DESC LIMIT 5");
	}
	$notirows = mysql_num_rows(mysql_query("SELECT id FROM `notifications` WHERE user = '".$currentuser['id']."' && readed = '0'"));
	echo '<script type="text/javascript">var noti_last = \''.($notirows ? $id : '0').'\';var noti_alert_time = setInterval(\'noti_alert_animate();\', 10000);</script>';
} else {
	$query = mysql_query("SELECT * FROM `notifications` WHERE user = '".$currentuser['id']."' && readed = '0' && id > '".mysql_clean($_GET['last'])."' ORDER BY time DESC");
	if(!mysql_num_rows($query)) { die('0'); }
	if(mysql_num_rows($query) < 5) {
		$query = mysql_query("SELECT * FROM `notifications` WHERE user = '".$currentuser['id']."' ORDER BY time DESC LIMIT 5");
	}
		echo mysql_num_rows(mysql_query("SELECT id FROM `notifications` WHERE user = '".$currentuser['id']."' && readed = '0'")).',';
}
if(mysql_num_rows($query)) {
	while($noti = mysql_fetch_assoc($query)) {
	    if($noti['whot'] == '0') {
		    list($n) = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '".$noti['who']."'"));
        }
        $g = 'o';
        switch($noti['type']) {
          case '0':
            $m = mysql_fetch_row(mysql_query("SELECT type FROM `medals_data` WHERE id = '".$noti['what']."'"));
            $img = $m[0];
            $text = 'has ganado una medalla';
          break;
          case '1':
            $img = 'sprite-recomendar-p';
            $text = 'te recomienda este <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">post</a>';
          break;
          case '2':
            $img = 'sprite-follow';
            $text = 'te est&aacute; siguiendo';
          break;
          case '3':
            $img = 'sprite-document-text-image';
            $text = 'cre&oacute; un <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">post</a>';
          break;
          case '4':
            $img = 'sprite-block';
            $text = 'cre&oacute; un <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">tema</a>';
          break;
          case '5':
            $img = 'sprite-block';
            $ex = explode('/', $noti['link']);
            $r = mysql_fetch_row(mysql_query("SELECT name FROM `groups` WHERE urlname = '".mysql_clean($ex[2])."'"));
            $text = 'cre&oacute; un <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">tema</a> en una <a title="'.htmlspecialchars($r[0]).'" href="/comunidades/'.$ex[2].'/">comunidad</a>';
          break;
          case '6':
            $img = 'sprite-balloon-left';
            $text = ($noti['whot']=='0' ? 'coment&oacute;' : 'comentarios').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">post</a> que sigues';
          break;
          case '7':
            $img = 'sprite-balloon-left-green';
            $g = 'a';
            $text = ($noti['whot']=='0' ? 'respondi&oacute;' : 'respuestas').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">tema</a> que sigues';
          break;
          case '8':
            $img = 'sprite-balloon-left';
            $text = ($noti['whot']=='0' ? 'coment&oacute;' : 'comentarios').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">post</a> tuyo';
          break;
          case '9':
            $img = 'sprite-balloon-left-blue';
            $g = 'a';
            $text = ($noti['whot']=='0' ? 'respondi&oacute;' : 'respuestas').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">tema</a> tuyo';
          break;
          case '10':
            $img = 'sprite-point';
            $ex = explode('#', $noti['link']);
            $text = 'dej&oacute; '.($ex[1]==1 ? 'un punto' : $ex[1].' puntos').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.$ex[0].'">post</a> tuyo';
          break;
          case '11':
            $img = 'sprite-star';
            $text = 'agreg&oacute; tu <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">post</a> a favoritos';
          break;
          case '12':
            $img = 'sprite-recomendar-p';
            $text = 'te recomienda este <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">tema</a>';
          break;
          case '13':
            $img = 'sprite-recomendar-p';
            $text = 'te recomienda esta <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">comunidad</a>';
          break;
        }
        // guardar en $img la imagen!  , en $text el textito, y en $g a u o :/
		// echo '<li'.($noti['readed'] == '0' ? ' class="unread"' : '').' onclick="document.location=\''.($noti['type']=='10' ? $ex[0] : $noti['link']).'\';"><span class="icon-'.($noti['type'] == '0' ? 'medallas' : 'noti').' '.$img.'"></span>'.($noti['what'] == '0' ? '' : ($noti['whot'] == '0' ? '<a href="/perfil/'.$n.'/">'.$n.'</a> ' : '<b>'.$noti['who'].' nuev'.$g.'s</b> ')).$text.'</li>';
		echo '<li'.($noti['readed'] == '0' ? ' class="unread"' : '').'><span class="icon-'.($noti['type'] == '0' ? 'medallas' : 'noti').' '.$img.'"></span>'.($noti['what'] == '0' ? '' : ($noti['whot'] == '0' ? '<a href="/perfil/'.$n.'/">'.$n.'</a> ' : '<b>'.$noti['who'].' nuev'.$g.'s</b> ')).$text.'</li>';
	}
}
?>