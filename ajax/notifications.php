<?php
include('../config.php');
include('../functions.php');
if(!isLogged()) { die; }

if(mysql_num_rows($q=mysql_query("SELECT id FROM `notifications` WHERE user = '".$currentuser['id']."' && readed = '0'"))) {
    $r = mysql_num_rows($q);
    if($r < 5) {
        $query = mysql_query("SELECT * FROM `notifications` WHERE user = '".$currentuser['id']."' ORDER BY id DESC LIMIT 5");
    } else {
        $query = mysql_query("SELECT * FROM `notifications` WHERE user = '".$currentuser['id']."' ORDER BY id DESC LIMIT ".$r);
    }
} else {
    $query = mysql_query("SELECT * FROM `notifications` WHERE user = '".$currentuser['id']."' ORDER BY id DESC LIMIT 5");
    $tanan = true;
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
				$text = 'te recomienda este <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">post</a>';
				break;
			case '2':
				$img = 'sprite-follow';
				$text = 'te est&aacute; siguiendo';
				break;
			case '3':
				$img = 'sprite-document-text-image';
				$text = 'cre&oacute; un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">post</a>';
				break;
			case '4':
				$img = 'sprite-block';
				$text = 'cre&oacute; un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">tema</a>';
				break;
			case '5':
				$img = 'sprite-block';
				$ex = explode('/', $noti['link']);
				$r = mysql_fetch_row(mysql_query("SELECT name FROM `groups` WHERE urlname = '".mysql_clean($ex[2])."'"));
				$text = 'cre&oacute; un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">tema</a> en una <a title="'.htmlspecialchars($r[0]).'" href="/comunidades/'.$ex[2].'/">comunidad</a>';
				break;
			case '6':
				$img = 'sprite-balloon-left';
				$text = ($noti['whot']=='0' ? 'coment&oacute;' : 'comentarios').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">post</a> que sigues';
				break;
			case '7':
				$img = 'sprite-balloon-left-green';
				$g = 'a';
				$text = ($noti['whot']=='0' ? 'respondi&oacute;' : 'respuestas').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">tema</a> que sigues';
				break;
			case '8':
				$img = 'sprite-balloon-left';
				$text = ($noti['whot']=='0' ? 'coment&oacute;' : 'comentarios').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">post</a> tuyo';
				break;
			case '9':
				$img = 'sprite-balloon-left-blue';
				$g = 'a';
				$text = ($noti['whot']=='0' ? 'respondi&oacute;' : 'respuestas').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">tema</a> tuyo';
				break;
			case '10':
				$img = 'points';
				$ex = explode('#', $noti['link']);
				$text = 'dej&oacute; '.($ex[1]==1 ? 'un punto' : $ex[1].' puntos').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$ex[0].'">post</a> tuyo';
				break;
			case '11':
				$img = 'sprite-star';
				$text = 'agreg&oacute; tu <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">post</a> a favoritos';
				break;
			case '12':
				$img = 'sprite-recomendar-p';
				$text = 'te recomienda este <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">tema</a>';
				break;
			case '13':
				$img = 'sprite-recomendar-p';
				$text = 'te recomienda esta <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">comunidad</a>';
				break;
			// shouts
			case '14': // comento en tu shout
				$text = ($noti['whot'] == 0 ? 'coment&oacute;' : 'comentarios').' en tu <a href="'.URL.$noti['link'].'" title="'.htmlspecialchars($noti['title']).'">shout</a>';
				$img = 'sprite-balloon-left-blue';
				break;
			case '15': // comentarios en un shout que sigues
				$text = ($noti['whot'] == 0 ? 'coment&oacute;' : 'comentarios').' en un <a href="'.URL.$noti['link'].'" title="'.htmlspecialchars($noti['title']).'">shout</a> que sigues';
				$img = 'sprite-balloon-left-pink';
				break;
			case '16': // le(s) gusta tu shout
				$text = ($noti['whot'] == 0 ? 'le gusta' : 'likes en').' tu <a href="'.URL.$noti['link'].'" title="'.htmlspecialchars($noti['title']).'">shout</a>';
				$img = 'thumb-up hover';
				break;
			case '17':
				$text = 'agreg&oacute; tu <a href="'.URL.$noti['link'].'" title="'.htmlspecialchars($noti['title']).'">shout</a> a favoritos';
				$img = 'favorite-color';
				break;
			// volvemos a temas
			case '18':
				$img = 'sprite-star';
				$text = 'agreg&oacute; tu <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">tema</a> a favoritos';
				break;
			// mensajes en el perfil
			case '19':
				$img = 'new-wallpost';
				$text = 'dej&oacute; un <a href="'.URL.$noti['link'].'">mensaje</a> en tu perfil';
				break;
			case '20':
				$img = 'wallpost-new-reply';
				$g = 'a';
				$text = ($noti['whot'] == '0' ? 'respondi&oacute;' : 'respuestas en').' un <a href="'.URL.$noti['link'].'">mensaje</a>';
				break;

        }
        // guardar en $img la imagen!  , en $text el textito, y en $g a u o :/
		// echo '<li'.($noti['readed'] == '0' ? ' class="unread"' : '').' onclick="document.location=\''.($noti['type']=='10' ? $ex[0] : $noti['link']).'\';"><span class="icon-'.($noti['type'] == '0' ? 'medallas' : 'noti').' '.$img.'"></span>'.($noti['what'] == '0' ? '' : ($noti['whot'] == '0' ? '<a href="/perfil/'.$n.'/">'.$n.'</a> ' : '<b>'.$noti['who'].' nuev'.$g.'s</b> ')).$text.'</li>';
		echo '<div class="list-element '.($noti['readed'] == '0' ? 'un' : '').'read"><i class="icon '.($noti['type'] == '0' ? 'medallas' : '').' '.$img.'"></i>'.($noti['what'] == '0' ? '' : ($noti['whot'] == '0' ? ($noti['type'] == '16' ? 'A ' : '').'<a href="'.URL.'/'.$n.'/">'.$n.'</a> ' : '<b>'.$noti['who'].' nuev'.$g.'s</b> ')).$text.'</div>';
	}
}
if(!$tanan) { mysql_query("UPDATE `notifications` SET readed = '1' WHERE user = '".$currentuser['id']."' && readed = '0'"); }
?>