<?php
include('../config.php');
include('../functions.php');
if(!mysql_num_rows($q = mysql_query("SELECT u.id AS uid, u.nick, u.avatar, c.id, c.author, c.message, c.time FROM `comments` AS c LEFT JOIN users AS u ON u.id = c.author WHERE c.id = '".mysql_clean($_GET['id'])."'"))){ die('El comentario no existe'); }
$c = mysql_fetch_assoc($q);
$p = mysql_fetch_row(mysql_query("SELECT author, private FROM `posts` WHERE id = '".$c['post']."'"));
$iL = isLogged();
if(!$iL && $p[1] == '1'){ die; }
$iB = isLogged() && in_array($c['author'], explode(',', $currentuser['blocked']));
$pv = mysql_num_rows(mysql_query("SELECT id FROM comment_votes WHERE comment = '{$c['id']}' && amount = '1'"));
$nv = mysql_num_rows(mysql_query("SELECT id FROM comment_votes WHERE comment = '{$c['id']}' && amount = '-1'"));
$tv = $pv - $nv;
?>1<div class="title clearfix">
	<h2><?=$c['nick']?> dijo:</h2>
</div>
<div class="new-comment<?=($p[0] == $c['author'] ? ' author' : '')?>" id="div_cmnt_<?=$c['uid']?>" data-cid="<?=$c['id']?>">
	<div class="top-detail"></div>
	<div class="main clearfix">
		<div class="user floatL">
			<a href="<?=URL?>/<?=$c['nick']?>"><img class="avatar-48 lazy" src="<?=AVATAR?>/48/<?=$c['avatar']?>" alt="Avatar de <?=$c['nick']?>" /></a>
			<div class="user-actions">
				<a href="<?=URL?>/mensajes/a/<?=$c['nick']?>" class="btn a">Mensaje</a>
			</div>
		</div>
		<div class="cont floatL">
			<div class="comm-cont">
				<div class="comm-title">
					<a href="<?=URL?>/<?=$c['nick']?>" class="nick hovercard" data-uid="<?=$c['uid']?>">@<?=$c['nick']?></a>
					<span class="time" title="<?=date('d.m.Y \a \l\a\s H.i \h\s', $c['time'])?>" ts="<?=$c['time']?>"><?=timefrom($c['time'])?></span>
					<span class="votes <?=(!$votes ? 'hide ' : '')?>floatR <?=($vtot >= 0 ? 'pos' : 'neg')?>" data-total-votes="<?=($vpos + $vneg)?>" data-positive-votes="<?=$vpos?>" data-negative-votes="<?=$vneg?>" title="+<?=$vpos?> / -<?=$vneg?>"><?=($votes ? ($vtot >= 0 ? '+' : '').$vtot : '')?></span>
				</div>
				<div class="comm-body"><?=bbcode($c['message'])?></div>
			</div>
			<div class="comm-actions clearfix">
				<?php if($iL){?>
				<a class="action floatL" data-action="quote"><span class="aicon quote"></span> Citar</a>
				<?} if($iL && ($currentuser['id'] == $c['uid'] || $dC)){?>
				<a class="action floatL" data-action="delete"><span class="aicon delete"></span> Eliminar</a>
				<?} if($iL && $currentuser['id'] != $c['uid']){?>
				<div class="comm-vote floatR clearfix">
					<a class="vote pos hastipsy" title="Votar positivo"></a>
					<a class="vote neg hastipsy" title="Votar negativo"></a>
				</div>
				<?}?>
			</div>
		</div>
	</div>
	<span class="quote-comment" style="display:none"><?=htmlspecialchars($c['message'])?></span>
</div>