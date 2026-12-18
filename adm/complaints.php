<?php
if(!defined('admin')) { die; }
if(!isAllowedTo('complaints')) { die; }
$sort_by = (!$_GET['sort_by'] || ($_GET['sort_by'] != 'nick' && $_GET['sort_by'] != 'mod' && $_GET['sort_by'] != 'reason' && $_GET['sort_by'] != 'from' && $_GET['sort_by'] != 'end' && $_GET['sort_by'] != 'active') ? 'from' : mysql_clean($_GET['sort_by']));
// Por si alguno se le ocurre leer esto... no me quise complicar la vida, asi que lo hice a las malas...
$posts = array();
$query = mysql_query("SELECT DISTINCT post FROM `complaints` GROUP BY post ORDER BY COUNT(*) DESC") or die(mysql_error());
if(!mysql_num_rows($query)) { echo '<div class="emptyData">No hay posts en revisi&oacute;n en este momento</div>'; return; }
while($f = mysql_fetch_array($query)) { if(!in_array($f['post'], $posts)) { $posts[] = $f['post']; } }
$c = count($posts);
?>
<script type="text/javascript">
var post_c_n = new Array();
</script>
<style type="text/css">
.ptitle{
	font-size: 10.5pt;
}
.cdate{
	color: #666;
	font-size: 11px;
}
.ui-button-text{
	line-height: 1 !important;
}
.ui-button span{
	float: none !important;
}
.clist li{
	padding: 5px;
	border-bottom: dotted 1px #eee;
}
.caption{
	color: #666;
	font-weight: bold;
}
</style>
<div class="list">
<?php
for($i=0;$i<$c;$i++) {
	$qpost = mysql_fetch_array(mysql_query("SELECT id, cat, title, time, author FROM `posts` WHERE id = '".$posts[$i]."'"));
	$cat = mysql_fetch_array(mysql_query("SELECT name, urlname FROM `categories` WHERE id = '".$qpost['cat']."'"));
	$author = mysql_fetch_array(mysql_query("SELECT nick FROM `users` WHERE id = '".$qpost['author']."'"));
	$comp = mysql_query("SELECT * FROM `complaints` WHERE post = '".$qpost['id']."' ORDER BY time DESC") or die(mysql_error());
	$compr = mysql_num_rows($comp);
	$l = 0;
	$nl = 1;
	?>
	<div class="list-element clearfix" id="post_d_<?=$qpost['id']?>">
		<div class="floatR">
			<a href="#s" class="ui-btn ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" onclick="admin.complaints.show(this, <?=$qpost['id']?>, 'all');return false;">Ver todas &raquo;</a>
		</div>
		<div class="clearfix" style="margin-bottom:7px">
			<i class="icon <?=$cat['urlname']?>" title="<?=$cat['name']?>" style="margin-top:2px"></i>
			<a class="ptitle" href="<?=URL?>/posts/<?=$cat['urlname']?>/<?=$qpost['id']?>/<?=url($qpost['title'])?>.html" target="_blank"><?=htmlspecialchars($qpost['title'])?></a> por @<a class="hovercard" data-uid="<?=$qpost['author']?>" href="<?=URL?>/<?=$author['nick']?>" target="_blank"><?=$author['nick']?></a>
			<span title="<?=timefrom($qpost['time'])?>" class="cdate">(<?=date('d/m/Y H:i', $qpost['time'])?>)</span>
		</div>
		<div style="margin-bottom:7px">
			<a type="button" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" onclick="admin.complaints.action('accept', <?=$qpost['id']?>)">Aceptar</a>
			<a type="button" class="ui-btn ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" onclick="admin.complaints.action('validate', <?=$qpost['id']?>)">Validar</a>
			<a type="button" class="ui-btn ui-button-negative ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" onclick="admin.complaints.action('reject', <?=$qpost['id']?>)">Rechazar</a>
		</div>
		<!--<a class="btnActions" style="border:1px solid #0C0;background-color:#6FD966;" href="#" onclick="admin_complaints_action(\'accept\', '.$qpost['id'].');return false;">Aceptar</a><a class="btnActions" href="#" onclick="admin_complaints_action(\'validate\', '.$qpost['id'].');return false;">Validar</a><a class="btnActions" style="border:1px solid #C00;background-color:#DC535C;" href="#" onclick="admin_complaints_action(\'reject\', '.$qpost['id'].');return false;">Rechazar</a><br /><br /><div style="clear:both"></div>';-->
		<script type="text/javascript">post_c_n[<?=$qpost['id']?>] = <?=$compr?>;</script>
		<ul class="clist">
		<?php
		while($com = mysql_fetch_array($comp)) {
			$l++;
			$u = mysql_fetch_array(mysql_query("SELECT nick FROM `users` WHERE id = '".$com['user']."'"));
			if($l == 1) { echo '<li><a href="#s" class="ui-btn ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" onclick="admin.complaints.show(this, '.$qpost['id'].', '.$nl.');return false;" class="link'.$qpost['id'].'" style="display">Ver 5 m&aacute;s</a></li>'; }
			echo '<li class="list-single clearfix pc'.$qpost['id'].' nl'.$nl.' cid'.$com['id'].'" style="display:none;">
				<div class="floatR">
					<a class="ui-btn ui-button-negative ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" href="#" onclick="if(confirm(\'&iquest;Seguro que quieres borrar esta denuncia?\nBorrar&aacute;s la denuncia pero no el post.\n\nEsto debes usarlo solo si esta denuncia no es correcta, por no estar justificada (ser spam)\nComo por ejemplo, si la raz&oacute;n fuera algo como fefigFIgfI...\')) admin.complaints.delete('.$qpost['id'].', '.$com['id'].');return false" title="Borrar denuncia">Borrar denuncia</a>
				</div>
				@<a class="hovercard" data-uid="'.$com['user'].'" href="'.URL.'/'.$u['nick'].'/">'.$u['nick'].'</a> <span class="cdate">('.gmdate('d.m.Y H:i:s', $com['time']).')</span>:
				<br /><span class="caption">Raz&oacute;n:</span> ';
			switch($com['reason']) {
				case 0: echo 'Re-post'; break;
				case 1: echo 'Se hace Spam'; break;
				case 2: echo 'Tiene links muertos'; break;
				case 3: echo 'Es Racista o irrespetuoso'; break;
				case 4: echo 'Contiene informaci&oacute;n personal'; break;
				case 5: echo 'El Titulo esta en may&uacute;scula'; break;
				case 6: echo 'Contiene Pedofilia'; break;
				case 7: echo 'Es Gore o asqueroso'; break;
				case 8: echo 'Est&aacute; mal la fuente'; break;
				case 9: echo 'Post demasiado pobre / Crap'; break;
				case 10: echo $config['script_name'].' no es un foro'; break;
				case 11: echo 'No cumple con el protocolo'; break;
				case 12: echo 'Otra raz&oacute;n (especificar)'; break;
			}
			echo '<br /><div class="caption">Comentario:</div>'.htmlspecialchars($com['comment']).'</li>';
			if($l == 5) { $l = 0; $nl++; }
		}
		if(($i+1) != $c) { echo '<hr />'; }
		?>
		</ul>
	</div>
<?}?>
</div>