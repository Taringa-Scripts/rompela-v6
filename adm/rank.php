<?php
if(!defined('admin')) { header('Location: /index.php'); }
if(!isAllowedTo('changerank')) { die; }
?>
<form action="javascript:admin.rank.do(document.forms.rankForm)" class="banForm" name="rankForm">
	<div class="emptyData hide" id="msg"></div>
	<label class="btitle">Seleccionar:</label>
	<label><input type="radio" name="st" value="id" /> ID</label>&nbsp;&nbsp;
	<label><input type="radio" name="st" value="nick" checked /> Nick</label>
	<br />
	<label class="btitle">ID/Nombre:</label>
	<input type="text" name="user" size="30" value="<?=($_GET['id'] ? $user['id'] : $user['nick']);?>" class="search-input ui-corner-all form-input-text box-shadow-soft" />
	<br /><br />
	<input type="submit" class="ui-btn ui-button-positive ui-button ui-widget ui-state-default ui-corner-all ui-button-text-only" value="Seleccionar" onclick="admin.rank.action = 'check';" />
	<div id="user_data" style="display:none;"></div>
	<div id="form_select"></div>
</form>
