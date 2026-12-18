<?php
if(!defined('admin') || !isAllowedTo('showcommvotes')){ die('xD'); }
$id = (int) $_GET['id'];
$view = ctype_digit($_GET['id']) && mysql_num_rows($q = mysql_query("SELECT t.title, SUM(po.pnum), g.name, g.urlname, g.description FROM group_posts AS t LEFT JOIN groups AS g ON g.id = t.group LEFT JOIN group_points AS po ON po.post = t.id WHERE t.id = '$id' GROUP BY t.id"));
if($view){
$q = mysql_fetch_assoc($q);
$pv = mysql_num_rows(mysql_query("SELECT id FROM group_points WHERE post = '$id' && pnum = '1'"));
$nv = mysql_num_rows(mysql_query("SELECT id FROM group_points WHERE post = '$id' && pnum = '-1'"));
$tv = $pv - $nv;
?>
<div class="emptyData" style="text-align:left">
	Comunidad: <b><?=htmlspecialchars($q['name']),'</b> <span style="color:gray">',htmlspecialchars(strlen($q['description']) > 50 ? substr($q['description'], 0, 47).'...' : $q['description'])?></span><br />
	Tema: #<?=$id?> - <a href="/comunidades/<?=$q['urlname']?>/<?=$id?>/<?=url($q['title'])?>.html" target="_blank"><?=htmlspecialchars($q['title'])?></a><br />
	Votos: <?=($pn + $nv)?><br />
	Puntuaci&oacute;n general: <?=($tv >= 0 ? '<strong style="color:green">+'.$tv.'</strong>' : '<strong style="color:red">'.$tv.'</strong>')?> (<span style="color:green">+<?=$pv?></span> / <span style="color:red">-<?=$nv?></span>)<br />
</div>
<hr style="margin:0" />
<div class="list">
	<?php
	$q = mysql_query("SELECT u.nick, v.pnum, v.time FROM users AS u LEFT JOIN group_points AS v ON u.id = v.user_from WHERE v.post = '$id' ORDER BY v.time ASC") or die(mysql_error());
	while(list($nick, $amount, $time) = mysql_fetch_row($q)){
		echo '<div class="list-element"><i class="icon thumb-',($amount == 1 ? 'up' : 'down'),' hover"></i> <a href="/perfil/',$nick,'" target="_blank">',$nick,'</a> vot&oacute; ',($amount == 1 ? '<span style="color:green">positivo</span>' : '<span style="color:red">negativo</span>'),' <span title="',date('d/m/Y \a \l\a\s H:i:s\h\s', $time),'">(',strtolower(timefrom($time)),')</span></div>';
	}
	?>
</div>
<? }else{
	if($_GET['id']){ echo '<div class="warningData">El tema no existe</div>'; } ?>
<form action="javascript:location.href = global_data.url + '/admin/votos-temas/'+$('#tid').val()" class="filterBy">
	<label>Ver votos del tema # <input type="text" id="tid" class="search-input ui-corner-all form-input-text box-shadow-soft" style="width:100px" /></label>
	<input type="submit" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" value="Ver votos" />
</form>
<? } ?>