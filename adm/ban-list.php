<?php
if(!defined('admin')) { die; }
if(!isAllowedTo('banlist')) { die; }
if(!mysql_num_rows(mysql_query("SELECT id FROM admin_logs WHERE user = '{$currentuser['id']}' && type = '9' && time > '".(time() - 300)."'"))){
	mysql_query("INSERT INTO admin_logs (user, type, time) VALUES ('{$currentuser['id']}', '9', '".time()."')") or die(mysql_error());
}
$sort_by = (!$_GET['sort_by'] || ($_GET['sort_by'] != 'nick' && $_GET['sort_by'] != 'mod' && $_GET['sort_by'] != 'reason' && $_GET['sort_by'] != 'from' && $_GET['sort_by'] != 'end' && $_GET['sort_by'] != 'active') ? 'from' : mysql_clean($_GET['sort_by']));
// ADD&nbsp;AF&nbsp;FROM&nbsp;ULIST
$pag = (!$_GET['pag'] || !ctype_digit($_GET['pag']) ? 1 : mysql_clean($_GET['pag']));
$q = ($_GET['q'] ? mysql_clean($_GET['q']) : '');
if($q) { $join = " INNER JOIN `users` ON bans.user = users.id WHERE users.nick LIKE '".$q."%'"; }
if($pag < 1) { $pag = 1;
} elseif($pag > ($totalPages = ceil(mysql_num_rows(mysql_query("SELECT bans.id FROM `bans`".$join))/50))) { $pag = $totalPages; }
if($pag == 0) { $pag++; }
$currentPage = $pag;
--$pag;
////
$up = '?q='.$q.'&sort_by='.$sort_by.'&pag=';
$us = '?q='.$q.'&pag='.$currentPage.'&sort_by=';
$uj = '?pag='.$currentPage.'&sort_by='.$sort_by.'&q=';

$limit = ' LIMIT '.($pag*50).',50';
//echo $limit;
?>
<script type="text/javascript">
$(document).ready(function() {
   $('#searchI').autocomplete('/ajax/search-user.php', {
		minChars: 1,
		width: 250
	}).result(function(event, data, formatted){
		location = '<?=$uj;?>'+data[1];
	});
});</script>
<div class="filterBy">
	<label>Buscar usuario: <input type="text" class="search-input ui-corner-all form-input-text box-shadow-soft" id="searchI" style="width:250px;" onkeyup="if((event.keyCode&&event.keyCode==13)||(event.which&&event.which==13)){location='<?=$uj;?>'+this.value;}" value="<?=htmlspecialchars($_GET['q'])?>" />
	<input type="button" style="margin-left: 5px;" onclick="location='<?=$uj;?>'+$('#searchI').val()" value="Buscar" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" /></label>
</div>
<!--ADD AFTER FROM ULIST-->
<table class="linksList">
		<thead>
			<tr>
				<th><a href="<?=$us;?>nick" <?=($sort_by == 'nick' ? ' class="here"' : '');?>>Usuario</a></th>
				<th><a href="<?=$us;?>mod" <?=($sort_by == 'mod' ? ' class="here"' : '');?>>Moderador</a></th>
                <th><a href="<?=$us;?>reason" <?=($sort_by == 'reason' ? ' class="here"' : '');?>>Causa</a></th>
				<th><a href="<?=$us;?>from" <?=($sort_by == 'from' ? ' class="here"' : '');?>>Desde</a></th>
                <th><a href="<?=$us;?>end" <?=($sort_by == 'end' ? ' class="here"' : '');?>>Hasta</a></th>
                <th><a href="<?=$us;?>active" <?=($sort_by == 'active' ? ' class="here"' : '');?>>Activo</a></th>
                <th></th>
			</tr>
		</thead>
		<tbody>
        <?php
		if($sort_by == 'nick' || $sort_by == 'mod') {
			$sort_byq = 'u2.nick';
            $orbu = " INNER JOIN users AS u2 ON bans.".($sort_by=='nick' ? 'user' : 'mod')." = u2.id";
        } elseif($sort_by == 'from') { $sort_byq = 'bans.id';
		} else {
			$sort_byq = 'bans.'.$sort_by;
		}          
		//$query = mysql_query("SELECT b.*, IF(b.end = 0, 1, 0) AS permanent FROM bans AS b, users AS u WHERE u.id = b.".($sort_by == 'mod' ? 'mod' : 'user')." ORDER BY ".$sort_by." ".($sort_by == 'reason' || $sort_by == 'mod' || $sort_by == 'nick' ? 'ASC' : 'DESC').", active DESC, permanent DESC, end DESC, time DESC") or die(mysql_error());
        $query = mysql_query("SELECT bans.*, IF(bans.end = 0, 1, 0) AS permanent FROM `bans`".$join.$orbu." ORDER BY ".$sort_byq." ".($sort_by == 'reason' || $sort_by == 'mod' || $sort_by == 'nick' ? 'ASC' : 'DESC').", bans.active DESC, permanent DESC, bans.end DESC, bans.time DESC".$limit) or die(mysql_error());
        if(!mysql_num_rows($query)) {
			echo '<tr><td colspan="7" style="text-align:center">No hay baneados</td></tr>';
		} else {
			while($ban = mysql_fetch_array($query)) {
				$mod = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '".$ban['mod']."'"));
				$user = mysql_fetch_row(mysql_query("SELECT nick FROM `users` WHERE id = '".$ban['user']."'"));
				echo '<tr>
						<td><a href="/perfil/'.$user[0].'">'.$user[0].'</a></td>
						<td><a href="/perfil/'.$mod[0].'">'.$mod[0].'</a></td>
						<td>'.htmlspecialchars($ban['reason']).'</td>
						<td>'.gmdate('d/m/Y H:i', $ban['time']).'</td>
						<td>'.($ban['end'] == '0' ? 'Permanente' : gmdate('d/m/Y H:i', $ban['end'])).'</td>
						<td>'.($ban['active'] == '1' ? 'S&iacute;' : 'No').'</td>
						<td>'.($ban['active'] == '1' ? '<a href="'.URL.'/admin/desbanear/?ban='.$ban['id'].'">Desbanear</a>' : '').'</td>
					</tr>';
			}
		} // M_N_R
		?>
        </tbody>
</table>
<div class="nav-pages">
	<?php
	if($currentPage > 1) echo '<a href="'.$up.($currentPage-1).'" class="before"></a>';
	if($currentPage < $totalPages) echo '<a href="'.$up.($currentPage+1).'" class="next"></a>';
	echo '<ul>';
	for($i=1;$i<=$totalPages;$i++) echo '<li'.($currentPage == $i ? ' class="active"' : '').'><a href="'.$up.$i.'">'.$i.'</a></li>';
	echo '</ul>';
	?>
</div>