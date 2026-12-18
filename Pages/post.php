<?php
// Comprobar si accede directamente
if(!defined($config['define'])) { header('Location: /index.php'); }
// 360 303 303
// if(!$_GET['id']) { header('Location: /index.php'); }
$revp = isAllowedTo('showrevposts');
$delp = isAllowedTo('deleteposts');
$edip = isAllowedTo('editposts');
$stip = isAllowedTo('stick');
$comp = isAllowedTo('complaints');
$modp = ($revp || $delp || $edip || $stip || $comp);
if(!$_GET['id'] || !$post || ($post['revision'] == '1' && !$revp) || ($post['deleted'] == '1' && !$delp)){
	include('post-doesnt-exist.php');
	return;
}
if($post['revision'] == '1' && !$revp) {
	include('post-revision.php');
	return;
}
if($post['private'] == 1 && !isLogged()) {
	include('Pages/register.php');
	return;
}
if(!mysql_num_rows(mysql_query("SELECT id FROM `visits` WHERE post = '".$post['id']."' && ip = '".mysql_clean($_SERVER['REMOTE_ADDR'])."'"))) {
	mysql_query("INSERT INTO `visits` (post, ip, time) VALUES ('".$post['id']."', '".mysql_clean($_SERVER['REMOTE_ADDR'])."', '".time()."')");
}
if($post['revision'] == '1'){
	echo '<div class="emptyData">Este post est&aacute; en revisi&oacute;n por acumulaci&oacute;n de denuncias.</div>';
}
$post['visits'] = mysql_num_rows(mysql_query("SELECT * FROM `visits` WHERE post = '".$post['id']."'"));
$author = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE id = '".$post['author']."'"));
// BLOCK!
$author['blocked_array'] = (empty($author['blocked']) ? array() : explode(',', $author['blocked']));
$currentuser['blocked_array'] = explode(',', $currentuser['blocked']);
list($ccatn, $ccatu) = mysql_fetch_row(mysql_query("SELECT name, urlname FROM categories WHERE id = '{$post['cat']}'"));
echo '<div class="warningData warning-deleted"',($post['deleted'] == '1' ? '' : ' style="display:none"'),'>El post se encuentra borrado</div>';
if($modp){?>
<div class="moderacion_del_post">
	<div class="mod_container">
		<div id="mod-acciones-click">
			<ul>
				<?
				if($edip){
					echo '<li><a href="',URL,'/editar-post/',$post['id'],'" class="edit_mod hastipsy" title="Editar"></a></li>';
				}
				if($delp){
					echo '<li',($post['deleted'] == '0' ? '' : ' style="display:none"'),'><a onclick="mod.action_post(\'delete\', this)" class="trash_mod hastipsy" title="Borrar"></a></li>';
					echo '<li',($post['deleted'] != '0' ? '' : ' style="display:none"'),'><a onclick="mod.action_post(\'reactivate\', this)" class="reactivar_mod hastipsy" title="Reactivar"></a></li>';
				}
				if($edip){
					echo '<li><select onchange="mod.action_post(\'cat\', this)">';
					$q = mysql_query("SELECT id, name, urlname FROM categories ORDER BY name ASC") or die(mysql_error());
					while($f = mysql_fetch_row($q)){
						echo '<option value="',$f[0],'"',($post['cat'] == $f[0] ? ' selected="selected"' : ''),'><i class="icon ',$f[2],'"></i>',$f[1],'</option>';
					}
					echo '</select></li>';
				}
				if($revp){
				?>
				<li class="historial"><a onclick="mod.action_post('mod-history', <?=$post['id']?>, this)" class="hastipsy" title="Ver el historial de moderaci&oacute;n del post"></a></li>
				<? } ?>
			</ul>
		</div>
		<div id="mod-acciones-pushed">
			<ul>
				<li class="check<?=($post['sticky'] == '1' ? '' : ' push'),($stip ? '' : ' blockmod')?>">
					<span class="text" style="font-weight:bold">Sticky</span>
					<span class="toggle" onclick="mod.action_post('stick', this)">
						<span></span>
					</span>
				</li>
				<li class="check<?=($post['comments'] == '0' ? ' push' : ''),($edip ? '' : ' blockmod')?>">
					<span class="text" style="font-weight:bold">Comentarios</span>
					<span class="toggle" onclick="mod.action_post('comments', this)">
						<span></span>
					</span>
				</li>
				<li class="check<?=($post['complaints'] == '1' ? '' : ' push'),($comp ? '' : ' blockmod')?>">
					<span class="text" style="font-weight:bold">Denuncias</span>
					<span class="toggle" onclick="mod.action_post('buries', this)">
						<span></span>
					</span>
				</li>
			</ul>
		</div>
	</div>
</div>
<?}?>
<div id="mod-alert" style="display:none"></div>
<?if(($modp && $post['author'] == $currentuser['id']) || !$modp){?>
<script type="text/html" id="delete-post">
	Te pregunto de nuevo... &iquest;Seguro que quieres borrar este post?
</script>
<?}elseif($modp){?>
<script type="text/html" id="delete-post">
	#<?=$post['id']?> - <?=htmlspecialchars($post['title'])?><br />
	<span style="color:#889;font-size:11px">Por <a href="<?=URL?>/<?=$author['nick']?>" class="hovercard" data-uid="<?=$author['id']?>"><?=$author['nick']?></a></span>
	<br />
	<label>Raz&oacute;n: <input type="text" class="ui-corner-all form-input-text box-shadow-soft" name="reason" /></label><br />
	<label><input type="checkbox" name="to_drafts" /> Enviar a borradores</label><br />
	<label><input type="checkbox" name="def" /> Borrar definitivamente</label><span style="font-size:11px;color:#889">&iexcl;Usar con cuidado!</span>
</script>
<?}?>
<div id="errors" style="display:none"></div>
<style type="text/css">
/*.markItUp .markItUpButton6{ display: none; }*/
.viewingPost{ padding: 3px; }

.viewingPost > a.hovercard{ margin: 5px; }
</style>
<script type="text/javascript">
$(function(){
	// $('#body_comm').markItUp(mySettings_comm).autoResize();
	// $('#emoticonsList a').click(function(){ $.markItUp({ replaceWith: ' ' + $(this).data('smile') +  ' ' }); });
	window.global_data.postid = <?=$post['id']?>;
	window.global_data.pauthor = <?=$post['author']?>;
	comment.init();
});
</script>
<div id="main" class="clearfix">
	<div id="main-col">
		<div id="full-col" class="post">
			<div class="hreview-aggregate">
				<div>
					<div class="clearfix" style="position:relative">
						<div class="breadcrumb">
							<a href="<?=URL?>/posts/<?=$ccatu?>"><?=$ccatn?></a> | <a title="<?=date('d/m/Y H:i', $post['time'])?>" class="hastipsy"><?=timefrom($post['time'])?></a>
						</div>
						<ul class="post-share post-share-list">
							<li><a href="https://twitter.com/share" class="twitter-share-button" data-lang="es">Twittear</a><script>!function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0];if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src="//platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js,fjs);}}(document,"script","twitter-wjs");</script></li>
							<li><g:plusone size="medium"></g:plusone><script type="text/javascript">window.___gcfg={lang:'es'};(function(){var po=document.createElement('script');po.type='text/javascript';po.async=true;po.src='https://apis.google.com/js/plusone.js';var s=document.getElementsByTagName('script')[0];s.parentNode.insertBefore(po,s);})();</script></li>
							<li><a onclick="recommend_post(global_data.postid)" class="require-login share-t"></a><div class="number-share-t"><?=$r = mysql_num_rows(mysql_query("SELECT DISTINCT who FROM `notifications` WHERE type = '1' && what = '".$post['id']."'"))?></div></li>
							<li><iframe src="//www.facebook.com/plugins/like.php?href&amp;send=false&amp;layout=button_count&amp;width=120&amp;show_faces=true&amp;action=like&amp;colorscheme=light&amp;font&amp;height=21" scrolling="no" frameborder="0" style="border:none; overflow:hidden; width:120px; height:21px;" allowTransparency="true"></iframe></li>
						</ul>
					</div>
					<span class="item">
						<span class="fn">
							<h1 property="dc:title" class="post-title"><?=htmlspecialchars($post['title'])?></h1>
						</span>
					</span>
					<span class="post-content" property="dc:content" style="display:block;width:710px;overflow:hidden;">
					<?=bbcode($post['message'])?>
					</span>
					<div class="box sources">
						<div class="title clearfix"><h2>Fuentes de Informaci&oacute;n</h2></div>
						<?
						if($post['sources']){
							echo '<div class="list">';
							$q = mysql_query("SELECT * FROM url WHERE id ".(strpos($post['sources'], ',') === false ? " = '{$post['sources']}'" : "IN({$post['sources']})")) or die(mysql_error());
							while($f = mysql_fetch_assoc($q)){
								$url = parse_url($f['url']);
								echo '<div class="list-element"><img src="http://www.google.com/s2/favicons?domain=',$url['host'],'" /><a target="_blank" href="',$f['url'],'">',$f['title'],'</a></div>';
							}
							echo '</div>';
						}else{
							echo '<img src="',AVATAR,'/16/',$author['avatar'],'" alt="Avatar de usuario" class="avatar-16" />El contenido del post es de mi autor&iacute;a, y/o, es un recopilaci&oacute;n de distintas fuentes.';
						}
						?>
					</div>
					<div id="edit-form"></div>
					<ul class="post-share-bottom rounded clearfix post-share-list">
						<li><a href="https://twitter.com/share" class="twitter-share-button" data-count="vertical" data-lang="es">Tweet</a><script type="text/javascript" src="//platform.twitter.com/widgets.js"></script></li>
						<li><g:plusone size="tall"></g:plusone><script type="text/javascript">window.___gcfg={lang:'es'};(function(){var po=document.createElement('script');po.type = 'text/javascript'; po.async = true;po.src = 'https://apis.google.com/js/plusone.js';var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(po, s);})();</script></li>
						<li class="t-big">
							<a onclick="recommend_post(global_data.postid)" class="require-login share-t"></a>
							<div class="number-share-t"><?=$r?></div>
						</li>
						<li><iframe src="//www.facebook.com/plugins/like.php?href&amp;send=false&amp;layout=box_count&amp;width=70&amp;show_faces=false&amp;action=like&amp;colorscheme=light&amp;font&amp;height=90" scrolling="no" frameborder="0" style="border:none; overflow:hidden; width:70px; height:62px;" allowTransparency="true"></iframe></li>
					</ul>
					<div class="post-data box clearfix rounded shadow" id="post-data-stats">
						<div id="post-msg-responses" style="display:none"><span></span></div>
						<div class="post-points clearfix" style="position:relative">
						<?php if(isLogged() && $currentuser['rank'] != 0 && $currentuser['id'] != $author['id'] && (int) $currentuser['currentpoints'] > 0){ ?>
							<div class="give-points" style="margin-bottom:17px">
								<div id="point-bar" class="rounded real-shadow clearfix">
									<div id="points-text" style="font-size:12px;line-height:18px"><span>Dar puntos</span></div>
									<ul>
										<?php
										$p = ($currentuser['currentpoints'] > 9 ? 9 : $currentuser['currentpoints']);
										for($i=1;$i<=$p;$i++){
											echo '<li><a onclick="vote_post(',$i,')">',$i,'</a></li>';
										}
										?>
									</ul>
								</div>
								<?php
								if($currentuser['currentpoints'] >= 10){
									echo '<div class="masdiez"><a onclick="vote_post(10)">+10</a></div>';
								}
								?>
								<div class="floatL hastipsy" title="Te quedan <?=$currentuser['currentpoints']?> por dar hoy" style="color:#555;position:absolute;right: 181px;top: 20px;font-size: 9px;">(de <strong><?=($currentuser['currentpoints'])?></strong> disponibles)</div>
							</div>
						<?php } ?>
							<div class="total-points">
								<i class="icon points" style="margin: 9px 5px 0 0"></i>
								<span class="tp"><?php $q = mysql_fetch_row(mysql_query('SELECT SUM(pnum), COUNT(id) FROM points WHERE post = \''.$post['id'].'\'')); echo $q[0] ? number_format($q[0], 0, '.', '.') : '0'; ?></span> Puntos
								<div class="clearfix">
									<p class="hastipsy-e floatR" style="padding-left: 5px" title="<?=($q[0] ? $q[0] : '0')?> puntos / <?=($q[1] ? $q[1] : '0')?> votos"><?=$config['script_sl']?> score: <span class="rating"><strong><span class="value">
									<?php
									// T!Score ¬¬ vaya asco ._.
									$n = round(($q[0] / ($q[1] ? $q[1] : 1)), 1); // puntos / posts, 1 decimal
									// Gracias a west por esta mierda, me ayudo el ._.
									if(round($n) > $n){
										$score = ceil($n);
									}else{
										$score = floor($n);
										if(($n - 0.29) > $score){ $score += 0.5; }
									}
									echo $score;
									?>
									</span> / <span class="best">10</span></strong></span></p>
								</div>
							</div>
						</div>
						<div class="post-stats clearfix">
							<div class="floatL" style="width:275px;display:inline-block">
								<?php
								$fp = mysql_num_rows(mysql_query('SELECT `id` FROM `follows` WHERE `what` = \'1\' && `who` = \''.$post['id'].'\' && `user` = \''.$currentuser['id'].'\''));
								?>
								<div class="floatL" style="margin-top:-4px">
									<a obj="post" objid="<?=$post['id']?>" <?php if($fp){ echo ' style="display:none"'; } ?>class="btn g not-following">
										<div class="btn-text"><i class="follow"></i>Seguir</div>
									</a>
									<a <?php if(!$fp){ echo ' style="display:none"'; } ?>class="btn v following">
										<div class="btn-text"><i class="follow"></i>Siguiendo</div>
									</a>
									<a obj="post" objid="<?=$post['id']?>" class="btn r unfollowing" style="display:none">
										<div class="btn-text">Dejar de seguir</div>
									</a>
								</div>
								<a name="favorite" onclick="add_favorite($(this))" class="require-login favorite-post-post ui-btn ui-state-default ui-button ui-widget ui-corner-all ui-button-text-only">
									<span class="ui-button-text"><i class="icon favs"></i>A favoritos</span>
								</a>
								<a id="flag-post" name="flag" onclick="flag_post(<?=$post['id']?>);" class="require-login flag-post-post fg-button ui-button ui-state-default ui-corner-all ui-widget ui-button-text-only" role="button"><span class="ui-button-text"><i class="icon report"></i></span></a>
							</div>
							<ul class="action-data floatR">
								<li class="followers-count">
									<div class="clearfix"><i class="icon followers"></i><span class="data-followers-count" id="post_followers_count">
									<?php
									$q = mysql_fetch_row(mysql_query('SELECT COUNT(`id`) FROM `follows` WHERE `what` = \'1\' && `who` = \''.$post['id'].'\''));
									echo $q[0] ? number_format($q[0], 0, '.', '.') : '0';
									?>
									</span></div>
									<strong>Seguidores</strong>
								</li>
								<li>
									<div class="clearfix"><i class="icon visits"></i><span>
									<?php
									$q = mysql_fetch_row(mysql_query('SELECT COUNT(`id`) FROM `visits` WHERE `post` = \''.$post['id'].'\''));
									echo $q[0] ? number_format($q[0], 0, '.', '.') : '0';
									?>
									</span></div>
									<strong>Visitas</strong>
								</li>
								<li class="favs-count">
									<?php
									$q = mysql_fetch_row(mysql_query('SELECT COUNT(`id`) FROM `favorites` WHERE `post` = \''.$post['id'].'\''));
									$q = $q[0] ? number_format($q[0], 0, '.', '.') : '0';
									?>
									<div class="clearfix">
										<i class="icon favs"></i>
										<span id="pfavs" data-val="<?=$q?>"><?=number_format($q[0], 0, '.', '.')?></span>
									</div>
								<strong>Favoritos</strong>
								</li>
							</ul>
						</div>
					</div>
					<div class="box" style="float: left;width: 390px;">
						<div class="title clearfix"><h2>Relacionados</h2></div>
						<div class="list">
						<?php include('related-posts.php'); ?>
						</div>
					</div>
					<div class="banner-300 floatR"><?=advert(300, 250)?></div>
					<div class="clearfix"></div>
				</div>
				<div id="action-dialogs" style="display:none">
					<div class="sharePost-dialog" title="Recomendar Post"><p>&iquest;Quieres recomendar este post a tus seguidores?</p></div>
					<div class="bloquear-dialog" title="Bloquear Usuario"><p>&iquest;Seguro que deseas bloquear a este usuario?</p></div>
					<div class="sharePost-dialog-error" title="Error"><p></p></div>
					<!-- borrar -->
					<div class="deletePost-dialog" title="Borrar post"><p>&iquest;Seguro que deseas borrar este post?</p></div>
					<div class="flagPost-dialog" title="Denunciar post"><p></p></div>
				</div>
				<div id="comments-linked" class="box"></div>
				<div id="comments-featured" class="box" style="display:none"></div>
				<div class="banner 728x90" style="width:728px;margin:15px 0 15px -10px"><?=advert(728, 90)?></div>
				<div class="clearfix"></div>
				<div id="comments" class="content-safe box" style="position:relative">
					<!-- new comments -->

					<!--<div class="new-comment">
						<div class="top-detail"></div>
						<div class="main clearfix">
							<div class="user floatL">
								<a href="/ouch01"><img class="avatar-48 lazy" src="http://proyectoouch.net/avatars/1_120.jpg?4034" alt="Avatar de ouch01" /></a>
								<div class="user-actions">
									<a href="/mensajes/para/ouch01" class="btn a">Mensaje</a>
								</div>
							</div>
							<div class="cont floatL">
								<div class="comm-cont">
									<div class="comm-title">
										<a href="/ouch01" class="nick hovercard" data-uid="1">@ouch01</a>
										<span class="time" title="Desde hace a&ntilde;os" ts="13556656">dijo cuando desvirgaba a tu hermana</span>
										<span class="votes floatR pos">+1</span>
									</div>
									<div class="comm-body">Sent&iacute;a una extraña presi&oacute;n en la chota, tu hermana pujaba. Para sus 19 a&ntilde;os estaba muy entrenada.</div>
								</div>
								<div class="comm-actions clearfix">
									<a class="action floatL"><span class="aicon quote"></span> Citar</a>
									<a class="action floatL"><span class="aicon delete"></span> Eliminar</a>
									<div class="comm-vote floatR clearfix">
										<a class="vote pos hastipsy" title="Votar positivo"></a>
										<a class="vote neg hastipsy" title="Votar negativo"></a>
									</div>
								</div>
							</div>
						</div>
					</div>-->

					<!-- /new comments -->
					<?php include('ajax/post-comments'.($newDesign ? '-new' : '').'.php'); ?>
				</div>
				<?php
				if(isLogged()){
					if($post['comments'] == '0'){ ?>
					<div class="comments-closed">El post se encuentra cerrado y no se permiten comentarios.</div>
				<?php }elseif(!in_array($currentuser['id'], $author['blocked_array'])){ ?>
				<!-- mi comentario -->
				<div class="myComment clearfix">
					<div id="procesando"><div id="post"></div></div>
					<div class="comment-data clearfix">
						<a href="<?=URL?>/<?=$currentuser['nick']?>" class="min-avatar"><img class="avatar-48 floatR" src="<?=AVATAR?>/48/<?=$currentuser['avatar']?>" onerror="error_avatar(this)"></a>
					</div>
					<div id="myComment-text-box" class="comment-text">
						<div class="error"><i class="icon loading-icon" style="display:none;"></i></div>
						<div id="cont_comm" style="position:relative">
							<div class="markitcomment">
								<div id="markItUpBody_comm" class="markItUp">
									<textarea id="body_comm" class="autogrow ui-corner-all form-input-text box-shadow-soft markItUpEditor" tabindex="1" placeholder="Escribir un comentario..."></textarea>
								</div>
							</div>
							<span style="font-size:16px;color:#999;font-weight:normal;margin:12px;float:right;"></span>
							<div id="emoticonsList" style="display: none;">
								<a data-smile=":)"><img src="<?=URL?>/img/smiles/smile.gif" /></a>
								<a data-smile=";)"><img src="<?=URL?>/img/smiles/wink.gif" /></a>
								<a data-smile=":roll:"><img src="<?=URL?>/img/smiles/roll.gif" /></a>
								<a data-smile=":P"><img src="<?=URL?>/img/smiles/tongue.gif" /></a>
								<a data-smile=":D"><img src="<?=URL?>/img/smiles/laughing.gif" /></a>
								<a data-smile=":("><img src="<?=URL?>/img/smiles/sad.gif" /></a>
								<a data-smile="X("><img src="<?=URL?>/img/smiles/angry.gif" /></a>
								<a data-smile=":cry:"><img src="<?=URL?>/img/smiles/cry.gif" /></a>
								<a data-smile=":twisted:"><img src="<?=URL?>/img/smiles/twisted.gif" /></a>
								<a data-smile=":|"><img src="<?=URL?>/img/smiles/huh.gif" /></a>
								<a data-smile=":?"><img src="<?=URL?>/img/smiles/s.gif" /></a>
								<a data-smile=":cool:"><img src="<?=URL?>/img/smiles/cool.gif" /></a>
								<a data-smile=":oops:"><img src="<?=URL?>/img/smiles/oops.gif" /></a>
								<a data-smile="^^"><img src="<?=URL?>/img/smiles/grn.gif" /></a>
								<a data-smile=":winky:"><img src="<?=URL?>/img/smiles/winky.gif" /></a>
								<a data-smile=":F"><img src="<?=URL?>/img/smiles/drool.gif" /></a>
								<strong onclick="window.open('<?=URL?>/emoticones.php', '', 'width=180px,height=500px,scrollbars,resizable')">Ver m&aacute;s</strong>
							</div>
						</div>
						<button id="add_newcomment" tabindex="2" class="floatL ui-btn ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="comment.add();">
							<span class="ui-button-text">Comentar</span>
						</button>
					</div>
				</div>
				<?php } } ?>
			</div>
		</div>
	</div>
	<div id="sidebar">
		<?php
		$connected = mysql_num_rows(mysql_query('SELECT `time` FROM `connected` WHERE `user` = \''.$author['id'].'\'')) ? true : false;
		$rank = rankName($author['rank']);
		?>
		<!-- author box -->
		<div id="post-author-box" class="box">
			<div class="title clearfix">
				<h2 class="author-nick"><a rel="author" class="textlimit" data-width="162" style="display:block; max-width:162px; overflow:hidden" href="<?=URL?>/<?=$author['nick']?>"><?=$author['nick']?></a></h2>
				<div class="action">
					<i class="icon <?=rankUrl($rank)?> hastipsy" title="<?=$rank?>"></i>
					<?php if($author['gender'] == '1'){ ?>
					<i class="icon hastipsy male" title="Hombre"></i>
					<?php }else{ ?>
					<i class="icon hastipsy female" title="Mujer"></i>
					<?php } ?>
					<i class="icon flag"><img class="hastipsy country-name" title="<?=numtocname($author['country'])?>" src="<?=URL?>/img/flags/<?=numtoabbr($author['country'])?>.png" width="16" height="11" align="absmiddle" hspace="3"></i>
				</div>
			</div>
			<div class="author clearfix">
				<div class="floatL profile">
					<a href="<?=URL?>/<?=$author['nick']?>"><img class="big-avatar" src="<?=AVATAR?>/120/<?=$author['avatar']?>" onerror="error_avatar(this)" /></a>
					<?php if($connected){ ?>
						<span class="rank online <?=rankUrl($rank)?>"><a class="hastipsy" title="Usuario online" rel="me" href="<?=URL?>/<?=$author['nick']?>"><?=$rank?></a></span>
					<?php }else{ ?>
						<span class="rank <?=rankUrl($rank)?>"><a rel="me" href="<?=URL?>/<?=$author['nick']?>"><?=$rank?></a></span>
					<?php } ?>
				</div>
				<div class="stats">
					<!-- seguir ._. -->
					<?php
					if($currentuser['id'] != $author['id']){
					$fou = mysql_num_rows(mysql_query('SELECT `id` FROM `follows` WHERE `what` = \'2\' && `who` = \''.$post['author'].'\' && user = \''.$currentuser['id'].'\''));
					?>
						<a obj="user" objid="<?=$post['author']?>" style="display:<?=($fou ? 'none' : 'inline-block')?>" class="btn g not-following ">
							<div class="btn-text follow-text"><i class="follow"></i>Seguir</div>
						</a>
						<a class="btn v following" style="display:<?=($fou ? 'inline-block' : 'none')?>">
							<div class="btn-text following-text"><i class="follow"></i>Siguiendo</div>
						</a>
						<a obj="user" objid="<?=$post['author']?>" class="btn r unfollowing" style="display:none">
							<div class="btn-text unfollow-text">Dejar de seguir</div>
						</a>
					<?php } ?>
					<div id="user-metadata-post">
						<div>
							<i class="icon followers"></i>
							<span class="value followers-count"><a class="data-followers-count" rel="me" href="<?=URL?>/<?=$author['nick']?>/seguidores"><?php $q = mysql_fetch_row(mysql_query('SELECT COUNT(`id`) FROM `follows` WHERE `what` = \'2\' && `who` = \''.$author['id'].'\'')); echo $q[0] ? number_format($q[0], 0, '.', '.') : '0'; ?></a></span>
							<span>Seguidores</span>
						</div>
						<div>
							<i class="icon points"></i>
							<span class="value"><?php $q = mysql_fetch_row(mysql_query('SELECT SUM(`pnum`) FROM `points` WHERE `user_to` = \''.$post['author'].'\'')); echo $q[0] ? number_format($q[0], 0, '.', '.') : '0'; ?></span>
							<span>Puntos</span>
						</div>
						<div>
							<i class="icon sprite-document-text-image"></i>
							<span class="value"><a rel="me" href="<?=URL?>/<?=$author['nick']?>/posts"><?php $q = mysql_fetch_row(mysql_query('SELECT COUNT(`id`) FROM `posts` WHERE `author` = \''.$author['id'].'\'')); echo $q[0] ? number_format($q[0], 0, '.', '.') : '0'; ?></a></span>
							<span>Posts</span>
						</div>
					</div>
				</div>
				<div class="clearfix floatL view-more-content" style="width:100%;margin-top:10px">
					<span style="color:#999;font-size:11px">Acerca</span>
					<p style="font-size:12px;margin:0 0 5px 0"><?=htmlspecialchars($author['personal_text']);?></p>
					<a href="<?=URL?>/mensajes/a/<?=$author['nick']?>" class="require-login ui-btn ui-state-default mini-btn ui-button ui-widget ui-corner-all ui-button-text-only" role="button">
						<span class="ui-button-text">
						<i class="icon private-message"></i>Enviar mensaje</span>
					</a>
				</div>
			</div>
			<div class="read-more clearfix">
				<span class="show-more"><a onclick="nviewmore_authorprofile(true);">Ver más del autor &raquo;</a></span>
				<span class="show-less" style="display:none"><a onclick="nviewmore_authorprofile(false);">&laquo; Ver menos</a></span>
			</div>
		<!-- fin author box -->
		</div>
		<?php if($currentuser['id'] == $post['author']){ ?>
			<div class="box clearfix">
				<div class="title clearfix"><h2>Opciones</h2></div>
				<div class="floatL" style="padding:5px">
					<a class="btn g" href="<?=URL?>/editar-post/<?=$post['id']?>/">
						<div class="btn-text">Editar post</div>
					</a>
					<?if(!$post['deleted']){?>
					<a class="btn r" onclick="mod.action_post('delete')">
						<div class="btn-text">Borrar post</div>
					</a>
					<?}?>
				</div>
			</div>
		<?php } ?>
		<!-- publicidad -->
		<div class="box"><?=advert(300, 250)?></div>
		<!-- tags -->
		<div class="box clearfix">
			<div class="title clearfix"><h2>Tags</h2></div>
			<div class="tag">
			<?php
			$e = explode(',', $post['tags']);
			foreach($e as $tag){
				$tag = htmlspecialchars($tag);
				echo '<div class="tag_element"><a href="',URL,'/tags/',$tag,'">',$tag,'</a></div>';
			}
			?>
			</div>
			<div class="clearBoth"></div>
		</div>
		<!-- Hecho por ouch01 - Si vas a copiarme este trabajito, cómemela subnormal -->
		<div class="box">
			<div class="title clearfix"><h2>Usuarios visitando <?=($post['author'] == $currentuser['id'] ? 'tu' : 'el')?> post</h2></div>
			<div class="viewingPost">
			<?php
			$q = mysql_query('SELECT u.nick, u.avatar, c.user FROM connected AS c LEFT JOIN users AS u ON c.user = u.id WHERE c.current_post = \''.$post['id'].'\' && c.display = \'1\' ORDER BY c.time DESC') or die(mysql_error());
			if(!mysql_num_rows($q)){
				echo '<div class="emptyData">No hay usuarios viendo '.($post['author'] == $currentuser['id'] ? 'tu' : 'el').' post</div>';
			}else{
				while($r = mysql_fetch_row($q)){?>
				<a class="min-avatar hovercard" data-uid="<?=$r[2]?>" href="<?=URL?>/<?=$r[0]?>"><img onerror="error_avatar(this)" src="<?=AVATAR?>/48/<?=$r[1]?>" class="avatar-32"></a>
				<?}
			}
			?>
			<div style="clear:both"></div>
			</div>
		</div>
	</div>
	<div class="clearBoth"></div>
</div>
<script type="text/javascript">
$(document).ready(function(){
	if (window.location.hash) {
		if (global_data.postid && (location.href.indexOf('#comid-') != -1)) {
			$.ajax({
				type: 'GET',
				url: global_data.url + '/ajax/comment.php',
				data: {
					id: window.location.hash.substring(window.location.hash.indexOf('-') + 1)
				},
				success: function (r) {
					var status = parseInt(r.charAt(0)), data = r.substr(1);
					if (status == 1) {
						// var container = $('#action-dialogs');
		                // container.after(data);
						$.scrollTo('#comments-linked');
						$('#comments-linked').html(data);
						comments.init();
					}
				}
			});
		}
	}
	newComments.init('post');
});
</script>