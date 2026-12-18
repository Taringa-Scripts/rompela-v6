<?php
if(!defined($config['define'])) { die; }
if(!isLogged()) {
	include('register.php');
	return;
}
// GEGEGEGEGE
$ex = explode(',', $currentuser['notificate']);
foreach($ex as $v) {
	$e = explode(':', $v);
	$filter[$e[0]] = ($e[1] == '1' ? true : false);
}
?>
<div id="main-col">
	<div class="box" id="full-col">
		<div class="title clearfix">
			<h2 style="font-size:15px">&Uacute;ltimas notificaciones</h2>
		</div>
		<div class="notification-detail listado-content list">
		<?php
		$query = mysql_query("SELECT * FROM `notifications` WHERE user = '{$currentuser['id']}' ORDER BY time DESC LIMIT 50");
		while($noti = mysql_fetch_assoc($query)) {
			if($noti['whot'] == '0') list($noti['nick'], $noti['avatar']) = mysql_fetch_row(mysql_query("SELECT nick, avatar FROM `users` WHERE id = '{$noti['who']}'"));
			switch($noti['type']) {
				case '0':
					$m = mysql_fetch_row(mysql_query("SELECT type FROM `medals_data` WHERE id = '".$noti['what']."'"));
					$img = $m[0];
					$text = 'has ganado una medalla';
					//$noti['nick'] = $currentuser['nick'];
					$noti['avatar'] = $currentuser['avatar'];
					$class = 'medals-new';
					break;
				case '1':
					$img = 'sprite-recomendar-p';
					$text = 'te recomienda este <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">post</a>';
					$class = 'post-share';
					break;
				case '2':
					$img = 'sprite-follow';
					$text = 'te est&aacute; siguiendo';
					$class = 'user-new-follower';
					break;
				case '3':
					$img = 'sprite-document-text-image';
					$text = 'cre&oacute; un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">post</a>';
					$class = 'post-new';
					break;
				case '4':
					$img = 'sprite-block';
					$text = 'cre&oacute; un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">tema</a>';
					$class = 'thread-new';
					break;
				case '5':
					$img = 'sprite-block';
					$ex = explode('/', $noti['link']);
					$r = mysql_fetch_row(mysql_query("SELECT name FROM `groups` WHERE urlname = '".mysql_clean($ex[2])."'"));
					$text = 'cre&oacute; un <a title="'.htmlspecialchars($noti['title']).'" href="'.$noti['link'].'">tema</a> en una <a title="'.htmlspecialchars($r[0]).'" href="'.URL.'/comunidades/'.$ex[2].'/">comunidad</a>';
					$class = 'thread-new';
					break;
				case '6':
					$img = 'sprite-balloon-left';
					$text = ($noti['whot']=='0' ? 'coment&oacute;' : 'comentarios').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">post</a> que sigues';
					$class = 'post-new-comment';
					break;
				case '7':
					$img = 'sprite-balloon-left-green';
					$g = 'a';
					$text = ($noti['whot']=='0' ? 'respondi&oacute;' : 'respuestas').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">tema</a> que sigues';
					$class = 'thread-new-reply';
					break;
				case '8':
					$img = 'sprite-balloon-left';
					$text = ($noti['whot']=='0' ? 'coment&oacute;' : 'comentarios').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">post</a> tuyo';
					$class = 'post-new-comment';
					break;
				case '9':
					$img = 'sprite-balloon-left-blue';
					$text = ($noti['whot'] == '0' ? 'respondi&oacute;' : 'respuestas').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">tema</a> tuyo';
					$class = 'thread-new-reply';
					break;
				case '10':
					$img = 'points';
					$ex = explode('#', $noti['link']);
					$text = 'dej&oacute; '.($ex[1]==1 ? 'un punto' : $ex[1].' puntos').' en un <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$ex[0].'">post</a> tuyo';
					$class = 'post-new-score';
					break;
				case '11':
					$img = 'sprite-star';
					$text = 'agreg&oacute; tu <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">post</a> a favoritos';
					$class = 'post-new-favorite';
					break;
				case '12':
					$img = 'sprite-recomendar-p';
					$text = 'te recomienda este <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">tema</a>';
					$class = 'thread-share';
					break;
				case '13':
					$img = 'sprite-recomendar-p';
					$text = 'te recomienda esta <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">comunidad</a>';
					$class = 'group-share';
					break;
				// shouts
				case '14': // comento en tu shout
					$text = ($noti['whot'] == 0 ? 'coment&oacute;' : 'comentarios').' en tu <a href="'.URL.$noti['link'].'" title="'.htmlspecialchars($noti['title']).'">shout</a>';
					$img = 'sprite-balloon-left-blue';
					$class = 'shout-new-reply';
					break;
				case '15': // comentarios en un shout que sigues
					$text = ($noti['whot'] == 0 ? 'coment&oacute;' : 'comentarios').' en un <a href="'.URL.$noti['link'].'" title="'.htmlspecialchars($noti['title']).'">shout</a> que sigues';
					$img = 'sprite-balloon-left-pink';
					$class = 'shout-new-reply';
					break;
				case '16': // le(s) gusta tu shout
					$text = ($noti['whot'] == 0 ? 'le gusta' : 'likes en').' tu <a href="'.URL.$noti['link'].'" title="'.htmlspecialchars($noti['title']).'">shout</a>';
					$img = 'thumb-up hover';
					$class = 'shout-new-like';
					break;
				case '17':
					$text = 'agreg&oacute; tu <a href="'.URL.$noti['link'].'" title="'.htmlspecialchars($noti['title']).'">shout</a> a favoritos';
					$img = 'favorite-color';
					$class = 'shout-new-fav';
					break;
				// volvemos a temas
				case '18':
					$img = 'sprite-star';
					$text = 'agreg&oacute; tu <a title="'.htmlspecialchars($noti['title']).'" href="'.URL.$noti['link'].'">tema</a> a favoritos';
					$class = 'thread-new-favorite';
					break;
				// mensajes en el perfil
				case '19':
					$img = $class = 'new-wallpost';
					$text = 'dej&oacute; un <a href="'.URL.htmlspecialchars($noti['link']).'">mensaje</a> en tu perfil';
					break;
				case '20':
					$img = $class = 'wallpost-new-reply';
					$text = ($noti['whot'] == '0' ? 'respondi&oacute;' : 'respuestas en').' un <a href="'.URL.$noti['link'].'">mensaje</a>';
					break;
			}
			?>
			<div class="list-element clearfix <?=$class, ($noti['readed'] == '0' ? ' un' : ' ')?>read">
				<div class="avatar-box">
					<a class="real-shadow" href="<?=URL, '/', $noti['nick']?>"><img src="<?=AVATAR, '/32/', $noti['avatar']?>" height="32" width="32"></a>
				</div>
				<div class="notification-info">
					<span>
						<?if($noti['type'] == '0'){?>
						&iexcl;Felicitaciones!
						<?}else{?>
						 @<a href="<?=URL, '/', $noti['nick']?>"><?=$noti['nick']?></a>
						 <?}?>
						<span class="time"><?=timefrom($noti['time'])?></span>
					</span>
					<span class="action"><i class="icon <?=$img?>"></i> <?=$text?></span>
				</div>
			</div><?}?>
			</div>
	</div>
</div>
<div class="categoriaList box" id="sidebar">
	<div class="clearfix title">
		<h2>Filtrar actividad</h2>
	</div>
	<ul>
		<li><label><i class="icon sprite-document-text-image"></i> <input type="checkbox" checked="checked" data-toggle="post-new" class="monitor-toggle"> Nuevos posts</label></li>
		<li><label><i class="icon sprite-block"></i> <input type="checkbox" checked="checked" data-toggle="thread-new" class="monitor-toggle"> Nuevos temas</label></li>
		<li><label><i class="icon user-new-follower"></i> <input type="checkbox" checked="checked" data-toggle="user-new-follower" class="monitor-toggle"> Nuevo seguidor</label></li>
		<li><label><i class="icon new-wallpost"></i> <input type="checkbox" checked="checked" data-toggle="new-wallpost" class="monitor-toggle"> Mensajes en perfil</label></li>
		<li><label><i class="icon post-new-favorite"></i> <input type="checkbox" checked="checked" data-toggle="post-new-favorite,thread-new-favorite,album-new-favorite,track-new-favorite" class="monitor-toggle"> Favoritos</label></li>
		<li><label><i class="icon post-new-score"></i> <input type="checkbox" checked="checked" data-toggle="post-new-score" class="monitor-toggle"> Puntos recibidos</label></li>
		<li><label><i class="icon post-new-comment"></i> <input type="checkbox" checked="checked" data-toggle="post-new-comment" class="monitor-toggle"> Comentarios en posts</label></li>
		<li><label><i class="icon thread-new-reply"></i> <input type="checkbox" checked="checked" data-toggle="thread-new-reply" class="monitor-toggle"> Comentarios en temas</label></li>
		<li><label><i class="icon shout-new-reply"></i> <input type="checkbox" checked="checked" data-toggle="shout-new-reply" class="monitor-toggle"> Comentarios en shouts</label></li>
		<li><label><i class="icon sprite-recomendar-p"></i> <input type="checkbox" checked="checked" data-toggle="post-share" class="monitor-toggle"> Recomendaciones de posts</label></li>
		<li><label><i class="icon sprite-recomendar-p"></i> <input type="checkbox" checked="checked" data-toggle="thread-share" class="monitor-toggle"> Recomendaciones de temas</label></li>
		<li><label><i class="icon sprite-recomendar-p"></i> <input type="checkbox" checked="checked" data-toggle="group-share" class="monitor-toggle"> Recom. de comunidades</label></li>
		<li><label><i class="icon thumb-up hover"></i> <input type="checkbox" checked="checked" data-toggle="shout-new-like" class="monitor-toggle"> Me gusta en mis shouts</label></li>
		<li><label><i class="icon favorite-color"></i> <input type="checkbox" checked="checked" data-toggle="shout-new-fav" class="monitor-toggle"> Favoritos de mis shouts</label></li>
		<li><label><i class="icon wallpost-new-reply"></i> <input type="checkbox" checked="checked" data-toggle="wallpost-new-reply" class="monitor-toggle"> Comentarios en perfil</label></li>
		<!--<li><label><i class="icon comment-new-reply"></i> <input type="checkbox" checked="checked" data-toggle="comment-new-reply" class="monitor-toggle"> Respuestas a comentarios</label></li>-->
	</ul>
</div>
<script type="text/javascript">
$('.monitor-toggle[data-toggle]').on('change', function() {
	var object = $(this),
		toggle = object.attr('data-toggle').split(','),
		value = +object.is(':checked');
	for (var i = 0; i < toggle.length; i++) {
		$('.list-element.' + toggle[i])[value ? 'show' : 'hide']();
	}
}).trigger('change');
</script>