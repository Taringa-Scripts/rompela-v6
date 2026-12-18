<?php
if(!defined($config['define'])) { include('../config.php'); include('../functions.php'); }
if($_GET['post_private']) { $_GET['post_private'] = (int) $_GET['post_private']; }
if(!$post) { if(!$_GET['post_private'] || !$_GET['post_id'] || ($_GET['post_private'] != 1 && $_GET['post_private'] != 2)) { die('0'); } else { $post = array('id' => mysql_clean($_GET['post_id']), 'private' => ($_GET['post_private'] == 1 ? 1 : 0)); } }
if(!$author && !$_GET['author']) { die('01'); }
if(!$author) { $author = array('id' => mysql_clean($_GET['author'])); }
if(!isset($author['rank'])) {
	$author = mysql_fetch_assoc(mysql_query("SELECT id, rank FROM `users` WHERE id = '".$author['id']."'"));
}
if(!ctype_digit($author['id'])) { die('02'); }
if($_GET['cpage']) { $cpage = (int) $_GET['cpage']; }
if(($post['private'] == 1 && !isLogged()) || !mysql_num_rows(mysql_query("SELECT * FROM `posts` WHERE id = '".$post['id']."'"))) { die('03'); }
if(!ctype_digit((string) $cpage)) { $cpage = 1; }
$tc = mysql_num_rows(mysql_query("SELECT * FROM `comments` WHERE post = '".$post['id']."'"));
$tp = ceil($tc); // for now dejalo asi
if(!$cpage) { $cpage = $tp; }
if($cpage > $tp) { $cpage = $tp; }
if($cpage < 1) { $cpage = 1; }
$cpage--;
$q = "SELECT * FROM `comments` WHERE post = '".$post['id']."' ORDER BY time ".($_GET['lc'] ? 'DESC' : 'ASC')." LIMIT ".($_GET['lc'] ? 1 : ($cpage*100).",100");
$query = mysql_query($q);
if(!$i) { $i = $_GET['i']; }
if(!ctype_digit((string) $i)) { $i = 0; }
$currentuser['blocked_array'] = (empty($currentuser['blocked']) ? array() : explode(',', $currentuser['blocked']));
$cvv = isAllowedTo('showcommvotes');
$bip = isAllowedTo('banip');
$cC = isAllowedto('comment_complaints');
$dC = isAllowedTo('deletecomments');
echo '<div class="title clearfix"><h2>',$tc,' comentario',($tc != 1 ? 's' : ''),'</h2></div>';
while($comment = mysql_fetch_array($query)) {
	$cauthor = mysql_fetch_array(mysql_query("SELECT nick, id, avatar, currentip FROM `users` WHERE id = '".$comment['author']."'"));
	$complaints = mysql_num_rows(mysql_query("SELECT id FROM `comment_complaints` WHERE comment = '".$comment['id']."'"));
	unset($hC, $bY);
	if($complaints >= 5) {
		$hC = true;
	} elseif($complaints > 0 && ($currentuser['id'] == $author['id'] || $cC)) {
		$bY = true;
	}
	// BLOQUEADOS!
	$iB = in_array($cauthor['id'], $currentuser['blocked_array']);
?>
<div id="div_cmnt_<?=$comment['id']?>" class="comment clearfix<?=($currentuser['id'] == $cauthor['id'] ? ' comment-highlight-own' : ''),($author['id'] == $cauthor['id'] ? ' comment-highlight-postauthor' : '')?>">
	<span class="quote-comment" style="display:none;"><?=htmlspecialchars($comment['message'])?></span>
	<div class="comment-data">
		<a href="<?=URL?>/<?=$cauthor['nick']?>" class="min-avatar"><img class="lazy avatar-48" data-original="<?=AVATAR?>/48/<?=$cauthor['avatar']?>" style="display:none;" /></a>
	</div>
	<div class="comment-text">
		<div class="comment-author clearfix">
			@<a href="<?=URL?>/<?=$cauthor['nick']?>" class="hovercard" data-uid="<?=$cauthor['id']?>"><?=$cauthor['nick']?></a>
			<span class="subtext">
				<span title="<?=date('d.m.Y \a \l\a\s H.i \h\s', $comment['time'])?>"><?=timefrom($comment['time'])?></span>
			</span>
			<?php
			// votos
			$vpos = mysql_num_rows(mysql_query("SELECT id FROM `comment_votes` WHERE comment = '".$comment['id']."' && amount = '1'"));
			$vneg = mysql_num_rows(mysql_query("SELECT id FROM `comment_votes` WHERE comment = '".$comment['id']."' && amount = '-1'"));
			$vtot = $vpos - $vneg;
			$votes = false;
			if($vpos || $vneg) { $votes = true; }
			?>
			<?=($cvv ? '<a target="_blank" href="'.URL.'/admin/votos-comentarios/'.$comment['id'].'">' : '')?><span class="hastipsy comment-votes-extra-container ratedcomment <?=($vtot >= 0 ? 'positivo' : 'negativo')?> thumb-up" style="" data-total-votes="<?=($vpos + $vneg)?>" data-positive-votes="<?=$vpos?>" data-negative-votes="<?=$vneg?>" title="+<?=$vpos?> / -<?=$vneg?>"><?=($votes ? ($vtot >= 0 ? '+' : '').$vtot : '')?></span><?=($cvv ? '</a>' : '')?>
		</div>
		<div class="comment-content"><?=bbcode($comment['message'])?></div>
	</div>
	<div class="comment-actions rounded shadow">
		<ul data-comment="<?=$comment['id']?>">
			<? if($currentuser['id'] != $cauthor['id']){ ?>
			<li><a title="Me gusta" class="require-login hastipsy like"><i class="icon thumb-up"></i></a></li>
			<li><a title="No me gusta" class="require-login hastipsy dislike"><i class="icon thumb-down"></i></a></li>
			<? } if(isLogged()){ ?>
				<li><a title="Citar" class="require-login hastipsy quote"><i class="icon quote"></i></a></li>
				<? if($currentuser['id'] != $cauthor['id']){ ?>
				<li<?=($iB ? ' style="display:none"' : '')?> data-type="block"><a title="Bloquear" class="require-login hastipsy block" data-uid="<?=$cauthor['id']?>"><i class="icon block"></i></a></li>
				<li<?=(!$iB ? ' style="display:none"' : '');?> data-type="desblock"><a title="Desbloquear" class="require-login hastipsy desblock" data-uid="<?=$cauthor['id']?>"><i class="icon desblock"></i></a></li>
			<? } if($currentuser['id'] == $cauthor['id'] || $dC){ ?>
				<li><a title="Borrar" class="require-login hastipsy delete"><i class="icon delete"></i></a></li>
			<? } } ?>
		</ul>
	</div>
</div>
<? } ?>
<div id="nc" style="display:none"></div>
<script type="text/javascript">$('img.lazy').lazyload({placeHolder:global_data.url+'/img/space.gif',sensitivity:300});</script>