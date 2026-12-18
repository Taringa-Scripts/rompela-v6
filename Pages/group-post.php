<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
// 360 303 303
if($groupdie) {
	die(error('OOPS!', 'No existe la comunidad', 'Ir al &iacute;ndice de comunidades', URL.'/comunidades/'));
} elseif($np) {
	die(error('OOPS!', 'No existe el tema', array('&Iacute;ndice de comunidades', 'Ir a la comunidad'), array(URL.'/comunidades/', URL.'/comunidades/'.htmlspecialchars($group['urlname']).'/')));
} elseif($gom) {
	die(error('OOPS!', 'Debes ser miembro de la comunidad para ver este post', array('&Iacute;ndice de comunidades', 'Ir a la comunidad'), array(URL.'/comunidades/', URL.'/comunidades/'.htmlspecialchars($group['urlname']).'/')));
} elseif($gng) {
	die(error('OOPS!', 'Este post no corresponde al grupo indicado', '&Iacute;ndice de comunidades', URL.'/comunidades/'));
}

if($group['mods'] == '1' && !isAllowedTo('mods_group')){
	die(error('OOPS!', 'Esta comunidad es s&oacute;lo visible por moderadores globales', 'Ir al &iacute;ndice de comunidades', URL.'/comunidades/'));
}

$gb = groupBan($group['id']);
$isMod = isAllowedTo('delete_groups');
if($gb){
	if(!$isMod){
		die(error('OOPS!', 'No puedes entrar a esta comunidad porque has sido baneado de la misma.<br /><br /><b>Raz&oacute;n:</b><br />'.htmlspecialchars($gb[2]).'<br /><b>Fin:</b><br />'.($gb[0] == '0' ? 'Permanente' : date('d/m/Y H:i:s', $gb[0])), 'Ir al &iacute;ndice de comunidades', URL.'/comunidades/'));
	}else{
		echo '<div class="warningData">Est&aacute;s baneado de la comunidad, pero puedes acceder porque tienes permisos</div>';
	}
}
?>
<div id="main-col">
	<ul class="breadcrump clearfix">
		<li class="first"><a href="<?=URL?>/comunidades" title="Comunidades">Comunidades</a></li>
		<li><a href="<?=URL?>/comunidades/cat/<?=$cat['urlname']?>" title="<?=$cat['name']?>"><?=$cat['name']?></a></li>
		<li><a href="<?=URL?>/comunidades/<?=$group['urlname']?>/"><?=htmlspecialchars($group['name'])?></a></li>
		<li><?=htmlspecialchars($post['title'])?></li>
		<li class="last"></li>
	</ul>
	<div id="full-col" class="post">
		<? include('Pages/groups-top.php'); ?>
		<div>
			<div class="clearfix">
				<div class="breadcrumb">
					<a title="<?=date('d/m/Y H:i', $post['time'])?>" class="hastipsy"><?=timefrom($post['time'])?></a>
				</div>
				
				<ul class="post-share post-share-list">
					<li><a href="https://twitter.com/share" class="twitter-share-button" data-lang="es">Twittear</a><script>!function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0];if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src="//platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js,fjs);}}(document,"script","twitter-wjs");</script></li>
					<li><g:plusone size="medium"></g:plusone><script type="text/javascript">window.___gcfg={lang:'es'};(function(){var po=document.createElement('script');po.type='text/javascript';po.async=true;po.src='https://apis.google.com/js/plusone.js';var s=document.getElementsByTagName('script')[0];s.parentNode.insertBefore(po,s);})();</script></li>
					<li>
						<a onclick="recommend_post(global_data.pid, false, 2)" class="require-login share-t"></a>
						<div class="number-share-t"><? $r = mysql_num_rows(mysql_query("SELECT DISTINCT who FROM `notifications` WHERE type = '12' && what = '".$post['id']."'")); echo $r; ?></div>
					</li>
					<li><iframe src="//www.facebook.com/plugins/like.php?href&amp;send=false&amp;layout=button_count&amp;width=120&amp;show_faces=true&amp;action=like&amp;colorscheme=light&amp;font&amp;height=21" scrolling="no" frameborder="0" style="border:none; overflow:hidden; width:120px; height:21px;" allowTransparency="true"></iframe></li>
				</ul>
			</div>
			<?
			if($post['active'] == 0){
				$c = mysql_fetch_row(mysql_query("SELECT reason FROM `groups_history` WHERE type = '4' && what = '".$post['id']."' ORDER BY id DESC LIMIT 1"));
				echo '<div class="warningData">El tema est&aacute; eliminado', $c ? '<br />Causa: '.htmlspecialchars($c[0]) : '' ,'</div>';
			}
			?>
			<h1><?=htmlspecialchars($post['title'])?></h1>
			<span class="tema-content"><?=bbcode($post['message'])?></span>
		</div>
		<div class="clearfix">
			<ul class="post-share-bottom rounded clearfix post-share-list">
				<li><a href="https://twitter.com/share" class="twitter-share-button" data-count="vertical" data-lang="es">Tweet</a><script type="text/javascript" src="//platform.twitter.com/widgets.js"></script></li>
				<li><g:plusone size="tall"></g:plusone><script type="text/javascript">window.___gcfg = {lang: 'es'};(function(){var po = document.createElement('script'); po.type = 'text/javascript'; po.async = true;po.src = 'https://apis.google.com/js/plusone.js';var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(po, s);})();</script></li>
				<li class="t-big">
					<a onclick="recommend_post(global_data.pid, false, 2)" class="require-login share-t"></a>
					<div class="number-share-t"><?=$r?></div>
				</li>
				<li><iframe src="//www.facebook.com/plugins/like.php?href&amp;send=false&amp;layout=box_count&amp;width=70&amp;show_faces=false&amp;action=like&amp;colorscheme=light&amp;font&amp;height=90" scrolling="no" frameborder="0" style="border:none; overflow:hidden; width:70px; height:62px;" allowTransparency="true"></iframe></li>
			</ul>
		</div>
		<a name="controls"></a>
		<div class="post-data box clearfix rounded shadow" id="post-data-stats" style="margin-top:15px;padding:0;">
			<div class="post-stats clearfix" style="border:none;margin:10px;padding:0;*height:1%">
				<div id="post-msg-responses" style="display:none"><span></span></div>
				<div class="floatL" style="height: 30px; overflow: hidden;">
					<a class="require-login ui-btn ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only vote-group-post" data-pid="<?=$post['id']?>" data-amount="1" role="button" onclick="vote_post(1, true)"><span class="ui-button-text"><i class="icon thumb-up"></i>Me gusta</span></a>
					<a class="require-login ui-btn ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only vote-group-post" data-pid="<?=$post['id']?>" data-amount="-1" role="button" onclick="vote_post(-1, true)"><span class="ui-button-text"><i class="icon thumb-down" style="margin:0"></i></span></a>
					<? $ifp = mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '4' && who = '{$post['id']}' && user = '{$currentuser['id']}'")); ?>
					<a obj="group_post" objid="<?=$post['id']?>" style="display:<?=($ifp ? 'none' : 'inline-block')?>" class="btn g not-following "><div class="btn-text follow-text"><i class="follow"></i>Seguir</div></a>
					<a class="btn v following" style="display:<?=($ifp ? 'inline-block' : 'none')?>"><div class="btn-text following-text"><i class="follow"></i>Siguiendo</div></a>
					<a obj="group_post" objid="<?=$post['id']?>" class="btn r unfollowing" style="display:none"><div class="btn-text unfollow-text">Dejar de seguir</div></a>
					<a class="require-login favorite-post-post ui-btn ui-state-default ui-button ui-widget ui-corner-all ui-button-text-only" onclick="add_favorite($(this), true)" name="favorite"><span class="ui-button-text"><i class="icon favs"></i>A favoritos</span></a>
				</div>
				<ul class="action-data floatR">
					<li class="favs-count"><div class="clearfix"><i class="icon favs"></i><span data-val="<?=$favs = mysql_num_rows(mysql_query("SELECT id FROM group_favorites WHERE post = '{$post['id']}'"))?>" id="pfavs"><?=$favs?></span></div><strong>Favoritos</strong></li>
					<li class="votes-count"><i class="icon votes thumb-up"></i><span class="<?=($post['points'] >= 0 ? 'positive' : 'negative')?>"><?=$post['points']?></span><strong>Calificaci&oacute;n</strong></li>
					<li class="followers-count"><i class="icon followers"></i><span class="data-followers-count"><?=mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '4' && who = '{$post['id']}'"))?></span><strong>Seguidores</strong></li>
					<li><i class="icon visits"></i><span><?=$post['visits']?></span><strong>Visitas</strong></li>
				</ul>
			</div>
		</div>
		<?=advert(728, 90)?>
		<div id="action-dialogs" style="display:none;">
			<div class="shareTema-dialog" title="Recomendar Tema"><p>&iquest;Quieres recomendar este tema a tus seguidores?</p></div>
     		 <div class="bloquear-dialog" title="Bloquear usuario"><p>&iquest;Seguro que deseas bloquear a este usuario?</p></div>
			<div class="comunidad-dialog" title="Eliminar comunidad"></div>
			<div class="shareTema-dialog-error" title="Error"><p></p></div>
		</div>
		<!-- fin post -->
		<div id="comments" class="box content-safe">
			<div class="title clearfix"><h2><span><?=mysql_num_rows(mysql_query("SELECT id FROM `group_comments` WHERE post = '".$post['id']."'"))?></span> respuestas</h2></div>
			<div id="comments-content"><? include('ajax/group-comments.php'); ?></div>
			<? if($currentuser['isMember'] && $post['comments'] == '1' && groupAllowedTo('comment', $group['id'])){ ?>
			<div class="myComment clearfix">
				<div id="procesando"></div>
				<div class="comment-data clearfix">
					<a href="<?=URL?>/<?=$currentuser['nick']?>" class="min-avatar">
						<img class="avatar-48 floatR" src="<?=AVATAR?>/<?=$currentuser['avatar']?>" alt="Avatar de Usuario" onerror="error_avatar(this)" width="48" height="48" />
					</a>
				</div>
				<div id="myComment-text-box" class="comment-text">
					<div class="error"><i class="icon loading-icon" style="display:none;"></i></div>
					<div id="cont_comm" style="position:relative">
						<textarea id="body_comm" class="autogrow ui-corner-all form-input-text box-shadow-soft markItUpEditor" tabindex="1" placeholder="Escribir una respuesta..." style="resize: none; height: auto; overflow-x: hidden; overflow-y: hidden; width: 6px; " cols="20" rows="2"></textarea>
						<div id="emoticonsList" style="display: none;"><strong onclick="emoticons.more()">Ver más</strong></div>
					</div>
					<button id="comment-button-text" tabindex="2" class="floatL ui-btn ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="answer.add();"><span class="ui-button-text">Comentar</span></button>
				</div>
			</div>
			<? }elseif(!$currentuser['isMember']){ ?>
			<div class="comments-closed">Tienes que ser miembro para responder</div>
			<? } ?>
		</div>
	</div>
</div>
<div id="sidebar">
	<div id="post-author-box" class="box">
		<div class="title clearfix">
			<h2 class="author-nick"><a rel="author" class="textlimit" style="display:block; max-width:162px; overflow:hidden" href="<?=URL?>/<?=$author['nick']?>"><?=$author['nick']?></a></h2>
			<div class="action"><? $rank = groupRankName($author['group']['rank']); ?>
				<i class="icon <?=$rank?> hastipsy" title="<?=$rank?>"></i>
				<i class="icon hastipsy <?=($author['gender'] == '1' ? 'male' : 'femme')?>" title="<?=($author['gender'] == '1' ? 'Hombre' : 'Mujer')?>"></i>
				<i class="icon flag"><img class="hastipsy country-name" title="<?=numtocname($author['country'])?>" src="<?=URL?>/img/flags/<?=numtoabbr($author['country'])?>.png" width="16" height="11" align="absmiddle" hspace="3"></i>
			</div>
		</div>
		<div class="author clearfix">
			<div class="floatL profile">
				<a href="<?=URL?>/<?=$author['nick']?>"><img class="big-avatar" src="<?=AVATAR?>/<?=$author['avatar']?>" onerror="error_avatar(this)" width="120" height="120" /></a>
				<span class="rank<?=(isOnline($author['id']) ? ' online' : '')?>"><a rel="me" href="<?=URL?>/<?=$author['nick']?>"><?=$rank?></a></span>
			</div>
			<div class="stats">
				<?
				if(isLogged()){
					$ifh = mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '2' && user = '{$currentuser['id']}' && who = '{$author['id']}'"));
				}else{
					$ifh = false;
				}
				?>
				<div class="follow-buttons">
					<a obj="user" objid="<?=$author['id']?>" class="btn g not-following"<?=($ifh ? ' style="display: none"' : '')?>>
						<div class="btn-text follow-text"><i class="follow"></i>Seguir</div>
					</a>
					<a class="btn v following"<?=(!$ifh ? ' style="display: none"' : '')?>>
						<div class="btn-text following-text"><i class="follow"></i>Siguiendo</div>
					</a>
					<a obj="user" objid="<?=$author['id']?>" class="btn r unfollowing" style="display:none">
						<div class="btn-text unfollow-text">Dejar de seguir</div>
					</a>
				</div>
				<div id="user-metadata-post">
					<div>
						<i class="icon followers"></i>
						<span class="value followers-count">
							<a class="data-followers-count" rel="me" href="<?=URL?>/<?=$author['nick']?>/seguidores"><?=mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '2' && who = '{$author['id']}'"))?></a>
						</span>
						<span>Seguidores</span>
					</div>
					<div>
						<i class="icon points"></i>
						<span class="value"><? list($p) = mysql_fetch_row(mysql_query("SELECT SUM(pnum) FROM points WHERE user_to = '{$author['id']}'")); echo $p ? number_format($p, 0, '.', '.') : 0; ?></span>
						<span>Puntos</span>
					</div>
					<div>
						<i class="icon sprite-document-text-image"></i>
						<span class="value">
							<a rel="me" href="<?=URL?>/<?=$author['nick']?>/temas"><?=mysql_num_rows(mysql_query("SELECT id FROM group_posts WHERE author = '{$author['id']}'"))?></a>
						</span>
						<span>Temas</span>
					</div>
				</div>
			</div>
			<div class="clearfix floatL view-more-content" style="width:100%;margin-top:10px">
				<span style="color:#999;font-size:11px">Acerca</span>
				<p style="font-size:12px;margin:0 0 5px 0"><?=htmlspecialchars($author['personal_text'])?></p>
				<a href="<?=URL?>/mensajes/a/<?=$author['nick']?>" class="require-login ui-btn ui-state-default mini-btn ui-button ui-widget ui-corner-all ui-button-text-only">
					<span class="ui-button-text"><i class="icon private-message"></i>Enviar mensaje</span>
				</a>
			</div>
		</div>
		<?php
		/*echo '<pre>';
		print_r($currentuser['rank_array']['permissions_array']);
		print_r(groupPermission());
		echo '</pre>';*/
		$perms = array(
			isAllowedTo('edit_post_groups') || groupAllowedTo('edit_posts', $group['id']),
			isAllowedTo('delete_post_groups') || groupAllowedTo('delete_posts', $group['id']),
			isAllowedTo('delete_post_groups') || groupAllowedTo('delete_posts_def', $group['id']),
			isAllowedTo('stick_post_groups') || groupAllowedTo('stick_post', $group['id'])
		);
		$modt = false;
		foreach($perms as $v) if($v){ $modt = true; break; }
		if($currentuser['id'] == $post['author'] || $modt){?>
		<div class="box clearfix">
			<div class="title clearfix"><h2>Opciones</h2></div>
			<div class="floatL" style="padding:5px">
				<?if($currentuser['id'] == $post['author'] || $perms[0]){?>
				<a class="btn g" href="<?=URL?>/comunidades/<?=$group['urlname']?>/editar-tema/<?=$post['id']?>/"><div class="btn-text">Editar</div></a>
				<?}if(($currentuser['id'] == $post['author'] || $perms[1])){?>
				<a class="btn <?=($post['active'] ? 'r' : 'v')?>" onclick="groups.mod.<?=($post['active'] ? 'delete' : 'react')?>(global_data.pid)"><div class="btn-text"><?=($post['active'] ? 'Borrar' : 'Reactivar')?></div></a>
				<?}if($perms[3]){?>
				<a class="btn <?=($post['sticky'] ? 'r' : 'v')?>" onclick="groups.mod.stick(global_data.pid, <?=($post['sticky'] ? 'true' : 'false')?>)"><div class="btn-text"><?=($post['sticky'] ? 'Desf' : 'F')?>ijar</div></a>
				<?}if($perms[2]){?>
				<a class="btn r" onclick="groups.mod.delete(global_data.pid, false, true)"><div class="btn-text">Borrar def.</div></a>
				<?}?>
			</div>
		</div>
		<?php } ?>
		<div class="read-more clearfix">
			<span class="show-more"><a onclick="nviewmore_authorprofile(true);">Ver m&aacute;s del autor »</a></span>
			<span class="show-less" style="display:none"><a onclick="nviewmore_authorprofile(false);">&laquo; Ver menos</a></span>
		</div>
	</div>
	<div class="box">
		<div class="title clearfix">
			<h2>&Uacute;ltimas respuestas</h2>
			<span class="action"><a href="javascript:update_last_comments(-1, <?=$group['id']?>)"><i class="icon refresh"></i></a></span>
		</div>
		<div class="list small-list new-list" id="lastCommentsBox-data">
		<?php include('ajax/group-lastcomments.php') ?>
		</div>
	</div>
	<br />
</div>
<script type="text/javascript">
$(function(){ comment.init(); });
global_data.pid = <?=$post['id']?>;
global_data.postid = <?=$post['id']?>;
global_data.gid = <?=$group['id']?>;
var last_i = <?=$i?>, isMod = <?=($modt ? 'true' : 'false')?>;
</script>
<style type="text/css">
.markItUpButton.markItUpButton6{ display: none; }
a.clearfix:hover { text-decoration: none }
.post-stats.clearfix a.btn{ margin-top: 0; }
</style>