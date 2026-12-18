<?php
include('../config.php');
include('../functions.php');
if(!mysql_num_rows($q = mysql_query("SELECT u.id AS uid, u.nick, u.avatar, c.id, c.author, c.message, c.time FROM `comments` AS c LEFT JOIN users AS u ON u.id = c.author WHERE c.id = '".mysql_clean($_GET['id'])."'"))){ die('El comentario no existe'); }
$c = mysql_fetch_assoc($q);
$p = mysql_fetch_row(mysql_query("SELECT author, private FROM `posts` WHERE id = '".$c['post']."'"));
if(!isLogged() && $p[1] == '1'){ die; }
$iB = isLogged() && in_array($c['author'], explode(',', $currentuser['blocked']));
?>1<div class="title clearfix">
	<h2><?=$c['nick']?> dijo:</h2>
</div>
<div id="div_cmnt_<?=$c['uid']?>" class="comment clearfix<?=($p[0] == $c['author'] ? ' comment-highlight-postauthor' : '')?>">
	<span class="quote_comment" style="display:none"><?=htmlspecialchars($c['message'])?></span>
	<div class="comment-data">
		<a href="<?=URL?>/<?=$c['nick']?>" class="min-avatar"><img class="avatar-48" src="<?=AVATAR?>/<?=$c['avatar']?>" onerror="error_avatar(this)" width="48" height="48" /></a>
	</div>
	<div class="comment-text">
		<div class="comment-author clearfix">		
			@<a href="<?=URL?>/<?=$c['nick']?>" class="hovercard" data-uid="<?=$c['uid']?>"><?=$c['nick']?></a>
			<span class="subtext">
				<span title="<?=date('d.m.Y \a \l\a\s H.i \h\s', $c['time'])?>"><?=timefrom($c['time'])?></span>
			</span>
			<?
			$pv = mysql_num_rows(mysql_query("SELECT id FROM comment_votes WHERE comment = '{$c['id']}' && amount = '1'"));
			$nv = mysql_num_rows(mysql_query("SELECT id FROM comment_votes WHERE comment = '{$c['id']}' && amount = '-1'"));
			$tv = $pv - $nv;
			?>
			<span class="hastipsy comment-votes-extra-container ratedcomment <?=($tv >= 0 ? 'positivo' : 'negativo')?> thumb-up" data-votes-total="<?=$tv?>" data-votes-positivo="<?=$pv?>" data-votes-negativo="<?=$nv?>" title="+<?=$pv?> / -<?=$nv?>"></span>
		</div>
		<div class="comment-content"><?=bbcode($c['message'])?></div>
	</div>
	<div class="comment-actions rounded shadow">
		<ul>
			<? if($currentuser['id'] != $c['author']){ ?>
			<li><a title="Me gusta" class="require-login hastipsy like"><i class="icon thumb-up"></i></a></li>
			<li><a title="No me gusta" class="require-login hastipsy dislike"><i class="icon thumb-down"></i></a></li>
			<? }
			if(isLogged()){ ?>
				<li><a title="Citar" class="require-login hastipsy quote"><i class="icon quote"></i></a></li>
				<? if($currentuser['id'] != $cauthor['id']){ ?>
				<li<?=($iB ? ' style="display:none"' : '')?> data-type="block"><a title="Bloquear" class="require-login hastipsy block" data-uid="<?=$c['author']?>"><i class="icon block"></i></a></li>
				<li<?=(!$iB ? ' style="display:none"' : '');?> data-type="desblock"><a title="Desbloquear" class="require-login hastipsy desblock" data-uid="<?=$c['author']?>"><i class="icon desblock"></i></a></li>
			<? } if($currentuser['id'] == $cauthor['id'] || isAllowedTo('deletecomments')){ ?>
				<li><a title="Borrar" class="require-login hastipsy delete"><i class="icon delete"></i></a></li>
			<? } } ?>
		</ul>
	</div>
</div>