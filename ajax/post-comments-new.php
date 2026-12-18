<?php
if(!defined($config['define'])){
	include('../config.php');
	include('../functions.php');
}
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
$iL = isLogged();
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

	// votos
	$vpos = mysql_num_rows(mysql_query("SELECT id FROM `comment_votes` WHERE comment = '".$comment['id']."' && amount = '1'"));
	$vneg = mysql_num_rows(mysql_query("SELECT id FROM `comment_votes` WHERE comment = '".$comment['id']."' && amount = '-1'"));
	$vtot = $vpos - $vneg;
	$votes = false;
	if($vpos || $vneg) { $votes = true; }
?>
<div class="new-comment<?=($currentuser['id'] == $cauthor['id'] ? ' own' : ''),($author['id'] == $cauthor['id'] ? ' author' : '')?>" id="div_cmnt_<?=$comment['id']?>" data-cid="<?=$comment['id']?>">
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
					<span class="time" title="<?=date('d.m.Y \a \l\a\s H.i \h\s', $comment['time'])?>" ts="<?=$comment['time']?>"><?=timefrom($comment['time'])?></span>
					<?=($cvv ? '<a target="_blank" href="'.URL.'/admin/votos-comentarios/'.$comment['id'].'">' : '')?><span class="votes <?=(!$votes ? 'hide ' : '')?>floatR <?=($vtot >= 0 ? 'pos' : 'neg')?> hastipsy" data-total-votes="<?=($vpos + $vneg)?>" data-positive-votes="<?=$vpos?>" data-negative-votes="<?=$vneg?>" title="+<?=$vpos?> / -<?=$vneg?>"><?=($vtot >= 0 ? '+' : ''),$vtot?></span><?=($cvv ? '</a>' : '')?>
				</div>
				<div class="comm-body"><?=bbcode($comment['message'])?></div>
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
	<span class="quote-comment" style="display:none"><?=htmlspecialchars($comment['message'])?></span>
</div>
<? } ?>
<div id="nc" style="display:none"></div>
<script type="text/javascript">$('img.lazy').lazyload({placeHolder:global_data.url+'/img/space.gif',sensitivity:300});</script>