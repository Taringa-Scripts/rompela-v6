<?php
if(!defined('admin') || !isAllowedTo('showcommvotes')){ die('<b>Fatal error:</b> unexpected <b>comepichas</b>, expecting <b>T_ADMIN</b> or <b>T_MOD</b> in <b>'.htmlspecialchars($_SERVER['REMOTE_ADDR']).'</b> on line <b>1</b>'); }
$id = (int) $_GET['id'];
if($id){
    $q = mysql_query("SELECT u.id AS uid, u.avatar AS uavatar, u.nick AS unick, c.message AS cmsg, c.id AS cid, c.time AS ctime FROM users AS u LEFT JOIN comments AS c ON u.id = c.author WHERE c.id = '$id'") or die(mysql_error());
}
$view = ctype_digit($_GET['id']) && mysql_num_rows($q);
if($view){
$q = mysql_fetch_assoc($q);
mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '8', '{$q['cid']}', '".time()."')") or die(mysql_error());
?>
<div id="div_cmnt_<?=$q['cid']?>" class="comment clearfix<?=($currentuser['id'] == $q['uid'] ? ' comment-highlight-own' : '" style="background:#fff')?>">
	<div class="comment-data">
		<a href="<?=URL?>/<?=$q['unick']?>" class="min-avatar"><img class="avatar-48" src="<?=AVATAR?>/48/<?=$q['uavatar']?>" style="margin:0" /></a>
	</div>
	<div class="comment-text">
		<div class="comment-author clearfix">
			@<a href="<?=URL?>/<?=$q['unick']?>" class="hovercard" data-uid="<?=$q['uid']?>"><?=$q['unick']?></a>
			<span class="subtext">
				<span title="<?=date('d/m/Y \a \l\a\s H:i:s\h\s', $q['ctime'])?>"><?=timefrom($q['ctime'])?></span>
			</span>
		<div class="comment-content"><?=bbcode($q['cmsg'])?></div>
		</div>
	</div>
</div>
<!-- fin comentario -->
<!-- votos -->
<div>
	<? $q = mysql_query("SELECT v.amount, u.nick, u.id, v.time FROM users AS u LEFT JOIN comment_votes AS v ON u.id = v.user WHERE v.comment = '$id' ORDER BY v.time ASC") or die(mysql_error()); ?>
	<table class="linksList">
		<thead>
			<tr>
				<th>Usuario</th>
				<th>Voto</th>
				<th>Fecha</th>
			</tr>
		</thead>
		<tbody>
		<?
		while(list($amount, $nick, $uid, $time) = mysql_fetch_row($q)){
			echo '<tr>
				<td>@<a href="',URL,'/',$nick,'" class="hovercard" data-uid="',$uid,'">',$nick,'</a></td>
				<td><i class="icon thumb-',($amount == 1 ? 'up' : 'down'),' hover" title="',($amount == 1 ? 'Positivo' : 'Negativo'),'"></i></td>
				<td title="',date('d/m/Y \a \l\a\s H:i:s\h\s', $time),'">(',timefrom($time),')</td>
			</tr>';
		}
		?>
		</tbody>
	</table>
	<br />
	<div class="emptyData">
		Votos totales: <strong><?=mysql_num_rows($q)?></strong><br />
		Puntuaci&oacute;n general:
		<?
		list($votes) = mysql_fetch_row(mysql_query("SELECT SUM(amount) FROM comment_votes WHERE comment = '$id'"));
		if($votes == ''){ $votes = 0; }
		echo ($votes >= 0 ? '<b style="color:green">+'.$votes.'</b>' : '<b style="color:red">'.$votes.'</b>');
		?>
	</div>
</div>
<? }else{
	if($_GET['id']){ echo '<div class="warningData">El comentario no existe</div>'; }
?>
<form action="javascript:location.href = global_data.url + '/admin/votos-comentarios/'+$('#vcv').val()" class="filterBy">
	<label>Ver votos del comentario # <input type="text" id="vcv" class="search-input ui-corner-all form-input-text box-shadow-soft" style="width:100px" /></label>
	<input type="submit" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" value="Ver votos" />
</form>
<? } ?>