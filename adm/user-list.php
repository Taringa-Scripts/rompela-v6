<?php
if(!defined('admin')) { die; }
if(!isAllowedTo('userlist')) { die; }
$l = 50;
if(!mysql_num_rows(mysql_query("SELECT id FROM admin_logs WHERE user = '{$currentuser['id']}' && type = '5' && time > '".(time() - 600)."'"))){
	mysql_query("INSERT INTO admin_logs (user, type, time) VALUES ('{$currentuser['id']}', '5', '".time()."')") or die(mysql_error());
}
$sort_by = (!$_GET['sort_by'] || ($_GET['sort_by'] != 'nick' && $_GET['sort_by'] != 'id' && $_GET['sort_by'] != 'rank' && $_GET['sort_by'] != 'active' && $_GET['sort_by'] != 'email') ? 'nick' : mysql_clean($_GET['sort_by']));
$pag = (!$_GET['pag'] || !ctype_digit($_GET['pag']) ? 1 : mysql_clean($_GET['pag']));
$q = ($_GET['q'] ? mysql_clean($_GET['q']) : '');
if($q) { $where = " WHERE nick LIKE '".$q."%'"; }
if($pag < 1) {
	$pag = 1;
} elseif($pag > ($totalPages = ceil(mysql_num_rows(mysql_query("SELECT id FROM `users`".$where))/$l))) {
	$pag = $totalPages;
}
if($pag == 0) { $pag++; }
$currentPage = $pag;
--$pag;
////
$up = '?q='.$q.'&sort_by='.$sort_by.'&pag=';
$us = '?q='.$q.'&pag='.$currentPage.'&sort_by=';
$uj = '?pag='.$currentPage.'&sort_by='.$sort_by.'&q=';

$limit = ' LIMIT '.($pag*$l).','.$l;
//echo $limit;
?>
<!--<script type="text/javascript">
$(document).ready(function() {
   $('#searchI').autocomplete(global_data.url + '/ajax/search-user.php', {
		minChars: 1,
		width: 250
	}).result(function(event, data, formatted){
		location = '<?=$uj;?>'+data[1];
	});
});
</script>-->
<div class="filterBy">
	<label>Buscar usuario: <input type="text" class="search-input ui-corner-all form-input-text box-shadow-soft" id="searchI" style="width:250px;" onkeyup="if((event.keyCode&&event.keyCode==13)||(event.which&&event.which==13)){location='<?=$uj;?>'+this.value;}" value="<?=htmlspecialchars($_GET['q'])?>" />
	<input type="button" style="margin-left: 5px;" onclick="location='<?=$uj;?>'+$('#searchI').val()" value="Buscar" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" /></label>
</div>
<table class="linksList">
		<thead>
			<tr>
				<th width="100"><a href="<?=$us;?>id" <?=($sort_by == 'id' ? ' class="here"' : '');?>>ID</a></th>
				<th width="200"><a href="<?=$us;?>nick" <?=($sort_by == 'nick' ? ' class="here"' : '');?>>Usuario</a></th>
				<th width="150"><a href="<?=$us;?>rank" <?=($sort_by == 'rank' ? ' class="here"' : '');?>>Rango</a></th>
				<th width="75"><a href="<?=$us;?>email" <?=($sort_by == 'email' ? ' class="here"' : '');?>>Correo</a></th>
				<th width="75"><a href="<?=$us;?>active" <?=($sort_by == 'active' ? ' class="here"' : '');?>>Activo</a></th>
				<th width="75"><a href="<?=$us;?>ban" <?=($sort_by == 'ban' ? ' class="here"' : '');?>>Baneado</a></th>
                <th style="width:90px;"></th>
			</tr>
		</thead>
	<tbody>
		<tbody>
        <?php
		//error_reporting(E_ALL);
	  //if($sort_by != 'ban') { $sort_by = 'u.'.$sort_by; }
      // CON BAN
        /*if($sort_by != 'rank') {
		    $query = mysql_query("SELECT id, nick, active, ban, rank FROM `users` ORDER BY ".$sort_by." ".($sort_by == 'nick' || $sort_by == 'id' ? 'ASC' : 'DESC').", nick ASC".$limit) or die(mysql_error());
        } else {
            $query = mysql_query("SELECT u.id, u.nick, u.active, u.ban, u.rank FROM users AS u, ranks AS r WHERE r.id = u.rank ORDER BY r.name ASC, u.nick ASC".$limit);
        }*/
        if($sort_by != 'rank') {
            if($q) { $where = "WHERE nick LIKE '".$q."%' "; }
		    $query = mysql_query("SELECT id, nick, active, rank, email FROM `users` ".$where."ORDER BY ".$sort_by." ".($sort_by == 'nick' || $sort_by == 'id' ? 'ASC' : 'DESC').", nick ASC".$limit) or die(mysql_error());
        } else {
            if($q) { $where = "&& u.nick LIKE '".$q."%' "; }
            $query = mysql_query("SELECT u.id, u.nick, u.active, u.rank, u.email FROM users AS u, ranks AS r WHERE r.id = u.rank ".$where."ORDER BY r.name ASC, u.nick ASC".$limit);
        }
      if(!mysql_num_rows($query)) {
        echo '<center>No hay resultados</center>';
      } else {
        while($user = mysql_fetch_array($query)) {
            $user['ban'] = (mysql_num_rows(mysql_query("SELECT id FROM `bans` WHERE user = '".$user['id']."' && active = '1'")) ? '1' : '0');
	    	echo '<tr>
                <td width="100">'.$user['id'].'</td>
		        <td width="200"><a href="/perfil/'.$user['nick'].'">'.$user['nick'].'</a></td>
		        <td width="150">'.rankName($user['rank']).'</td>
		        <td width="75">'.htmlspecialchars($user['email']).'</td>
		        <td width="75">'.($user['active'] == '1' ? 'S&iacute;' : 'No').'</td>
		        <td width="75">'.($user['ban'] == '1' ? 'S&iacute;' : 'No').'</td>
                <td style="width:90px;">';
                if(isAllowedTo('adminuser')) { $space = ' style="padding-left:5px;"'; echo '<a href="'.URL.'/admin/auser/?id='.$user['id'].'"><img src="'.IMG.'/edit.png" width="10" height="10" title="Administrar" /></a>'; }
                if(isAllowedTo('ban')) { echo '<a href="'.URL.'/admin/'.($user['ban'] == '1' ? 'desbanear' : 'banear').'/?id='.$user['id'].'"'.$space.'><img src="'.IMG.'/bloquear.png" width="10" height="10" title="Banear/Desbanear" /></a>'; }
                echo '</td>
		        </tr>';
		}
      }
        ?>
		 </tbody>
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
<!--         <div id="mgp" class="paginadorBuscador" style="float:left;width:686px;">
         <?php
if($currentPage > 1) { echo '<div class="before floatL"><a href="'.$up.($currentPage-1).'"><b>&laquo; Anterior</b></a></div>'; }
echo '<div class="pagesCant">
<ul style="margin:0 auto;">';
$endI = ($currentPage <= 6 ? $currentPage : 5);
for($i=1;$i<$endI;$i++) {
	echo '<li class="numbers"><a href="'.$up.$i.'">'.$i.'</a></li>';
}
echo  '<li class="numbers"><a class="here" href="#" onclick="return false;">'.$currentPage.'</a></li>';
$endI = (($currentPage+5) <= $totalPages ? $currentPage+5 : $totalPages);
for($i=($currentPage+1);$i<=$endI;$i++) {
	echo '<li class="numbers"><a href="'.$up.$i.'">'.$i.'</a></li>';
}
?>
<div class="clearBoth"></div>
</ul>
</div>
<?php
if($currentPage < $totalPages) { echo '<div class="next floatR"><a href="'.$up.($currentPage+1).'"><b>Siguiente &raquo;</b></a></div>'; }
?>
</div>-->