<?php
if(!defined('admin')) { die; }
if(!isAllowedTo('adminuser')) { die; }
$update = false;
if($_GET['id']) {
  if(mysql_num_rows($q=mysql_query("SELECT id, nick FROM `users` WHERE id = '".mysql_clean($_GET['id'])."'"))) {
    $user = mysql_fetch_row($q);
  }
} elseif($_GET['nick']) {
  if(mysql_num_rows($q=mysql_query("SELECT id, nick FROM `users` WHERE nick = '".mysql_clean($_GET['nick'])."'"))) {
    $user = mysql_fetch_row($q);
  }
}
if($_POST && ($_POST['da'] || $_POST['dm'] || $_POST['row_id'])) {
	if(!isset($_GET['adv'])) {
		if(!mysql_num_rows($q = mysql_query("SELECT id FROM `users` WHERE ".($_POST['st'] == 'id' ? 'id' : 'nick')." = '".mysql_clean($_POST['user'])."'"))) {
			echo '<div class="warningData" style="margin:10px">Usuario inexistente</div>';
		} else {
			$user = mysql_fetch_row($q);
			if($_POST['da']) { $d = ", avatar = '0.gif?".$user[0]."&".$currentuser['id']."'"; }
			if($_POST['dm']) { $d .= ", personal_text = 'Eliminado por ".$currentuser['nick']." [".substr($currentuser['id'], 0, 1).time().substr($currentuser['id'], 1)."]'"; }
			mysql_query("UPDATE `users` SET ".substr($d, 2)." WHERE id = '".$user[0]."'") or die(mysql_error());
			$update = $user[0];
			echo '<div class="emptyData" style="margin:10px">&iexcl;Actualizado!</div>';
		}
	} elseif(isAllowedTo('adminuser2')) {//adv
		if(!mysql_num_rows($q = mysql_query("SELECT id FROM `users` WHERE ".($_POST['st'] == 'id' ? 'id' : 'nick')." = '".mysql_clean($_POST['user'])."'"))) {
			echo '<div class="warningData" style="margin:10px">Usuario inexistente</div>';
		} else {
			$select = array();
			$update = array();
			foreach($_POST as $k=>$v) {
				if(substr($k, 0, 4) != 'row_') { continue; }
				$f = substr($k, 4);
				$select[] = $f;
				$update[] = $f." = '".mysql_clean($v)."'";
			}
			if(!@mysql_query("SELECT ".mysql_clean(implode(', ', $select))." FROM `users` WHERE `".($_GET['id'] ? 'id' : 'nick')."` = '".$user[0]."'")) {
				echo '<div class="warningData" style="margin:10px">Ha ocurrido un error: '.mysql_error().'</div>';
			} else {
				mysql_query("UPDATE `users` SET ".implode(', ', $update)." WHERE id = '".$user[0]."'");
				$update = $user[0];
				echo '<div class="emptyData" style="margin:10px">&iexcl;Actualizado!</div>';
			}
		}
	}//adv
	if($update){
		mysql_query("INSERT INTO admin_logs (user, type, sa, time) VALUES ('{$currentuser['id']}', '14', '{$update}', '".time()."')") or die(mysql_error());
	}
	return;
}
?>
<style type="text/css">
.form{ padding: 10px; }
.form .label{
	width: 150px;
	cursor: default;
	font-weight: bold;
	color: #111;
	float: left;
	padding: 5px 10px;
}
.form > div.clearfix{
	display: inline-block;
	border-left: 1px solid #CCC;
	margin: 7px 0 7px 5px;
	width: 675px;
}
.form > div.clearfix:hover{
	border-left: 1px solid #555;
}
.form div.clearfix div.floatL.clearfix{
	width: 480px;
	/*padding: 5px;
	margin: 0;*/
}
.form label, .form input.myinput{ display: inline-block; }
.form input.myinput{
	float: left;
	width: 300px;
}
.form h3{
	display: block;
	border-bottom: 1px solid #eee;
	padding-bottom: 4px;
	font-family: courier new;
	margin: 10px 0 5px 5px;
}
.form .myinput:focus{
	background: #E4E4E4!important;
	border: 1px solid #BCBCBC!important;
}
.form div.clearfix div.floatL label input{ float: left; margin-top: 2px; margin-right: 5px; }
</style>
<form method="post" action="">
	<div class="banForm">
		<label class="btitle">Seleccionar:</label>
		<label>ID <input type="radio" name="st" value="id"<?=($_GET['id'] ? ' checked' : '');?> /></label> - <label><input type="radio" name="st" value="nick"<?=((!$_GET['nick'] && !$_GET['id']) || $_GET['nick'] ? ' checked' : '');?> /> Nick</label>
		<br />
		<label class="btitle">ID/Nombre:</label>
		<input class="search-input ui-corner-all form-input-text box-shadow-soft" type="text" name="user" size="30" value="<?=$user[(int) !!$_GET['nick']];?>" />
	</div>
	<?php
	if(isset($_GET['adv']) && isAllowedTo('adminuser2')) {
		if(!$user) {
			echo '<div class="warningData" style="margin:10px">Debes ingresar un usuario all&iacute; arriba...</div>';
		} else {
			$query = mysql_query("SELECT * FROM `users` WHERE id = '".mysql_clean($user[0])."'");
			$a = mysql_fetch_assoc($query);
			$query = mysql_query("DESCRIBE users") or die('->'.mysql_error());
			echo '<div class="form">';
			while($row = mysql_fetch_assoc($query)) {
				echo '<div class="clearfix">
				<label class="label" title="'.$row['Type'].'" style="cursor:help;">'.$row['Field'].':</label>
				<div class="floatL clearfix">';
				$l = explode('(', $row['Type']);
				$l = explode(')', $l[1]);
				if(strpos(strtolower($row['Type']), 'text') !== false) {
					echo '<textarea class="myinput" name="row_'.$row['Field'].'" style="width:40em;height:5em;resize:none">'.htmlspecialchars($a[$row['Field']]).'</textarea>';
				} elseif(strpos(strtolower($row['Type']), 'enum') !== false) {
					$ex = explode(',', $l[0]);
					foreach($ex as $o) {
						echo '<label><input type="radio" name="row_'.$row['Field'].'" value="'.substr($o, 1, -1).'"'.(substr($o, 1, -1)==$a[$row['Field']] ? ' checked' : '').' /> '.substr($o, 1, -1).'</label> ';
					}
				} else {
					echo '<input type="text" class="myinput" name="row_'.$row['Field'].'" value="'.htmlspecialchars($a[$row['Field']]).'" style="width:'.min(40, $l[0]).'em;" maxlength="'.$l[0].'" />';
				}
				echo '</div></div>';
			}
			echo '</div>';
		}
	} else {?>
	<div class="banForm" style="margin-top:0">
		<label><input type="checkbox" name="da" /> Eliminar avatar</label><br />
		<label><input type="checkbox" name="dm" /> Eliminar mensaje personal</label>
	</div>
	<?}?>
	<div class="banForm" style="margin-top:0">
		<input type="submit" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" value="Continuar" />
		<?if(isAllowedTo('adminuser2') && !isset($_GET['adv']) && !$user) {?>
		<br /><br />
		<input type="button" onclick="document.location.href = '?adv&' + $('input[name=st]:checked').val() + '=' + $('input[name=user]').val()" class="ui-btn ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" value="Avanzado" />
		<?}?>
	</div>
</form>