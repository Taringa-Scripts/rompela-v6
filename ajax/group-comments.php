<?php
//if(!isLogged()) { die('No estas logeado'); }
if($_GET['_']) {
	include('../config.php');
	include('../functions.php');
	if(!$_GET['group'] || !mysql_num_rows($qgroup = mysql_query("SELECT * FROM `groups` WHERE id = '".mysql_clean($_GET['group'])."'"))) { die('Error de usuario'); }
	$group = mysql_fetch_array($qgroup);
	if(mysql_num_rows($q = mysql_query("SELECT * FROM `group_members` WHERE `group` = '".$group['id']."' AND user = '".$currentuser['id']."'"))) {
		$currentuser['group'] = mysql_fetch_array($q);
		$currentuser['isMember'] = true;
	}
	/*if(!mysql_num_rows($qpost = mysql_query("SELECT id FROM `group_posts` WHERE id = '".mysql_clean($_GET['post_id'])."' && `group` != '".$group['id']."'"))) {
		die('No existe el post o no pertenece a la comunidad');
	}*/
} else {
	if(!$group || !is_array($group) || !mysql_num_rows(mysql_query("SELECT * FROM `groups` WHERE id = '".mysql_clean($group['id'])."'"))) { die('¬¬'); }
}
if($group['private'] == '1' && !isLogged()) { die('La comunidad es privada, unete para ver los comentarios'); }
if(groupBan($group['id'])) { die('Has sido baneado de esta comunidad'); }
//-------------------------------
if(!$post) { if(!$_GET['post_private'] || !$_GET['post_id'] || ($_GET['post_private'] != 1 && $_GET['post_private'] != 2)) { die('0'); } else { $post = array('id' => mysql_clean($_GET['post_id']), 'private' => ($_GET['post_private'] == 1 ? 1 : 0)); } }
if(!$group) { if(!$_GET['group']) { die('0'); } else { $group = array('id' => mysql_clean($_GET['group'])); } }
if(!$author && !$_GET['author']) { die('01'); }
if(!$author) { $author = array('id' => mysql_clean($_GET['author'])); }
if(!ctype_digit($author['id'])) { die('02'); }
if($_GET['cpage']) { $cpage = (int) $_GET['cpage']; }
if(!isAllowedTo('delete_post_groups') && !groupAllowedTo('see_unactive_posts', $group['id'])) { $atq = " && active = '1'"; }
if(!mysql_num_rows(mysql_query("SELECT id FROM `group_posts` WHERE id = '".$post['id']."' && `group` = '".$group['id']."'".$atq))) { die('03'); }
if(!ctype_digit((string) $cpage)) { $cpage = 1; }
$tp = ceil(mysql_num_rows(mysql_query("SELECT * FROM `group_comments` WHERE post = '".$post['id']."'")));
if(!$cpage) { $cpage = $tp; }
if($cpage > $tp) { $cpage = $tp; }
if($cpage < 1) { $cpage = 1; }
$cpage--;
// $q = "SELECT * FROM `group_comments` WHERE post = '".$post['id']."' ORDER BY time ASC LIMIT ".($_GET['lc'] ? 1 : ($cpage*20).",20");
$q = "SELECT * FROM `group_comments` WHERE post = '".$post['id']."' ORDER BY time ASC";
$query = mysql_query($q);
if(!$i) { $i = $_GET['i']; }
if(!ctype_digit((string) $i)) { $i = 0; }
//-----------------------
$currentuser['blocked_array'] = (empty($currentuser['blocked']) ? array() : explode(',', $currentuser['blocked']));
// LOL ^
$dC = isAllowedTo('deletecomments');
while($comment = mysql_fetch_assoc($query)) {
	$cauthor = mysql_fetch_assoc(mysql_query("SELECT id, nick, avatar FROM `users` WHERE id = '".$comment['author']."'"));
	$iB = in_array($cauthor['id'], $currentuser['blocked_array']);
	$vpos = mysql_num_rows(mysql_query("SELECT id FROM group_comment_votes WHERE comment = '{$comment['id']}' && amount = '1'"));
	$vneg = mysql_num_rows(mysql_query("SELECT id FROM group_comment_votes WHERE comment = '{$comment['id']}' && amount = '-1'"));
	$vtot = $vpos - $vneg;
   ?>
<div id="div_cmnt_<?=$comment['id']?>" class="comment answer clearfix<?=($currentuser['id'] == $cauthor['id'] ? ' comment-highlight-own' : ''),($author['id'] == $cauthor['id'] ? ' comment-highlight-postauthor' : '')?>">
	<span class="quote-comment" style="display:none;"><?=htmlspecialchars($comment['message'])?></span>
	<div class="comment-data">
		<a href="<?=URL?>/<?=$cauthor['nick']?>" class="min-avatar"><img class="lazy avatar-48" data-original="<?=AVATAR?>/<?=$cauthor['avatar']?>" width="48" height="48" style="display:none;" /></a>
	</div>
	<div class="comment-text">
		<div class="comment-author clearfix">
			#<?=++$i?> - @<a href="<?=URL?>/<?=$cauthor['nick']?>" class="hovercard" data-uid="<?=$cauthor['id']?>"><?=$cauthor['nick']?></a>
			<span class="subtext">
				<span title="<?=date('d.m.Y \a \l\a\s H.i \h\s', $comment['time'])?>"><?=timefrom($comment['time'])?></span>
			</span>
			<span class="<?=($vtot ? '' : 'hide ')?>hastipsy comment-votes-extra-container ratedcomment <?=($vtot >= 0 ? 'positivo' : 'negativo')?> thumb-up" data-votes-total="<?=$vtot?>" data-positive-votes="<?=$vpos?>" data-negative-votes="<?=$vneg?>" title="+<?=$vpos?> / -<?=$vneg?>"><?=($vtot >= 0 ? '+'.$vtot : $vtot)?></span>
		</div>
		<div class="comment-content"><?=bbcode($comment['message'], false, true, true)?></div>
	</div>
	<div class="comment-actions rounded shadow">
		<ul data-comment="<?=$comment['id']?>">
			<? if(isLogged()){ ?>
				<li><a title="Citar" class="require-login hastipsy quote"><i class="icon quote"></i></a></li>
				<? if($currentuser['id'] != $cauthor['id']){ ?>
				<li><a title="Me gusta" class="hastipsy like"><i class="icon thumb-up"></i></a></li>
				<li><a title="No me gusta" class="hastipsy dislike"><i class="icon thumb-down"></i></a></li>
				<li<?=($iB ? ' style="display:none"' : '')?> data-type="block"><a title="Bloquear" class="require-login hastipsy block" data-uid="<?=$cauthor['id']?>"><i class="icon block"></i></a></li>
				<li<?=(!$iB ? ' style="display:none"' : '')?> data-type="desblock"><a title="Desbloquear" class="require-login hastipsy desblock" data-uid="<?=$cauthor['id']?>"><i class="icon desblock"></i></a></li>
			<? } if($currentuser['id'] == $post['author'] || $dC){ ?>
				<li><a title="Borrar" class="require-login hastipsy delete"><i class="icon delete"></i></a></li>
			<? } } ?>
		</ul>
	</div>
</div>
<? }
//} // MNR
?><div id="nc" style="display:none"></div>
<script type="text/javascript">$('img.lazy').lazyload({placeHolder:global_data.url+'/img/space.gif',sensitivity:300});</script>