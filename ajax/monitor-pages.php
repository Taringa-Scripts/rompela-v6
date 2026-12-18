<?php
if($_GET['_']) {
	if(!$_GET['t'] || !preg_match('/^[0-9]+$/', $_GET['t']) || $_GET['t'] < 1 || $_GET['t'] > 5) { die('Error de usuario'); }
	include('../config.php');
	include('../functions.php');
	$monitor_t = $_GET['t'];
}
if($monitor_t == '1') {
	$query = mysql_query("SELECT u.* FROM users AS u, follows AS f WHERE f.what = '2' && f.who = '".$currentuser['id']."' && u.id = f.user ORDER BY f.time DESC");
	if(mysql_num_rows($query)) {
		while($user = mysql_fetch_assoc($query)) {
		    $user['nick'] = htmlspecialchars($user['nick']);
			$f = mysql_num_rows(mysql_query("SELECT id FROM `follows` WHERE what = '2' && who = '".$user['id']."' && user = '".$currentuser['id']."'"));
			echo '<li class="clearfix">
		<div class="listado-content clearfix etd'.$user['id'].'">
			<div class="listado-avatar">
				<a href="'.URL.'/'.$user['nick'].'/"><img src="'.AVATAR.'/32/'.$user['avatar'].'" alt="Avatar de '.$user['nick'].'" /></a>
			</div>
			<div class="txt">
				<a href="'.URL.'/'.$user['nick'].'/">'.$user['nick'].'</a><br />
				<img src="'.URL.'/img/flags/'.numtoabbr($user['country']).'.png" alt="'.numtocname($user['country']).'" /> <span class="grey">'.htmlspecialchars($user['personal_text']).'</span>
			</div>
		</div>
		<div class="action">
			<div class="follow-buttons ">
				<a class="btn g not-following " objid="'.$user['id'].'" obj="user" style="display:'.(!$f ? 'block' : 'none').'">
					<div class="btn-text follow-text"><i class="follow"></i> Seguir</div>
				</a>
				<a style="display:'.($f ? 'block' : 'none').'" class="btn v following">
					<div class="btn-text following-text"><i class="follow"></i> Siguiendo</div>
				</a>
				<a style="display:none" class="btn r unfollowing" objid="'.$user['id'].'" obj="user">
					<div class="btn-text unfollow-text">Dejar de seguir</div>
				</a>
			</div>
			<!--<div class="unfollow_user_'.$user['id'].' btn_follow" style="display:'.($f ? 'block' : 'none').';">
				<a onclick="follow(2, '.$user['id'].', $(this).children(\'span\'), $(this).parent(\'div\'), true, \'.etd'.$user['id'].'\', false, true);" title="Dejar de seguir"><span class="unfollow"></span></a>
			</div>
			<div class="follow_user_'.$user['id'].' btn_follow" style="display:'.(!$f ? 'block' : 'none').';">
				<a onclick="follow(2, '.$user['id'].', $(this).children(\'span\'), $(this).parent(\'div\'), false, \'.etd'.$user['id'].'\', false, true);" title="Seguir usuario"><span class="follow"></span></a>
			</div>-->
		</div>
	</li>';
		}
	} else {
		echo '<div class="emptyData">No tienes seguidores</div>';
	}
} elseif($monitor_t == '2') {
	$query = mysql_query("SELECT u.* FROM users AS u, follows AS f WHERE f.what = '2' && f.user = '".$currentuser['id']."' && u.id = f.who ORDER BY f.time DESC");
	if(mysql_num_rows($query)) {
		while($user = mysql_fetch_assoc($query)) {
		    $user['nick'] = htmlspecialchars($user['nick']);
			echo '<li class="clearfix">
				<div class="listado-content clearfix etd'.$user['id'].'">
					<div class="listado-avatar">
						<a href="'.URL.'/'.$user['nick'].'/"><img src="'.AVATAR.'/32/'.$user['avatar'].'" alt="Avatar de '.$user['nick'].'" /></a>
					</div>
					<div class="txt">
						<a href="'.URL.''.$user['nick'].'/">'.$user['nick'].'</a><br />
						<img src="'.URL.'/img/flags/'.numtoabbr($user['country']).'.png" alt="'.numtocname($user['country']).'" /> <span class="grey">'.htmlspecialchars($user['personal_text']).'</span>
					</div>
				</div>
				<div class="action">
					<div class="follow-buttons">
						<a style="display:none" class="btn g not-following " objid="'.$user['id'].'" obj="user">
							<div class="btn-text follow-text"><i class="follow"></i> Seguir</div>
						</a>
						<a class="btn v following" style="display: inline-block;">
							<div class="btn-text following-text"><i class="follow"></i> Siguiendo</div>
						</a>
						<a style="display: none;" class="btn r unfollowing" objid="'.$user['id'].'" obj="user">
							<div class="btn-text unfollow-text">Dejar de seguir</div>
						</a>
					</div>
				</div>
			</li>';
		}
	} else {
		echo '<div class="emptyData">No sigues usuarios</div>';
	}
} elseif($monitor_t == '3') {
	$query = mysql_query("SELECT u.nick, u.avatar, p.id, p.title, c.name, c.urlname FROM users AS u, follows AS f, posts AS p, categories AS c WHERE f.what = '1' && f.user = '".$currentuser['id']."' && p.id = f.who && u.id = p.author && c.id = p.cat ORDER BY f.time DESC");
	if(mysql_num_rows($query)) {
		while($post = mysql_fetch_assoc($query)) {
		    $post['nick'] = htmlspecialchars($post['nick']);
			echo '<li class="clearfix">
				<div class="listado-content clearfix">
					<div class="listado-avatar">
						<a href="'.URL.'/'.$post['nick'].'/"><img src="'.AVATAR.'/32/'.$post['avatar'].'" alt="Avatar de '.$post['nick'].'" /></a>
					</div>
					<div class="txt">
						<a href="'.URL.'/posts/'.$post['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html">'.htmlspecialchars($post['title']).'</a><br />
						<i class="icon '.$post['urlname'].'"></i> <span class="grey">Música</span>
					</div>
				</div>
				<div class="action">
					<a obj="post" objid="'.$post['id'].'" class="btn g not-following" style="display:none">
						<div class="btn-text"><i class="follow"></i>Seguir</div>
					</a>
					<a class="btn v following">
						<div class="btn-text"><i class="follow"></i>Siguiendo</div>
					</a>
					<a obj="post" objid="'.$post['id'].'" class="btn r unfollowing" style="display:none">
						<div class="btn-text">Dejar de seguir</div>
					</a>
				</div>
			</li>';
		}
	} else {
		echo '<div class="emptyData">No sigues posts</div>';
	}
} elseif($monitor_t == '4') {
	$query = mysql_query("SELECT g.id, g.avatar, g.name, g.urlname, c.name AS cname, c.urlname AS curlname FROM follows AS f, groups AS g, group_categories AS c WHERE f.what = '3' && f.user = '".$currentuser['id']."' && g.id = f.who && c.id = g.cat ORDER BY f.time DESC");
	if(mysql_num_rows($query)) {
		while($group = mysql_fetch_assoc($query)) {
			echo '<li class="clearfix">
		<div class="listado-content clearfix etd'.$group['id'].'">
			<div class="listado-avatar">
				<a href="'.URL.'/comunidades/'.$group['urlname'].'/"><img src="'.htmlspecialchars($group['avatar']).'" width="32" height="32" onerror="error_avatar(this);" alt="Imagen de la comunidad" /></a>
			</div>
			<div class="txt">
				<a href="'.URL.'/comunidades/'.$group['urlname'].'/">'.htmlspecialchars($group['name']).'</a><br />
				<span class="categoriaCom '.$group['curlname'].'"></span> <span class="grey">'.$group['cname'].'</span>
			</div>
		</div>
		<div class="action">
			<a class="btn g not-following " style="display: none;" objid="'.$group['id'].'" obj="group"><div class="btn-text follow-text"><i class="follow"></i>Seguir</div></a>
			<a style="display: block;" class="btn v following"><div class="btn-text following-text"><i class="follow"></i>Siguiendo</div></a>
			<a style="display: none;" class="btn r unfollowing" objid="'.$group['id'].'" obj="group"><div class="btn-text unfollow-text">Dejar de seguir</div></a>
		</div>
	</li>';
		}
	} else {
		echo '<div class="emptyData">No sigues comunidades</div>';
	}
} elseif($monitor_t == '5') {
	$query = mysql_query("SELECT u.nick, u.avatar, p.title, p.id, g.urlname, g.name, c.name AS cname, c.urlname AS curlname FROM follows AS f, groups AS g, group_categories AS c, group_posts AS p, users AS u WHERE f.what = '4' && f.user = '".$currentuser['id']."' && p.id = f.who && u.id = p.author && g.id = p.group && c.id = g.cat GROUP BY p.id ORDER BY f.time DESC");
	if(mysql_num_rows($query)) {
		while($post = mysql_fetch_assoc($query)) {
		    $post['nick'] = htmlspecialchars($post['nick']);
			echo '<li class="clearfix">
		<div class="listado-content clearfix etd'.$post['id'].'">
			<div class="listado-avatar">
				<a href="'.URL.'/perfil/'.$post['nick'].'/"><img src="'.AVATAR.'/32/'.$post['avatar'].'" alt="Avatar de '.$post['nick'].'" /></a>
			</div>
			<div class="txt">
				<a href="'.URL.'/comunidades/'.$post['urlname'].'/'.$post['id'].'/'.url($post['title']).'.html">'.htmlspecialchars($post['title']).'</a><br />
				<span class="categoriaCom '.$post['curlname'].'"></span> <a href="/comunidades/'.$post['urlname'].'/">'.htmlspecialchars($post['name']).'</a> <span class="grey">'.$post['cname'].'</span>
			</div>
		</div>
		<div class="action">
			<a class="btn g not-following " style="display: none;" objid="'.$post['id'].'" obj="group_post"><div class="btn-text follow-text"><i class="follow"></i>Seguir</div></a>
			<a style="display: block;" class="btn v following"><div class="btn-text following-text"><i class="follow"></i>Siguiendo</div></a>
			<a style="display: none;" class="btn r unfollowing" objid="'.$post['id'].'" obj="group_post"><div class="btn-text unfollow-text">Dejar de seguir</div></a>
		</div>
	</li>';
		}
	} else {
		echo '<div class="emptyData">No sigues temas</div>';
	}
}elseif($monitor_t == '6'){
	return; // TODO
	/*$query = mysql_query('');
	while($f = mysql_fetch_assoc($q)){?>
		echo '<li class="clearfix">
			<div class="shout-element clearfix shout-min-view">
				<a class="avatar" href="/Bunchiemetalero">
					<img class="avatar-48" src="http://a09.t26.net/avatares/6/1/8/1/48_6181265.jpg">
				</a>
				<div class="s-head">
					@<a href="/Bunchiemetalero">Bunchiemetalero</a> compartió
				</div>
				<div class="s-main">
					<div class="s-cont clearfix">
						<p>buenas noches roberto -santu</p>
					</div>
					<div class="s-foot">
						<a href="/Bunchiemetalero/mi/ZVFKW">0 comentarios</a> -
						<a href="/Bunchiemetalero/mi/ZVFKW">1 me gusta</a> -
						<a href="/Bunchiemetalero/mi/ZVFKW">0 reshouts</a>
					</div>
				</div>
			</div>
			<div class="action-shout">
			</div>
		</li>';
	<?}*/
}
?>