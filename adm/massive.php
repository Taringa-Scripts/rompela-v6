<?php
if(!defined('admin') || !isAllowedTo('massive_delete')){ die; }
//die('en desarrollo');
if($_POST){
	if($_POST['uid'] != md5($currentuser['password'])){ die; }
	if(!mysql_num_rows($q = mysql_query("SELECT id FROM users WHERE `".($_POST['dt'] == '3' ? 'email' : ($_POST['dt'] == '1' ? 'id' : 'nick'))."` = '".mysql_clean($_POST['user'])."'"))){
		echo '<div class="emptyData">El usuario no existe</div>';
		return;
	}
	list($id) = mysql_fetch_row($q); // obtener id
	if($_POST['delete-posts']){
		mysql_query("UPDATE posts SET deleted = '1' WHERE author = '$id'") or die(mysql_error());
		$dp = mysql_affected_rows();
		echo '<div class="'.($dp ? 'warning' : 'empty').'Data">'.($dp ? $dp.' posts borrados' : 'El usuario no tiene posts a borrar</div>');
	}
	if($_POST['delete-groups']){
		$q = mysql_query("SELECT id FROM `groups` WHERE creator = '$id'") or die(mysql_error());
		if(!mysql_num_rows($q)){
			echo '<div class="emptyData">El usuario no ha creado comunidades</div>';
		}else{
			$s = array(0, 0);
			while(list($gid) = mysql_fetch_row($q)){
				++$s[0];
				mysql_query("DELETE FROM `groups` WHERE id = '".$gid."'");
				mysql_query("DELETE FROM `group_members` WHERE `group` = '".$gid."'") or die(mysql_error());
				mysql_query("DELETE FROM `group_ranks` WHERE `group` = '".$gid."'") or die(mysql_error());
				mysql_query("DELETE FROM `group_history` WHERE `group` = '".$gid."'") or die(mysql_error());
				mysql_query("DELETE FROM `group_bans` WHERE `group` = '".$gid."'") or die(mysql_error());
				$query = mysql_query("SELECT id FROM `group_posts` WHERE `group` = '".$id."'") or die(mysql_error());
				$s[1] += mysql_num_rows($query);
				while($p = mysql_fetch_row($query)){
					mysql_query("DELETE FROM `group_comments` WHERE post = '".$p[0]."'") or die(mysql_error());
					mysql_query("DELETE FROM `group_visits` WHERE post = '".$p[0]."'") or die(mysql_error());
					mysql_query("DELETE FROM `group_points` WHERE post = '".$p[0]."'") or die(mysql_error());
				}
				mysql_query("DELETE FROM `group_posts` WHERE `group` = '".$gid."'") or die(mysql_error());
			}
			echo '<div class="warningData">'.$s[0].' comunidades y '.$s[1].' temas borrados</div>';
		}
	}
	if($_POST['delete-gposts']){
		if(!mysql_num_rows(mysql_query("SELECT id FROM group_posts WHERE author = '$id' && active = '1'"))){
			echo '<div class="emptyData">El usuario no ha creado temas</div>';
		}else{
			echo '<div class="warningData">'.mysql_affected_rows(mysql_query("UPDATE group_posts SET active = '0' WHERE author = '$id'")).' temas borrados</div>';
		}
	}
	if($_POST['delete-comments']){
		if(!mysql_num_rows($q = mysql_query("SELECT id FROM comments WHERE author = '$id'"))){
			echo '<div class="emptyData">El usuario no ha comentado ning&uacute;n post</div>';
		}else{
			while($c = mysql_fetch_row($q)){
				mysql_query("DELETE FROM comment_votes WHERE comment = '{$c[0]}'") or die(mysql_error());
				mysql_query("DELETE FROM comment_complaints WHERE comment = '{$c[0]}'") or die(mysql_error());
			}
			mysql_query("DELETE FROM comments WHERE author = '$id'") or die(mysql_error());
			echo '<div class="warningData">'.mysql_affected_rows().' comentarios borrados</div>';
		}
	}
	if($_POST['delete-answers']){
		$q = mysql_query("DELETE FROM group_comments WHERE author = '$id'") or die(mysql_error());
		$ar = mysql_affected_rows();
		echo '<div class="'.($ar ? 'warning' : 'empty').'Data">'.($ar ? $ar.' respuestas borradas' : 'El usuario no ha respondido ning&uacute;n tema').'</div>';
	}
	if($_POST['delete-activity']){
		$q = mysql_query("DELETE FROM activity WHERE user = '$id'");
		$ar = mysql_affected_rows();
		echo '<div class="'.($ar ? 'warning' : 'empty').'Data">'.($ar ? $ar.' actividades borradas' : 'El usuario no tiene actividad').'</div>';
	}
	if($_POST['delete-shouts']){
		$q = mysql_query("UPDATE shouts SET deleted = '1' WHERE author = '$id'");
		$ar = mysql_affected_rows();
		echo '<div class="'.($ar > 0 ? 'warning' : 'empty').'Data">'.($ar > 0 ? $ar.' shouts borrados' : 'El usuario no tiene shouts').'</div>';
	}
	if($_POST['delete-pms']){
		$q = mysql_query("DELETE FROM pms WHERE user_to = '$id' || user_from = '$id'");
		$ar = mysql_affected_rows();
		echo '<div class="'.($ar ? 'warning' : 'empty').'Data">'.($ar ? $ar.' conversaciones borradas' : 'El usuario no tiene mensajes').'</div>';
	}
	return;
}
?>
<style type="text/css">
.form label{
	display: inline-block;
}
.form i.icon.info-p{
	margin-right: 0;
}
</style>
<form method="post" class="form">
	<input type="hidden" name="uid" value="<?=md5($currentuser['password'])?>" />
	<fieldset>
		<legend>Usuario:</legend>
		<input type="text" class="form-input-text ui-corner-all box-shadow-soft" name="user" id="user" /><br />
		<label><input type="radio" name="dt" value="1" /> ID</label> -
		<label><input type="radio" name="dt" value="2" checked="checked" /> Nick</label> -
		<label><input type="radio" name="dt" value="3" /> E-mail</label>
	</fieldset>
	<fieldset>
		<legend>Borrar:</legend>
		<label><input type="checkbox" name="delete-posts" /> Posts</label><br />
		<label><input type="checkbox" name="delete-groups" /> Comunidades (irrevertible)</label><br />
		<label><input type="checkbox" name="delete-gposts" /> Temas</label><br />
		<hr />
		<label><input type="checkbox" name="delete-comments" /> Comentarios en posts</label><br />
		<label><input type="checkbox" name="delete-answers" /> Respuestas en temas</label><br />
		<hr />
		<label><input type="checkbox" name="delete-activity" /> Actividad</label><br />
		<label class="hastipsy-w" title="Borrar&aacute; todos los shouts y reshouts"><input type="checkbox" name="delete-shouts" /> <i class="icon info-p"></i> Shouts</label>
		<hr />
		<label class="hastipsy-w" title="Borrar&aacute; todas las conversaciones -definitivamente- en las que ha participado el usuario"><input type="checkbox" name="delete-pms" /> <i class="icon info-p"></i> Conversaciones</label><br />
	</fieldset>
	<fieldset>
		<input onclick="if(!confirm('Estas seguro?')){return false}" type="submit" class="btn r" value="Borrar" />
	</fieldset>
</form>
<script type="text/javascript">
$(function(){
	$('#user').autocomplete({
		autofocus: true,
		minLength: 2,
		width: $('#user').width(),
		source: function(t, f){
			$.get('<?=URL?>/ajax/search-user.php', 'q=' + encodeURIComponent($('#user').val()), function(data){
				f(data.data);
			}, 'json');
		}
	});
});
</script>