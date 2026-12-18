<?php
defined($config['define']) or die;
if($del){
	die(error('Error', 'El shout no existe', 'Ir a Mi '.$config['script_name'], URL.'/mi'));
}
$at = ($shout['attachment_type'] == 0 ? 'shout' : ($shout['attachment_type'] == 1 ? 'image' : ($shout['attachment_type'] == 2 ? 'video' : 'link')));;
if($shout['deleted'] == '1'){ echo '<div class="warningData">El shout se encuentra borrado</div>'; }
$author['bgurl'] = file_exists('upload/backgrounds/bg_'.$author['id'].'.jpg') ? URL.'/upload/backgrounds/bg_'.$author['id'].'.jpg?'.filesize('upload/backgrounds/bg_'.$author['id'].'.jpg') : false;
?>
<script type="text/javascript">global_data.shoutid = <?=$shout['id']?>; newComments.init('shout');</script>
<script type="text/javascript" src="<?=URL?>/js/mi.js"></script>
<style type="text/css">
body{ <?if($author['bgcolor']){?>background-color: #<?=$author['bgcolor']?>; <?}?>background-repeat: <?=($author['bgrepeat'] ? 'repeat' : 'no-repeat')?>;<?if($author['bgurl']){?> background-image: url('<?=$author['bgurl']?>');<?}?> }
</style>
<div id="main-col">
	<div id="full-col">
		<div class="shout-individual">
			<div class="clearfix">
				<div style="margin:0 0 10px 0" title="<?=date('d.m.Y \a \l\a\s H:i \h\s.')?>" class="breadcrumb"><?=timefrom($shout['time'])?></div>
				<ul class="post-share post-share-list">
					<li><a href="https://twitter.com/share" class="twitter-share-button" data-lang="es">Twittear</a><script>!function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0];if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src="//platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js,fjs);}}(document,"script","twitter-wjs");</script></li>
					<li><g:plusone size="medium"></g:plusone><script type="text/javascript">window.___gcfg={lang:'es'};(function(){var po=document.createElement('script');po.type='text/javascript';po.async=true;po.src='https://apis.google.com/js/plusone.js';var s=document.getElementsByTagName('script')[0];s.parentNode.insertBefore(po,s);})();</script></li>
					<li><iframe src="//www.facebook.com/plugins/like.php?href&amp;send=false&amp;layout=button_count&amp;width=120&amp;show_faces=false&amp;action=like&amp;colorscheme=light&amp;font&amp;height=21" scrolling="no" frameborder="0" style="border:none; overflow:hidden; width:120px; height:21px;" allowTransparency="true"></iframe></li>
				</ul>
			</div>
			<!-- clearfix -->
			<div class="activity-element clearfix shout" style="padding:0">
				<div>
					<div class="activity-element clearfix <?=$at?>" id="<?=$shout['id']?>">
						<div class="activity-content">
							<span class="dialog"></span>
							<div class="activity-header clearfix">
								<ul class="floatR">
									<li class="s-respam"><i class="icon respam"></i></li>
									<li class="s-favsh"><i class="icon favsh"></i></li>
								</ul>
							</div>
							<!-- activity header -->
							<p><?=bbcode($shout['body'], false, true, true, true, true)?></p>
							<!-- contenido -->
							<?=shout_attachment($shout, null, false)?>
							<!-- attachment -->
						</div>
						<!-- activity content -->
						<div class="clearfix shout-footer">
							<div class="button-action-s pointer floatL">
								<a onclick="shout.report(<?=$shout['id']?>)" name="flag" id="flag-post">
									<i title="Denunciar" class="icon report-m hastipsy"></i>
								</a>
							</div>
							<style type="text/css" rel="stylesheet">
								.follow-shout a.ui-button,.follow-shout a.ui-button:hover,.follow-shout a.ui-button:active ,.follow-shout a.ui-button:focus,
								 .follow-shout a.ui-state-active, .follow-shout a.ui-state-hover {
									padding: 0!important;
									border: none!important;
									background: none!important;
									box-shadow: none!important;-moz-box-shadow: none!important;-webkit-box-shadow: none!important;
								}
								
								.follow-shout a.ui-button span {
									float: left;
									font-weight: bold;
									font-size: 12px;
									height: 20px;
									padding: 0 4px;
									color: #666;
									-moz-border-radius: 0 3px 3px 0;
									-webkit-border-radius: 0 3px 3px 0;
									border-radius: 0 3px 3px 0;
									position: relative;
									line-height: 21px;
									text-shadow: none!important;
								}
								
								.follow-shout a.ui-button-positive .following-button-text {
									color: #6dab01!important;
								}
								
								.follow-shout .following-button-text {
									color: #6dab01!important;
								}
								
								.follow-shout a:hover .unfollow-button-text {
									color: #ab0101!important;
								}
								
								.follow-shout i.icon.followers {
									background-position: -240px -103px!important;
									opacity: 0.5;
									display: block!important;
									
								}
							</style>
							<? $ifs = iFollow('5', $shout['id']); ?>
							<div class="follow-shout button-action-s">
								<a class="require-login follow-shout-shout follow-button ui-btn ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only follow-shout" role="button" data-id="<?=$shout['id']?>">
									<span class="ui-button-text">
										<i class="icon followers"></i>
										<span class="follow-button-text"<?=($ifs ? ' style="display:none"' : '')?>>Seguir</span>
										<span class="following-button-text"<?=(!$ifs ? ' style="display:none"' : '')?>>Siguiendo</span>
										<span class="unfollow-button-text" style="display:none">Dejar de seguir</span>
									</span>
								</a>
							</div>
							<!-- follow-shout button-action-s -->
							<?
							$sid = $shout['id'];
							if(isLogged()){
								$il = mysql_num_rows(mysql_query("SELECT id FROM mi_likes WHERE shout = '$sid' && user = '{$currentuser['id']}'"));
								$if = mysql_num_rows(mysql_query("SELECT id FROM mi_favs WHERE shout = '$sid' && user = '{$currentuser['id']}'"));
								$is = mysql_num_rows(mysql_query("SELECT id FROM mi WHERE reshout = '$sid' && author = '{$currentuser['id']}'"));
							}else{
								$il = $if = $is = false;
							}
							?>
							<div class="s-action-list" data-owner="<?=$shout['author']?>" data-id="<?=$shout['id']?>">
								<!-- activity -->
								<a class="button-action-s action-activity hastipsy" title="Ver actividad" onclick="shout.activity(<?=$sid?>, this, 0)"><i class="icon joined" style="margin:3px 0 0 4px!important;opacity:0.5"></i></a>
								<div title="Comentarios" class="require-login button-action-s pointer action-comment hastipsy noClickForce">
									<i class="icon s-comment"></i>
									<div class="action-number">
										<span><?=mysql_num_rows(mysql_query("SELECT id FROM mi_comments WHERE shout = '{$shout['id']}'"))?></span>
									</div>
								</div>
								<div class="require-login button-action-s action-favorite hastipsy pointer<?=($if ? ' ui-state-disabled sum' : '')?>" title="Favoritos">
									<i class="icon favorite<?=($if ? ' favorite-color' : '')?>"></i>
									<div class="action-number">
										<span><?=mysql_num_rows(mysql_query("SELECT id FROM mi_favs WHERE shout = '{$sid}'"))?></span>
									</div>
								</div>
								<div class="require-login button-action-s action-vote hastipsy pointer<?=($il ? ' ui-state-disabled sum' : '')?>" title="Me gusta">
									<i class="icon s-like<?=($il ? ' s-like-color' : '')?>"></i>
									<div class="action-number">
										<span><?=mysql_num_rows(mysql_query("SELECT id FROM mi_likes WHERE shout = '{$sid}'"))?></span>
									</div>
								</div>
								<div class="require-login button-action-s action-reshout hastipsy pointer<?=($is ? ' ui-state-disabled sum' : '')?>" title="Compartir">
									<i class="icon respam<?=($is ? ' respam-color' : '')?>"></i>
									<div class="action-number">
										<span><?=mysql_num_rows(mysql_query("SELECT id FROM mi WHERE reshout = '{$sid}'"))?></span>
									</div>
								</div>
							</div>
						</div><!-- shout footer -->
						<!-- shout activity -->
						<div class="list small-list activity-log hide"></div>
						<!-- end - shout activity -->
					</div>
				</div>
			</div>
		</div>
		<div id="comments" class="box content-safe in-shout">
			<div class="title clearfix">
				<h2><?=mysql_num_rows(mysql_query("SELECT id FROM mi_comments WHERE shout = '{$shout['id']}'"))?> comentarios</h2>
				<span class="action"></span>
			</div>
			<div id="comments-content" class="content-safe">
			<?php
			$q = mysql_query("SELECT * FROM mi_comments WHERE shout = '{$shout['id']}' ORDER BY time ASC") or die(mysql_error());
			if($rows = mysql_num_rows($q)){
				$iL = isLogged();
				if($iL){
					$currentuser['blocked_array'] = explode(',', $currentuser['blocked']);
				}
				$dC = isAllowedTo('delete_shout_replies');
				while($f = mysql_fetch_assoc($q)){
					#
					$vpos = mysql_num_rows(mysql_query("SELECT id FROM mi_comment_votes WHERE reply = '{$f['id']}' && amount = '1'"));
					$vneg = mysql_num_rows(mysql_query("SELECT id FROM mi_comment_votes WHERE reply = '{$f['id']}' && amount = '-1'"));
					$vtot = $vpos - $vneg;
					$votes = ($vpos || $vneg);
					# fin votos
					$cauthor = mysql_fetch_assoc(mysql_query("SELECT id, nick, avatar FROM users WHERE id = '{$f['author']}'"));
					?>
					<div class="new-comment<?=($currentuser['id'] == $cauthor['id'] ? ' own' : ''),($author['id'] == $cauthor['id'] ? ' author' : '')?>" id="div_shout_reply_<?=$f['id']?>" data-cid="<?=$f['id']?>">
						<div class="top-detail"></div>
						<div class="main clearfix">
							<div class="user floatL">
								<a href="<?=URL?>/<?=$cauthor['nick']?>"><img class="avatar-48 lazy" src="<?=AVATAR?>/48/<?=$cauthor['avatar']?>" alt="Avatar de <?=$cauthor['nick']?>" /></a>
								<div class="user-actions">
									<a href="<?=URL?>/mensajes/a/<?=$cauthor['nick']?>" class="btn a">Mensaje</a>
								</div>
							</div>
							<div class="cont floatL">
								<div class="comm-cont">
									<div class="comm-title">
										<a href="<?=URL?>/<?=$cauthor['nick']?>" class="nick hovercard" data-uid="<?=$cauthor['id']?>">@<?=$cauthor['nick']?></a>
										<span class="time" title="<?=date('d.m.Y \a \l\a\s H.i \h\s', $f['time'])?>" ts="<?=$f['time']?>"><?=timefrom($f['time'])?></span>
										<span class="votes <?=(!$votes ? 'hide ' : '')?>floatR <?=($vtot >= 0 ? 'pos' : 'neg')?> hastipsy" data-total-votes="<?=($vpos + $vneg)?>" data-positive-votes="<?=$vpos?>" data-negative-votes="<?=$vneg?>" title="+<?=$vpos?> / -<?=$vneg?>"><?=($vtot >= 0 ? '+' : ''),$vtot?></span>
									</div>
									<div class="comm-body"><?=bbcode($f['message'], false, true, true, true, true)?></div>
								</div>
								<div class="comm-actions clearfix">
									<?php if($iL){?>
									<a class="action floatL" data-action="quote"><span class="aicon quote"></span> Citar</a>
									<?} if($iL && ($currentuser['id'] == $cauthor['id'] || $dC)){?>
									<a class="action floatL" data-action="delete"><span class="aicon delete"></span> Eliminar</a>
									<?} if($iL && $currentuser['id'] != $cauthor['id']){?>
									<div class="comm-vote floatR clearfix">
										<a class="vote pos hastipsy" title="Votar positivo"></a>
										<a class="vote neg hastipsy" title="Votar negativo"></a>
									</div>
									<?}?>
								</div>
							</div>
						</div>
						<span class="quote-comment" style="display:none"><?=htmlspecialchars($f['message'])?></span>
					</div>
					<?
				}
			}
			?>
			<div id="nc" class="hide"></div>
			</div>
		</div>
		<style type="text/css">
		.markItUpButton.markItUpButton6 {display:none !important}
			textarea {
			-moz-border-radius: 0 0 5px 5px;
			-webkit-border-radius: 0 0 5px 5px;
			border-radius: 5px!important;
			border-top:solid 1px #C6C6C6 !important
		}
		.form-input-text:active , .form-input-text:focus {border-top:1px solid #38B2E5!important;}
		</style>
		<?
		if(isLogged()){
		if(!in_array($currentuser['id'], explode(',', $author['blocked']))){
			if($shout['privacy'] == '0' || ($shout['privacy'] == '1' && mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '2' && who = '{$currentuser['id']}' && user = '{$author['id']}'")))){ ?>
			<?=(!$rows ? '<div class="comments-empty">El shout no tiene comentarios, soyez le premier!</div>' : '')?>
		<div class="myComment clearfix">
			<div class="comment-box">
				<div id="procesando"></div>
				<div class="comment-data clearfix">
					<a href="<?=URL?>/<?=$currentuser['nick']?>" class="min-avatar">
						<img class="avatar-48 floatR" src="<?=AVATAR?>/48/<?=$currentuser['avatar']?>" alt="Avatar de Usuario en <?=$config['script_name']?>" onerror="error_avatar(this)" />
					</a>
				</div><!-- comment-data -->
				<div id="myComment-text-box" class="comment-text">
					<div class="error"><i class="icon loading-icon" style="display:none"></i><span class="error-text"></span></div>
					<div id="cont_comm" style="position:relative">
						<textarea id="body_comm" class="autogrow ui-corner-all form-input-text box-shadow-soft sizeLimit markItUpEditor" tabindex="1" placeholder="Escribir un comentario..."></textarea>
						<span style="font-size:16px;color:#999;font-weight:normal;margin:12px;float:right;" data-sizelimit="body_comm"></span>
						<div id="emoticonsList" style="display: none;">
							<?php
							$emoticons = array(
								':)' => 'smile.gif',
								';)' => 'wink.gif',
								':roll:' => 'roll.gif',
								':P' => 'tongue.gif',
								':D' => 'laughing.gif',
								':(' => 'sad.gif',
								'X(' => 'angry.gif',
								':cry:' => 'cry.gif',
								':twisted:' => 'twisted.gif',
								':|' => 'huh.gif',
								':?' => 's.gif',
								':cool:' => 'cool.gif',
								':oops:' => 'oops.gif',
								'^^' => 'grn.gif',
								':winky:' => 'winky.gif',
								':F' => 'drool.gif',
							);
							foreach($emoticons as $code => $src){
								echo '<a data-smile="',$code,'"><img src="',URL,'/img/smiles/',$src,'" /></a>';
							}
							?>
							<strong onclick="window.open('<?=URL?>/emoticones.php', '', 'width=180px,height=500px,scrollbars,resizable')">Ver m&aacute;s</strong>
						</div>
					</div>
					<button id="comment-button-text" tabindex="2" class="floatL ui-btn ui-state-default ui-corner-all box-shadow-soft ui-button ui-widget ui-button-text-only" onclick="shout.reply.add($('#body_comm'));"><span class="ui-button-text">Comentar</span></button>
				</div>
				<!-- recaptcha -->
				<div class="recaptcha hide floatL">
					<div id="recaptcha">
						<div id="recaptcha_image" style="border:1px solid #CCC;width:300px!important;margin-bottom:10px;float:none!important;"></div>
						<input type="text" id="recaptcha_response_field" name="recaptcha_response_field" class="ui-corner-all form-input-text box-shadow-soft" style="margin-left:0" />
						<br />
						<input type="submit" class="btn g" value="Enviar" onclick="shout.reply.add($('#body_comm'), true)" id="submit-shout-captcha" />
					</div>
				</div>
			</div>
		</div><!-- fin my comment -->
		<? }elseif($shout['privacy'] == '2'){ echo '<div class="comments-closed">Los comentarios est&aacute;n cerrados</div>'; } } } ?>
	</div>
</div>
<!-- fin main-col -->
<div id="sidebar">
	<div id="post-author-box" class="box"><!-- POST AUTHOR -->
		<div class="title clearfix">
			<h2 class="author-nick">
				<a rel="author" class="textlimit" data-width="162" style="display:block; max-width:162px; overflow:hidden" href="<?=URL?>/<?=$author['nick']?>"><?=$author['nick']?></a>
			</h2>
			<div class="action">
				<i class="icon <? $r = rankName($author['rank']); echo rankUrl($r); ?> hastipsy" title="<?=$r?>"></i>
				<i class="icon hastipsy <?=($author['gender'] == '1' ? 'male' : 'femme')?>" title="<?=($author['gender'] == '1' ? 'Hombre' : 'Mujer')?>"></i>
				<i class="icon flag"><img class="hastipsy country-name" title="<?=numtocname($author['country'])?>" src="<?=URL?>/img/flags/<?=numtoabbr($author['country'])?>.png" width="16" height="11" align="absmiddle" hspace="3"></i>
			</div>
		</div>
		<div class="author clearfix">
			<div class="floatL profile">
				<a href="<?=URL?>/<?=$author['nick']?>">
					<img class="big-avatar" src="<?=AVATAR?>/120/<?=$author['avatar']?>" onerror="error_avatar(this)">
				</a>
				<span class="rank<?=(isOnline($author['id']) ? ' online' : '')?> hastipsy"<?=(isOnline($author['id']) ? ' title="Usuario Online"' : '')?>><a rel="me" href="<?=URL?>/<?=$author['nick']?>"><?=$r?></a></span>
			</div>
			<? $ifh = iFollow('2', $author['id']); ?>
			<div class="stats">
				<div class="follow-buttons ">
					<a obj="user" objid="<?=$author['id']?>" class="btn g<?=($ifg ? '' : ' not-following')?>"<?=($ifh ? ' style="display:none"' : '')?>>
						<div class="btn-text follow-text"><i class="follow"></i>Seguir</div>
					</a>
					<a class="btn v<?=($ifh ? ' following' : '')?>"<?=(!$ifh ? ' style="display:none"' : '')?>>
						<div class="btn-text following-text"><i class="follow"></i>Siguiendo</div>
					</a>
					<a obj="user" objid="<?=$author['id']?>" class="btn r unfollowing" style="display:none">
						<div class="btn-text unfollow-text">Dejar de seguir</div>
					</a>
				</div>
				<!-- follow buttons -->
				<div id="user-metadata-post">
					<div>
						<i class="icon followers"></i>
						<span class="value followers-count">
							<a class="data-followers-count" rel="me" href="<?=URL?>/<?=$author['nick']?>/seguidores"><?=number_format(mysql_num_rows(mysql_query("SELECT id FROM follows WHERE what = '2' && who = '{$author['id']}'")), 0, '.', '.')?></a>
						</span>
						<span>Seguidores</span>
					</div>
					<div>
						<i class="icon points"></i>
						<span class="value"><? $p = mysql_fetch_row(mysql_query("SELECT SUM(pnum) FROM points WHERE user_to = '{$author['id']}'")); echo ($p[0] ? number_format($p[0], 0, '.', '.') : 0); ?></span>
						<span>Puntos</span>
					</div>
					<div>
						<i class="icon sprite-document-text-image"></i>
						<span class="value">
							<a rel="me" href="/<?=$author['nick']?>/mi"><?=number_format(mysql_num_rows(mysql_query("SELECT id FROM mi WHERE author = '{$author['id']}' && deleted = '0'")), 0, '.', '.')?></a>
						</span>
						<span>Shouts</span>
					</div>
				</div>
			</div>
			<div class="clearfix floatL view-more-content" style="width:100%;margin-top:10px">
				<span style="color:#999;font-size:11px">Acerca</span>
				<p style="font-size:12px;margin:0 0 5px 0"><?=htmlspecialchars($author['personal_text'])?></p>
				<a href="<?=URL?>/mensajes/a/<?=$author['nick']?>" class="require-login ui-btn ui-state-default mini-btn ui-button ui-widget ui-corner-all ui-button-text-only" role="button">
					<span class="ui-button-text"><i class="icon private-message"></i>Enviar mensaje</span>
				</a>
			</div>
		</div>
		<div class="read-more clearfix">
			<span class="show-more"><a onclick="nviewmore_authorprofile(true);">Ver m&aacute;s del autor &raquo;</a></span>
			<span class="show-less" style="display:none"><a onclick="nviewmore_authorprofile(false);">&laquo; Ver menos</a></span>
		</div>
	</div>
	<?
	$dS = ($currentuser['id'] == $shout['author'] || isAllowedTo('delete_shouts'));
	$dSD = isAllowedTo('delete_shouts_def');
	if($dS || $dSD){
	?>
	<div class="box">
		<div class="title clearfix"><h2>Opciones</h2></div>
		<div class="floatL" style="padding:6px" data-id="<?=$shout['id']?>">
			<? if($shout['deleted'] == '0'){ ?>
			<a class="btn g" onclick="shout.mod('delete', $(this), 0, $('#full-col'))">
				<div class="button-text"><img src="<?=URL?>/img/borrar.png" /> Borrar</div>
			</a>
			<? }else{ ?>
			<a class="btn g" onclick="shout.mod('reactivate', $(this), 0, $('#full-col'))">
				<div class="button-text"><i class="icon desblock"></i> Reactivar</div>
			</a>
			<?
			}
			if($dSD){ ?>
			<a class="btn r" onclick="shout.mod('delete-def', $(this), 0, $('#full-col'))">
				<div class="button-text"><i class="icon delete"></i> Borrar def.</div>
			</a>
			<? } ?>
		</div>
	</div>
	<? } ?>
	<div class="box"><?=advert(250, 250)?></div>
</div>