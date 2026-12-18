<?php
if(!defined('admin')) { die; }
if(!isAllowedTo('ban')) { die; }
if(!$_GET['ac'] || ($_GET['ac'] != '1' && $_GET['ac'] != '2')) { $_GET['ac'] = '1'; }
if($_GET['ban'] && !mysql_num_rows($q = mysql_query("SELECT id, user FROM `bans` WHERE id = '".mysql_clean($_GET['ban'])."'"))) { unset($_GET['ban']); }
if($_GET['ban']) {
	$ban = mysql_fetch_array($q);
	$user = mysql_fetch_array(mysql_query("SELECT nick FROM `users` WHERE id = '".$ban['user']."'"));
	$s = true;
} elseif($_GET['id'] || $_GET['nick']) {
  if(mysql_num_rows($q = mysql_query("SELECT id, nick FROM `users` WHERE ".($_GET['id'] ? 'id' : 'nick')." = '".mysql_clean(($_GET['id'] ? $_GET['id'] : $_GET['nick']))."'"))) {
    $user = mysql_fetch_assoc($q);
    $st = ($_GET['id'] ? 'id' : 'nick');
    if(mysql_num_rows($q = mysql_query("SELECT id FROM `bans` WHERE user = '".$user['id']."'"))) {
      $ban = mysql_fetch_assoc($q);
      $_GET['ac'] = '2';
    } else { $_GET['ac'] = '1'; }
	$s = true;
  }
}
?>
<form action="javascript:admin.ban.do(<?=$_GET['ac']?>, document.forms.banForm)" class="banForm" name="banForm">
	<div class="emptyData hide" id="msg"></div>
	<label class="btitle">Seleccionar:</label>
	<label><input type="radio" name="st" value="id"<?=($st == 'id' ? ' checked' : '');?> /> ID</label>&nbsp;&nbsp;
	<label><input type="radio" name="st" value="nick"<?=($ban || $st == 'nick' ? ' checked' : '');?> /> Nick</label>
	<br />
	<label class="btitle">ID/Nombre:</label>
	<input type="text" name="user" size="30" value="<?=($_GET['id'] ? $user['id'] : $user['nick']);?>" class="search-input ui-corner-all form-input-text box-shadow-soft" />
	<br /><br />
	<input type="submit" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" value="Seleccionar" onclick="admin.ban.action = 'check';$('#bani').val('')" />
	<div id="user_data" style="display:none;"></div>
	<div id="form_select"></div>
	<input type="hidden" name="ban" value="<?=$ban['id'];?>" id="bani" />
</form>
<?php if($s) echo '<script type="text/javascript">admin.ban.action = \'check\';admin.ban.do('.$_GET['ac'].', document.forms.banForm)</script>'; ?>