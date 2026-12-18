<?php
defined('ok') or die;
?>
<script type="text/javascript" src="<?=URL?>/js/mi.js"></script>
<div id="deleteWallObject-dialog" title="Eliminar mensaje" style="display:none"><p>&iquest;Seguro que deseas borrar esta publicaci&oacute;n?</p></div>
<div id="full-col">
    <div style="padding:0" class="activity-element clearfix image wallpost" id="wPost<?=$wpub['id']?>" data-objid="<?=$wpub['id']?>" data-wall="<?=$wpub['user']?>" data-unfollow="user;<?=$wpub['author']?>">
        <a href="<?=URL?>/<?=$wpub['nick']?>" class="avatar"><img src="<?=AVATAR, '/48/', $wpub['avatar']?>" /></a>
        <div class="activity-content">
            <span class="dialog"></span>
            <div class="activity-header clearfix">
                @<a class="hovercard" href="<?=URL?>/<?=$wpub['nick']?>" data-uid="<?=$wpub['author']?>"><?=$wpub['nick']?></a> dijo
            </div>
            <p><?=bbcode($wpub['body'], false, true, true, true, true)?></p>
			<?=shout_attachment(array('attachment_type' => $wpub['type'], 'attachment' => $wpub['attachment'], 'id' => $wpub['id']), false)?>
        </div>
        <div class="clearfix shout-footer">
            <div class="date-icon">
                <i class="shout icon"></i> <a href="<?=URL, '/', $user['nick']?>" title="<?=timefrom($wpub['time'])?>" ts="<?=$wpub['time']?>" class="date"><?=timefrom($wpub['time'])?></a>
            </div>
            <div class="w-action-list" data-id="209" data-wall="2">
                <div class="require-login button-action-s wall-action-vote hastipsy pointer" title="Me gusta">
                    <i class="icon s-like"></i>
                    <div class="action-number">
                        <span><?=mysql_num_rows(mysql_query("SELECT id FROM wall_likes WHERE pub = '{$wpub['id']}'"))?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="box" id="comment-linked"></div>
    <div id="comments" class="box content-safe in-shout">
        <!--<div class="title clearfix">
            <span class="action"><a class="hide" href="/rss/shouts/316925"><i class="icon rss"></i></a></span>
        </div>-->
	<?php
	$q = "SELECT c.*, u.nick, u.avatar FROM wall_comments AS c LEFT JOIN users AS u ON c.user = u.id WHERE c.pub = '{$wpub['id']}'";
	$q = mysql_query($q); // TODO: PAGINADO
	$rows = mysql_num_rows($q);
	?>
		<script type="text/javascript"> var replies = <?=$rows?>; </script>
        <div class="content-safe">
            <div class="title clearfix" id="comments-title">
                <h2><?=$rows?> comentarios</h2>
            </div>
            <div id="comments-content">
				<?php
				if(isLogged()) $currentuser['blocked_array'] = !$currentuser['blocked_array'] ? array() : explode(',', $currentuser['blocked']);
				$dC = isAllowedTo('delete_shout_replies');
				while($f = mysql_fetch_assoc($q)){?>
				<div class="comment-replies-container">
					<div id="div_cmnt_<?=$f['id']?>" class="comment clearfix div_cmnt_<?=$f['id']?>" data-owner="<?=$f['user']?>" data-signature="<?=$f['id']?>">
						<span style="display: none;" class="quote-comment"><?=htmlspecialchars($f['body'])?></span>
						<div class="comment-data">
							<a href="<?=URL, '/', $f['nick']?>" class="min-avatar">
								<img style="display: none;" src="<?=AVATAR, '/48/', $f['avatar']?>" class="lazy avatar-48" orig="<?=AVATAR, '/48/', $f['avatar']?>">
							</a>
						</div>
						<div class="comment-text">
							<div class="comment-author clearfix">
								<span style="display:block; float:left;">
									@<a href="<?=URL, '/', $f['nick']?>" class="hovercard" data-uid="<?=$f['user']?>"><?=$f['nick']?></a>
									<span class="subtext"><span title="<?=date('d.m.Y H:i \h\s.', $f['time'])?>" ts="<?=$f['time']?>"><?=timefrom($f['time'])?></span></span>
								</span>
							</div>
							<div class="comment-content"><?=bbcode($f['body'], false, true, true, true, true)?></div>
						</div>
						<div class="comment-actions rounded shadow">
							<ul>
								<li class="answerCitar">
									<a onclick="comment.quote(<?=$f['id']?>);" class="hastipsy" original-title="Citar"><i class="icon quote"></i></a>
								</li>
								<?if(isLogged() && $currentuser['id'] != $f['user']){
									$b = isLogged() && in_array($f['user'], $currentuser['blocked_array']);
								?>
								<li class="bloquear desbloquear_<?=$f['user']?>"<?=(!$b ? ' style="display: none"' : '')?>>
									<a title="Desbloquear Usuario " onclick="buser(<?=$f['user']?>, true);$('.comment-actions li.desbloquear_<?=$f['user']?>').hide();$('.comment-actions li.bloquear_<?=$f['user']?>').show()"><i class="icon desblock"></i></a>
								</li>
								<li class="bloquear bloquear_<?=$f['user']?>"<?=($b ? ' style="display: none"' : '')?>>
									<a title="Bloquear Usuario" class="hastipsy" onclick="buser(<?=$f['user']?>)"><i class="icon block"></i></a>
								</li>
								<?}
								if(isAllowedTo('delete_shout_replies')){?>
								<li class="iconDelete">
									<a title="Borrar comentario" class="hastipsy" onclick="wall.delReply(<?=$f['id']?>);"><i class="icon delete"></i></a>
								</li>
								<?}?>
							</ul>
						</div>
					</div>
					<div class="comment-replies"></div>
					<div class="replyBox"></div>
				</div>
				<?}?>
                <script type="text/javascript">
				$('img.lazy').lazyload({placeHolder:global_data.img+'images/space.gif',sensitivity:300});
                var zIndexNumber = 99;$('div.avatar-box').each(function(){$(this).css('zIndex', zIndexNumber);zIndexNumber -= 1});
                </script>
				<script type="text/html" id="comment_reply_template">
				<div id="div_cmnt_<%= id %>" class="comment clearfix <% if (status != 0 && status != 7) { %> deleted-comment <% } %>">
					<span id="citar_comm_<%= id %>" style="display: none;"><%= body %></span>
					<div class="comment-data">
						<a class="min-avatar" href="<%= profile %>">
							<img class="avatar-32" src="<%= avatar %>" />
						</a>
					</div>
					<div class="comment-text">
						<div class="comment-author clearfix">
							@<a href="<%= profile %>"><%= nick %></a>
											<span class="subtext">
								<span title="<%= fecha_formato %>" ts="<%= strtotime %>">
									<%= fecha_palabras %>
								</span>
							</span>
							<span class="hastipsy comment-votes-extra-container ratedcomment <%= reply_span_class %> <%= reply_thumb_class %>"
								style="<%= reply_score_style %>"
								data-votes-total="<%= score %>"
								data-votes-positivo="<%= positive %>"
								data-votes-negativo="<%= negative %>"
								title="+<%= positive %>/ -<%= negative %>">
								<%= reply_span_text %>
							</span>
							<div class="comment-content">
								<% if (status == 0 || status == 7 ) { %>
									<%= body %>
								<% } %>
							</div>
						</div>
					</div>
					<div class="comment-actions rounded shadow">
						<ul>


						<% if ((status == 0 || status == 7 ) && canVote == 1) { %>
							<li class="">
								<a title="Me gusta" class="require-login hastipsy" onclick="Comments.vote(this, <%= id %>, <%= owner %>, 1, '<%= secretKey %>',<%= parent %>)">
									<i class="icon thumb-up"></i>
								</a>
							</li>
							<li class="">
								<a title="No me gusta" class="require-login hastipsy" onclick="Comments.vote(this, <%= id %>, <%= owner %>, -1, '<%= secretKey %>',<%= parent %>)">
									<i class="icon thumb-down"></i>
								</a>
							</li>
						<% } %>

										<% if ((status == 0 || status == 7 ) && canVote == 1 && userBlocked == 0) { %>
							<li class="answerCitar">
								<a title="Responder" class="hastipsy" onClick="Comments.replyBox(<%= parent %>, '@<%= nick %>')">
									<i class="icon reply"></i>
								</a>
							</li>
							<% } %>

									<% if (canVote == 1) { %>
							<li class="bloquear desbloquear_<%= owner %>" <% if (userBlocked == 0){ %> style="display: none" <% } %> >
									<a title="Desbloquear Usuario" onclick='bloquear("<%= owner %>", false, "comentarios"); return false;'>
									<i class="icon desblock"></i>
								</a>
							</li>
							<li class="bloquear bloquear_<%= owner %>" <% if (userBlocked == 1){ %> style="display: none" <% } %>>
								<a title="Bloquear Usuario"  class="hastipsy" onclick='bloquear("<%= owner %>", true, "comentarios"); return false;'>
									<i class="icon block"></i>
								</a>
							</li>
							<% } %>


									<% if ((status == 0 || status == 7 ) && canVote == 1) { %>
							<li class="iconDelete">
								<a  class="hastipsy" title="Denunciar comentario" original-title="Denunciar comentario" onclick="comment_report(<%= id %>, <%= owner %>, <%= parent_id %>, <%= parent_owner %>, Comments.objectType)">
										<i class="icon report-c"></i>
								</a>
							</li>
						<% } %>

						<% if ((status == 0 || status == 7 ) && canDelete == 1) { %>
							<li class="iconDelete">
								<a onclick="Comments.replyDel(<%= id %>,<%= owner %>,<%= parent %>);" class="hastipsy" original-title="Borrar comentario">
									<i class="icon delete"></i>
								</a>
							</li>
						<% } %>

						</ul>
					</div>
				</div>
			</script>
            </div>
			<?if(!$rows){?>
            <div class="comments-empty">No hay comentarios. &iexcl;S&eacute; el primero!</div>
			<?}?>
        </div>
    </div>
	<?php
	//$user['wall_privacy'] = '2';
	if(isLogged() && !in_array($currentuser['id'], $user['blocked_array']) && ($user['id'] == $currentuser['id'] || ($user['wall_privacy'] == '1' && iFollow('2', $currentuser['id'], $user['id'])) || !$user['wall_privacy'])){?>
	<div id="replyBox">
		<div id="replyComment">
			<div class="myComment clearfix">
				<div id="procesando"></div>
				<div class="comment-data clearfix" style="width:32px;">
					<a href="<?=URL, '/', $currentuser['nick']?>" class="min-avatar">
						<img class="avatar-32 floatR" src="<?=AVATAR, '/32/', $currentuser['avatar']?>" onerror="error_avatar(this)" />
					</a>
				</div><!-- comment-data -->
				<!--<div id="myComment-text-box" class="comment-text">
					<div class="error"><i class="icon loading-icon" style="display:none;"></i></div>
					<div id="cont_reply" style="position:relative">
						<textarea id="body_comm_reply_638578" class="ubertext-me ui-corner-all form-input-text box-shadow-soft markItUpEditor" tabindex="1" placeholder="Escribir un comentario..." style="resize:none;"></textarea>
						<span style="font-size:16px;color:#999;font-weight:normal;margin:12px;float:right;"></span>
					</div>
					<button id="comment-button-text" tabindex="2" class="btn g require-login" onclick="Comments.replyAdd('wallpost', 638578)">Comentar</button>
				</div>-->
				<div id="cont_comm" class="comment-text" style="position:relative">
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
					<button id="comment-button-text" tabindex="2" class="btn g require-login" onclick="wall.reply(<?=$wpub['id']?>, $('#body_comm'))">Comentar</button>
				</div>
			</div>
		</div>
	</div>
	<!--<style type="text/css">
	#replyComment .markItUpHeader {width: 530px !important;}
	</style>-->
	<?}else{?>
    <div class="comments-closed">
        Solo pueden comentar los usuarios que <?=$user['nick']?> sigue.
    </div>
	<?}?>
</div>