<?php
if(!defined('admin') || !isAllowedTo('pmcontrol')){ die; }

if($_GET['delete']){
	$id = (int) $_GET['delete'];
	echo '<div class="emptyData">';
	if(!mysql_num_rows(mysql_query("SELECT id FROM pms WHERE id = '$id'"))){
		echo 'El MP que quieres borrar no existe';
	}else{
		mysql_query("DELETE FROM pms WHERE id = '$id'") or die(mysql_error());
		echo 'MP borrado';
	}
	echo '<br /><a href="',htmlspecialchars($_SERVER['HTTP_REFERER']),'">Volver</a></div>';
	return;
}

$query = "SELECT p.*, u.nick, u.id AS uid FROM `pms` AS p LEFT JOIN users AS u ON u.id = p.user_from WHERE 1";

if($_GET['user']){
	$u = mysql_clean($_GET['user']);
	if(mysql_num_rows($q = mysql_query("SELECT id FROM users WHERE `".($_GET['dt'] == 'id' ? 'id' : 'nick')."` = '$u'"))){
		$q = mysql_fetch_row($q);
		$query .= " && (p.user_from = '{$q[0]}' || p.user_to = '{$q[0]}')";
	}
}
if($_GET['sniff_urls']){
	$regex = "REGEXP '(.*)(http://(www\.)?|\[url=(.*)\](.*)\[/url\]|\[url\])(.*)'";
	$query .= " && (p.title $regex || p.message $regex)";
}
if($_GET['sniff_imgs']){
	$regex = "REGEXP '(.*)(\.(png|jpe?g|[gt]iff?)|\[img=(.*)\](.*)\[/img\]|\[img\])(.*)'";
	$query .= " && (p.title $regex || p.message $regex)";
}
if($_GET['sniff_words']){
	$regex = "REGEXP '(.*)(un[ie]te|phpp?ost|sp(irate)?|desk(inet|eringa)|zin(final|comienzo|limite)|t[ua]ringax?|moo ?vax|amigo|hola|invito|te|comunidad|script|mejor)(.*)'";
	$query .= " && (p.title $regex || p.message $regex)";
}
if($_GET['not_mine']){ $query .= " && p.user_from != '{$currentuser['id']}'"; }

if($_GET['unread'] == '1'){
	$query .= " && p.readed_to = '1'";
}elseif($_GET['unread'] == '2'){
	$query .= " && p.readed_to = '0'";
}
if($_GET['q']){
	$filter = "LIKE '%".mysql_clean($_GET['q'])."%'";
	$query .= " && (p.title $filter || p.message $filter)";
}

$limit = 20;
$pn = ctype_digit($_GET['pn']) ? (int) $_GET['pn'] : 0;
$tp = ceil(mysql_num_rows(mysql_query($query)) / $limit);
if($pn > $tp){ $pn = $tp - 1; }

$order = array('p.title', 'LENGTH(p.message)', 'p.time');
$q = mysql_query($query." ORDER BY ".(ctype_digit($_GET['order_by']) && $_GET['order_by'] >= 0 && $_GET['order_by'] < count($order) ? $order[$_GET['order_by']] : 'p.time').' '.($_GET['dir'] == 'asc' ? 'ASC' : 'DESC').' LIMIT '.($pn * $limit).', '.$limit) or die('Error en "'.$query.'": '.mysql_error());

if(!mysql_num_rows(mysql_query("SELECT id FROM admin_logs WHERE user = '{$currentuser['id']}' && type = '16' && time > '".(time() - 600)."' && sa = '1'"))){
	mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '16', '1', '".time()."')") or die(mysql_error());
}
?>
<form method="get" action="" class="filter">
	<h2>Filtros</h2>
	<span style="color:#999">Nota: todos los filtros son <strong>opcionales</strong></span><br />
	<h3>Usuarios:</h3>
	<label class="next-dt opt">Conversaciones de:&nbsp;&nbsp;<input type="text" name="user" value="<?=htmlspecialchars($_GET['user'])?>" class="search-input ui-corner-all form-input-text box-shadow-soft" /></label><br />
	<div class="dt">
		<label><input type="radio" name="dt" value="id"<? if($_GET['dt'] == 'id'){ echo ' checked="checked"'; } ?> /> ID</label>
		<label><input type="radio" name="dt" value="nick"<? if($_GET['dt'] != 'id'){ echo ' checked="checked"'; } ?> /> Nick</label>
	</div>
	<h3>Opciones:</h3>
	<div class="opt" id="sniffer">
		<div class="percent-container">
			<div class="percent"></div>
		</div>
		<label><input type="checkbox" name="sniff_urls"<? if($_GET['sniff_urls']){ echo ' checked="checked"'; } ?> /> Con links</label>
		<label><input type="checkbox" name="sniff_imgs"<? if($_GET['sniff_imgs']){ echo ' checked="checked"'; } ?> /> Con im&aacute;genes</label>
		<label><input type="checkbox" name="sniff_words"<? if($_GET['sniff_words']){ echo ' checked="checked"'; } ?> /> Detectar spam</label>
		<hr />
		<label><input type="checkbox" name="not_mine"<? if($_GET['not_mine']){ echo ' checked="checked"'; } ?> /> Excluir mis mensajes</label>
	</div><br />
	<div class="opt">
		<label><input type="radio" name="unread" value="0"<?php if(!$_GET['unread'] || ($_GET['unread'] != '1' && $_GET['unread'] != '2')){ echo ' checked="checked"'; } ?> /> Todos</label>
		<label><input type="radio" name="unread" value="1"<?php if($_GET['unread'] == '1'){ echo ' checked="checked"'; } ?> /> Le&iacute;do</label>
		<label><input type="radio" name="unread" value="2"<?php if($_GET['unread'] == '2'){ echo ' checked="checked"'; } ?> /> No le&iacute;do</label>
	</div><br />
	<div class="opt">
		<span class="left-side">Buscar:</span>
		<textarea name="q" cols="30" rows="10" style="vertical-align:top;width:335px;height:150px" class="ui-corner-all form-input-text box-shadow-soft"><?=htmlspecialchars($_GET['q'])?></textarea>
	</div><br />
	<div class="opt">
		Ordenar: <br />
		<label><input type="radio" name="order_by" value="0"<? if(!$_GET['order_by']){ echo ' checked="checked"'; } ?> /> Asunto</label>
		<label><input type="radio" name="order_by" value="1"<? if($_GET['order_by'] == '1'){ echo ' checked="checked"'; } ?> /> Longitud del mensaje</label>
		<label><input type="radio" name="order_by" value="2"<? if($_GET['order_by'] == '2'){ echo ' checked="checked"'; } ?> /> Fecha</label>
	</div><br />
	<div class="opt">
		Orden: <br />
		<label><input type="radio" name="dir" value="asc"<? if($_GET['dir'] == 'asc'){ echo ' checked="checked"'; } ?> /> Ascendente</label>
		<label><input type="radio" name="dir" value="desc"<? if($_GET['dir'] != 'asd'){ echo ' checked="checked"'; } ?> /> Descendente</label>
	</div>
	<div style="margin:10px 0">
		<input type="submit" class="ui-btn" value="Filtrar" />
		<script type="text/javascript">$('.ui-btn').button();</script>
	</div>
</form>
<table class="linksList">
	<thead>
		<th></th>
		<th><a>ID</a></th>
		<th><a>De</a></th>
		<th><a>A</a></th>
		<th><a>Le&iacute;do</a></th>
		<th><a>Asunto</a></th>
		<th><a>Mensaje</a></th>
		<th><a>Fecha</a></th>
	</thead>
	<tbody>
		<?php while($f = mysql_fetch_assoc($q)){ ?>
		<tr>
			<td><a href="/admin/mps?delete=<?=$f['id']?>" onclick="admin_delete_pm(<?=$f['id']?>, this);return false;"><img src="<?=URL?>/img/borrar.png" alt="Borrar" title="Borrar MP" /></a></td>
			<td><?=$f['id']?></td>
			<td><a href="/<?=$f['nick']?>" class="hovercard" data-uid="<?=$f['uid']?>"><?=$f['nick']?></a></td>
			<? list($nick2) = mysql_fetch_row(mysql_query("SELECT nick FROM users WHERE id = '{$f['user_to']}'")); ?>
			<td><a href="/<?=$nick2?>" class="hovercard" data-uid="<?=$f['user_to']?>"><?=$nick2?></a></td>
			<td><?=($f['readed_to'] == '1' ? '<b style="color:green">S&iacute;</b>' : '<b style="color:red">No</b>')?></td>
			<td><?=htmlspecialchars($f['title'])?></td>
			<td style="font-size:8pt"><?php
			$s = strlen($f['message']);
			if($s > 100){
				echo htmlspecialchars(substr($f['message'], 0, 100)),'... <a onclick="mydialog.alert($(\'#message-',$f['id'],'-full\').html(), \'Ver MP\')">Ver m&aacute;s...</a>';
			}else{
				echo bbcode($f['message'], false, false, false, false);
			}
			?></td>
			<td><?=date('d/m/Y H:i:s', $f['time'])?></td>
			<div id="message-<?=$f['id']?>-full" style="display:none"><?=($s > 100 ? bbcode($f['message'], false, false, false, false) : '')?></div>
		</tr>
		<?php } ?>
	</tbody>
	<tfoot>
		<tr>
			<td colspan="8">
				<div class="nav-pages" style="width:98%">
					<?php
					$filters = 'user='.htmlspecialchars($_GET['user']).'&unread='.htmlspecialchars($_GET['unread']).'&q='.htmlspecialchars($_GET['q']).'&sniff='.($_GET['sniff'] ? '1' : '0').'&order_by='.htmlspecialchars($_GET['order_by']).'&dir='.($_GET['dir'] == 'desc' ? 'desc' : 'asc').'&sniff_all='.($_GET['sniff_all'] ? '1' : '0').'&sniff_urls='.($_GET['sniff_urls'] ? '1' : '0').'&sniff_imgs='.($_GET['sniff_imgs'] ? '1' : '0').'&sniff_words='.($_GET['sniff_words'] ? '1' : '0').'&not_mine='.($_GET['not_mine'] ? '1' : '0');
					if($pn != 0){ echo '<a class="before" href="?',$filters,'&pn=',($pn - 1),'"></a>'; }
					if($pn < ($tp - 1)){ echo '<a class="next" href="?',$filters,'&pn=',($pn + 1),'"></a>'; }
					?>
				</div>
			</td>
		</tr>
	</tfoot>
</table>
<style type="text/css">
form.filter{ padding: 10px 15px; }
form.filter input[type=text], form.filter textarea{ resize: none; }
form.filter label{ display: block; }
form.filter label span, .left-side{
	width: 50px;
	display: inline-block;
}
form.filter label input[type=text]{ width: 270px; }
form.filter div.dt{ display: none; }
form.filter div.dt label{
	display: inline-block!important;
	margin-right: 7px;
}
form.filter .opt{
	margin-left: 5px;
	background: #efefef;
	padding: 10px;
	border-radius: 3px;
	width: 400px;
}
form.filter .opt label input{ float: left; margin-top: 2px; margin-right: 5px; }
form.filter #sniffer .percent-container{
	background: #ccc;
	padding: 2px;
	line-height: 17px;
}
form.filter #sniffer .percent{
	width: 0;
	height: 17px;
	border-right: 1px solid #004B8D;
	border-left: 1px solid #004B8D;
	background: url('<?=URL?>/img/barra.gif') top left repeat-x;
}
form.filter hr, form.filter h3{ margin: 10px 0; }
</style>
<script type="text/javascript">
$(document).ready(function(){
	$('label.next-dt input').bind('keyup keydown keypress focus blur', function(){
		var p = $(this).parent().next();
		p.next()['slide' + ($.trim($(this).val()) ? 'Down' : 'Up')]();
	});
	$('#sniffer input[type=checkbox]').bind('click change', function percent_handler(){
		$('#sniffer .percent').animate({ width: Math.ceil(Math.ceil($('#sniffer .percent-container').width()) / $('#sniffer :checkbox').length) * $('#sniffer :checkbox:checked').length }, 300)
	});
	percent_handler();
});
function admin_delete_pm(id, o){
	if(!confirm('Estas seguro?')){ return false; }
	o = $(o);
	$.get(global_data.url + '/ajax/admin-pms.php', 'id=' + id, function(a){
		if(a != '1'){
			mydialog.alert(a, 'OOPS!');
			return false;
		}
		o.parents('tr').fadeOut('fast');
	});
}
</script>